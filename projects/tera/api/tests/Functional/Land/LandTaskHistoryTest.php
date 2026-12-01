<?php

namespace App\Tests\Functional\Land;

use App\Doctrine\Listener\LoggableListener;
use App\Entity\LandTask;
use App\Repository\LandTaskRepository;
use App\Repository\LogEntryRepository;
use App\Security\Voter\LandTaskVoter;
use App\Tests\Utils\Abstract\AbstractApiTestCase;
use App\Workflow\LandTask\LandTaskWorkflowPlace;
use App\Workflow\LandTask\LandTaskWorkflowTransition;
use Doctrine\DBAL\Exception\NotNullConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Gedmo\Loggable\LogEntryInterface;
use Gedmo\Loggable\LoggableListener as GedmoLoggableListener;
use Lychen\UtilTiptap\Service\TipTapFaker;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Blameable (who created a task, who changed it last) and Loggable (every change), on LandTask.
 */
class LandTaskHistoryTest extends AbstractApiTestCase
{
    public function testBlameableKeepsTheAuthorAndTheLastEditor(): void
    {
        $context = $this->createLandContext();
        $this->addLandMember($context, [$this->createLandRole($context->land, [LandTaskVoter::PATCH])]);
        $member = $context->landMembers[0]->getPerson();

        $uuid = $this->postTask($context->owner, $this->uuidOf($context->land));

        $task = $this->getTask($uuid);
        $this->assertSame($context->owner->getId(), $task->getCreatedBy()?->getId());
        $this->assertSame($context->owner->getId(), $task->getUpdatedBy()?->getId());

        $this->patchTask($member, $uuid, ['title' => 'Mulch the tomatoes']);

        $task = $this->getTask($uuid);
        $this->assertSame($context->owner->getId(), $task->getCreatedBy()?->getId());
        $this->assertSame($member->getId(), $task->getUpdatedBy()?->getId());
    }

    public function testBlameableIgnoresWhatTheClientSends(): void
    {
        $context = $this->createLandContext();
        $other = $this->createPerson();

        $uuid = $this->postTask($context->owner, $this->uuidOf($context->land), ['createdBy' => $other->getId()]);

        $this->assertSame($context->owner->getId(), $this->getTask($uuid)->getCreatedBy()?->getId());
    }

    public function testALandApiKeyIsNoPersonButIsNamedInTheLog(): void
    {
        $context = $this->createLandContext();
        $landApiKey = $this->createLandApiKey($context->land, ['permissions' => [LandTaskVoter::PATCH]]);
        $uuid = $this->postTask($context->owner, $this->uuidOf($context->land));

        $this->patchTask($landApiKey, $uuid, ['title' => 'Mulch the tomatoes']);

        $task = $this->getTask($uuid);
        $this->assertSame($context->owner->getId(), $task->getCreatedBy()?->getId());
        $this->assertNull($task->getUpdatedBy());
        $this->assertSame($landApiKey->getUserIdentifier(), $this->getLogEntries($task)[0]->getUsername());
    }

    public function testLoggableKeepsEveryChangeAndTheDeletion(): void
    {
        $context = $this->createLandContext();
        $this->addLandMember($context, [$this->createLandRole($context->land, [LandTaskVoter::PATCH])]);
        $member = $context->landMembers[0]->getPerson();

        $uuid = $this->postTask($context->owner, $this->uuidOf($context->land), ['dueDate' => '2026-06-20T00:00:00+00:00']);
        $this->patchTask($member, $uuid, ['dueDate' => '2026-06-30T00:00:00+00:00']);
        // Not versioned: no entry
        $this->patchTask($member, $uuid, ['content' => TipTapFaker::paragraphs()]);
        $this->browser()->actingAs($context->owner)
            ->patch('/api/land_tasks/'.$uuid.'/'.LandTaskWorkflowTransition::MARK_AS_DONE, ['json' => []])
            ->assertSuccessful();

        // Read before the deletion, whose entry is found by the id of the task
        $task = $this->getTask($uuid);
        $taskId = $task->getId();

        $this->browser()->actingAs($context->owner)
            ->delete('/api/land_tasks/'.$uuid)
            ->assertStatus(204);

        $entries = $this->logEntryRepository()->findBy(
            ['objectClass' => LandTask::class, 'objectId' => (string) $taskId],
            ['version' => 'ASC'],
        );

        $this->assertSame(
            [
                [1, LogEntryInterface::ACTION_CREATE, $context->owner->getUserIdentifier()],
                [2, LogEntryInterface::ACTION_UPDATE, $member->getUserIdentifier()],
                [3, LogEntryInterface::ACTION_UPDATE, $context->owner->getUserIdentifier()],
                [4, LogEntryInterface::ACTION_REMOVE, $context->owner->getUserIdentifier()],
            ],
            array_map(static fn (LogEntryInterface $entry): array => [$entry->getVersion(), $entry->getAction(), $entry->getUsername()], $entries),
        );

        // The first entry has every versioned field, the next ones only those they changed
        $this->assertEqualsCanonicalizing(['title', 'dueDate', 'startDate', 'landArea', 'state'], array_keys($entries[0]->getData() ?? []));
        $this->assertSame(['dueDate' => '2026-06-30 00:00:00'], $entries[1]->getData());
        $this->assertSame(['state' => LandTaskWorkflowPlace::DONE], $entries[2]->getData());
        $this->assertNull($entries[3]->getData());
    }

    public function testRevertPutsAVersionBack(): void
    {
        $context = $this->createLandContext();
        $this->addOneLandArea($context);
        $landArea = $context->landAreas[0];

        $uuid = $this->postTask($context->owner, $this->uuidOf($context->land), [
            'dueDate' => '2026-06-20T00:00:00+00:00',
            'landArea' => $this->uuidOf($landArea),
        ]);
        $this->patchTask($context->owner, $uuid, [
            'title' => 'Mulch the tomatoes',
            'dueDate' => '2026-06-30T00:00:00+00:00',
            'landArea' => null,
        ]);

        $task = $this->getTask($uuid);
        $this->assertNull($task->getLandArea());

        $this->logEntryRepository()->revert($task, 1);
        $this->entityManager()->flush();

        $task = $this->getTask($uuid);
        $this->assertSame('Water the tomatoes', $task->getTitle());
        $this->assertSame('2026-06-20', $task->getDueDate()?->format('Y-m-d'));
        $this->assertNull($task->getStartDate());
        $this->assertSame($landArea->getId(), $task->getLandArea()?->getId());

        // Reverting erases nothing: it is one more change
        $this->assertSame([3, 2, 1], array_map(static fn (LogEntryInterface $entry): ?int => $entry->getVersion(), $this->getLogEntries($task)));
    }

    /**
     * A FrankenPHP worker keeps LoggableListener from a request to the next: what a failed insert
     * leaves in it must not reach the next one (LoggableListener::reset()).
     */
    public function testAFailedInsertLeavesNothingToTheNextRequest(): void
    {
        $listener = static::getContainer()->get(LoggableListener::class);
        $pending = new \ReflectionProperty(GedmoLoggableListener::class, 'pendingLogEntryInserts');

        $this->entityManager()->persist((new LandTask())->setTitle('Without a land'));

        try {
            $this->entityManager()->flush();
            $this->fail('A task without a land was saved.');
        } catch (NotNullConstraintViolationException) {
        }

        $this->assertCount(1, $pending->getValue($listener));

        // What Symfony does between two requests
        static::getContainer()->get('services_resetter')->reset();

        $this->assertSame([], $pending->getValue($listener));
    }

    /**
     * @param array<string, mixed> $body
     */
    private function postTask(UserInterface $user, string $landUuid, array $body = []): string
    {
        $uuid = $this->browser()->actingAs($user)
            ->post('/api/land_tasks', ['json' => ['title' => 'Water the tomatoes', 'land' => $landUuid, ...$body]])
            ->assertStatus(201)
            ->json()->decoded()['uuid'];

        $this->assertIsString($uuid);

        return $uuid;
    }

    /**
     * @param array<string, mixed> $body
     */
    private function patchTask(UserInterface $user, string $uuid, array $body): void
    {
        $this->browser()->actingAs($user)
            ->patch('/api/land_tasks/'.$uuid, ['json' => $body])
            ->assertSuccessful();
    }

    /**
     * The task as the database has it.
     */
    private function getTask(string $uuid): LandTask
    {
        $task = static::getContainer()->get(LandTaskRepository::class)->findOneBy(['uuid' => $uuid]);
        $this->assertInstanceOf(LandTask::class, $task);
        $this->entityManager()->refresh($task);

        return $task;
    }

    /**
     * @return list<LogEntryInterface<object>>
     */
    private function getLogEntries(LandTask $task): array
    {
        return array_values($this->logEntryRepository()->getLogEntries($task));
    }

    private function logEntryRepository(): LogEntryRepository
    {
        return static::getContainer()->get(LogEntryRepository::class);
    }

    private function entityManager(): EntityManagerInterface
    {
        return static::getContainer()->get(EntityManagerInterface::class);
    }
}
