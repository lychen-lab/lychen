<?php

namespace App\Tests\Functional;

use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Doctrine\ORM\EntityManagerInterface;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Workflow\WorkflowInterface;

/**
 * The mushroom log lifecycle: the exposed transitions, one PATCH each, the internal ones through
 * the workflow, and the state_change journal entry every applied transition records.
 */
class MushroomLogWorkflowTest extends AbstractApiTestCase
{
    public function testStartFruitingMovesAnIncubatingLogToFruiting(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'label' => 'B-012', 'state' => 'incubating']);
        $uri = '/api/mushroom_logs/'.$log->getUuid();

        $this->browser()
            ->actingAs($person)
            ->patch($uri.'/start_fruiting')
            ->assertStatus(200)
            ->assertJsonMatches('"@id"', $uri)
            ->assertJsonMatches('label', 'B-012')
            ->assertJsonMatches('state', 'fruiting');

        $this->browser()->actingAs($person)->get($uri)->assertJsonMatches('state', 'fruiting');
        JournalEntryFactory::assert()->count(1);
        JournalEntryFactory::assert()->count(1, ['mushroomLog' => $log, 'kind' => 'state_change', 'text' => 'incubating → fruiting']);
    }

    public function testRetireRetiresALogInAnyStateButRetired(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);

        foreach (['prepared', 'incubating', 'fruiting'] as $state) {
            $log = MushroomLogFactory::createOne(['zone' => $zone, 'state' => $state]);

            $this->browser()
                ->actingAs($person)
                ->patch('/api/mushroom_logs/'.$log->getUuid().'/retire')
                ->assertStatus(200)
                ->assertJsonMatches('state', 'retired');

            JournalEntryFactory::assert()->count(1, ['mushroomLog' => $log, 'kind' => 'state_change', 'text' => $state.' → retired']);
        }

        JournalEntryFactory::assert()->count(3);
    }

    public function testATransitionTheStateDoesNotAllowIsAConflict(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $refused = [
            ['prepared', 'start_fruiting'],
            ['fruiting', 'start_fruiting'],
            ['retired', 'start_fruiting'],
            ['retired', 'retire'],
        ];

        foreach ($refused as [$state, $transition]) {
            $log = MushroomLogFactory::createOne(['zone' => $zone, 'state' => $state]);
            $uri = '/api/mushroom_logs/'.$log->getUuid();

            $this->browser()->actingAs($person)->patch($uri.'/'.$transition)->assertStatus(409);
            $this->browser()->actingAs($person)->get($uri)->assertJsonMatches('state', $state);
        }

        JournalEntryFactory::assert()->empty();
    }

    public function testATransitionOnAnUnknownLogIsNotFound(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->patch('/api/mushroom_logs/'.Uuid::v7().'/retire')
            ->assertStatus(404);
    }

    public function testInoculateAndCancelInoculationAreAppliedByTheApiOnly(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        $workflow = $this->workflow();
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);

        $workflow->apply($log, MushroomLogWorkflow::TRANSITION_INOCULATE);
        $entityManager->flush();
        self::assertSame('incubating', $log->getState());

        $workflow->apply($log, MushroomLogWorkflow::TRANSITION_CANCEL_INOCULATION);
        $entityManager->flush();
        self::assertSame('prepared', $log->getState());

        JournalEntryFactory::assert()->count(1, ['mushroomLog' => $log, 'kind' => 'state_change', 'text' => 'prepared → incubating']);
        JournalEntryFactory::assert()->count(1, ['mushroomLog' => $log, 'kind' => 'state_change', 'text' => 'incubating → prepared']);

        // No endpoint applies them.
        $this->browser()
            ->actingAs($person)
            ->patch('/api/mushroom_logs/'.$log->getUuid().'/inoculate')
            ->assertStatus(404);
    }

    public function testTheInternalTransitionsOnlyLeaveTheirOwnState(): void
    {
        $workflow = $this->workflow();

        foreach (['incubating', 'fruiting', 'retired'] as $state) {
            self::assertFalse($workflow->can(MushroomLogFactory::createOne(['state' => $state]), MushroomLogWorkflow::TRANSITION_INOCULATE), $state);
        }
        foreach (['prepared', 'fruiting', 'retired'] as $state) {
            self::assertFalse($workflow->can(MushroomLogFactory::createOne(['state' => $state]), MushroomLogWorkflow::TRANSITION_CANCEL_INOCULATION), $state);
        }
    }

    private function workflow(): WorkflowInterface
    {
        return self::getContainer()->get('state_machine.'.MushroomLogWorkflow::NAME);
    }
}
