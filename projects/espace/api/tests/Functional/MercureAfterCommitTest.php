<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\AreaMatchMessage;
use App\Factory\AreaMatchFactory;
use App\Factory\AreaProposalFactory;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Mercure\Update;

/**
 * The API flushes inside a transaction of its own (WorkflowTransitionProcessor): a subscriber
 * that refetches reads nothing of the change before that transaction is committed.
 */
final class MercureAfterCommitTest extends AbstractApiTestCase
{
    public function testAProposalIsPublishedOnceTheWholeTransactionIsCommitted(): void
    {
        $iri = $this->publishAProposalInATransaction(static function (Connection $connection): void {
            self::assertSame([], self::getMercureMessages());
            $connection->commit();
        });

        // Flushed twice, published once, as the last flush left it.
        $updates = self::getMercureMessages();
        self::assertSame([[$iri]], self::topics($updates));
        self::assertSame(AreaProposalWorkflow::PLACE_PUBLISHED, json_decode($updates[0]->getData(), true, flags: \JSON_THROW_ON_ERROR)['place']);
    }

    public function testAProposalIsNotPublishedWhenItsTransactionIsRolledBack(): void
    {
        $this->publishAProposalInATransaction(static fn (Connection $connection) => $connection->rollBack());
        self::assertSame([], self::getMercureMessages());

        // Nor by the next change that is committed.
        $next = AreaProposalFactory::createOne();
        self::assertSame([['/api/area_proposals/'.$next->getUuid()]], self::topics(self::getMercureMessages()));
    }

    public function testARemovedProposalIsPublishedOnceTheWholeTransactionIsCommitted(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED]);
        $iri = '/api/area_proposals/'.$proposal->getUuid();

        $this->inATransaction(static function (EntityManagerInterface $manager) use ($proposal): void {
            $proposal->setTitle('Jardin partagé');
            $manager->flush();
            $manager->remove($proposal);
            $manager->flush();
        }, static function (Connection $connection): void {
            self::assertSame([], self::getMercureMessages());
            $connection->commit();
        });

        $updates = self::getMercureMessages();
        self::assertSame([[$iri]], self::topics($updates));
        self::assertJsonStringEqualsJsonString(json_encode(['@id' => $iri], \JSON_THROW_ON_ERROR), $updates[0]->getData());
    }

    public function testAContactAndItsMessageArePublishedOnceTheWholeTransactionIsCommitted(): void
    {
        $iri = $this->writeAndAgreeInATransaction(static function (Connection $connection): void {
            self::assertSame([], self::getMercureMessages());
            $connection->commit();
        });

        $topics = self::topics(self::getMercureMessages());
        self::assertCount(2, $topics);
        self::assertSame($iri, $topics[0][0]);
        self::assertSame($iri.'/messages', $topics[1][1]);
    }

    public function testAContactAndItsMessageAreNotPublishedWhenTheirTransactionIsRolledBack(): void
    {
        $this->writeAndAgreeInATransaction(static fn (Connection $connection) => $connection->rollBack());

        self::assertSame([], self::getMercureMessages());
    }

    /** @param callable(Connection): void $end */
    private function publishAProposalInATransaction(callable $end): string
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_VERIFICATION]);

        $this->inATransaction(static function (EntityManagerInterface $manager) use ($proposal): void {
            $proposal->setTitle('Jardin partagé');
            $manager->flush();
            $proposal->setPlace(AreaProposalWorkflow::PLACE_PUBLISHED);
            $manager->flush();
        }, $end);

        return '/api/area_proposals/'.$proposal->getUuid();
    }

    /** @param callable(Connection): void $end */
    private function writeAndAgreeInATransaction(callable $end): string
    {
        $match = AreaMatchFactory::new()->accepted()->create();

        $this->inATransaction(static function (EntityManagerInterface $manager) use ($match): void {
            $message = new AreaMatchMessage()->setAuthor($match->getRequester())->setContent('Merci !');
            $match->addMessage($message)->setPlace(AreaMatchWorkflow::PLACE_AGREED);
            $manager->persist($message);
            $manager->flush();
        }, $end);

        return '/api/area_matches/'.$match->getUuid();
    }

    /**
     * @param callable(EntityManagerInterface): void $write
     * @param callable(Connection): void             $end
     */
    private function inATransaction(callable $write, callable $end): void
    {
        $manager = self::getContainer()->get(EntityManagerInterface::class);
        self::getMercureHub()->reset();

        $manager->getConnection()->beginTransaction();
        $write($manager);
        $end($manager->getConnection());
    }

    /**
     * @param Update[] $updates
     *
     * @return list<list<string>>
     */
    private static function topics(array $updates): array
    {
        return array_map(static fn (Update $update): array => $update->getTopics(), array_values($updates));
    }
}
