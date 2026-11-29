<?php

namespace App\Tests\Security;

use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;

class MushroomLogSecurityTest extends AbstractApiTestCase
{
    public function testAnonymousUserIsDenied(): void
    {
        $uri = '/api/mushroom_logs/'.MushroomLogFactory::createOne()->getUuid();

        $this->browser()->get('/api/mushroom_logs')->assertStatus(401);
        $this->browser()->post('/api/mushroom_logs', ['json' => ['label' => 'Anonyme']])->assertStatus(401);
        $this->browser()->get($uri)->assertStatus(401);
        $this->browser()->patch($uri, ['json' => ['label' => 'Anonyme']])->assertStatus(401);
        $this->browser()->delete($uri)->assertStatus(401);
        $this->browser()->patch($uri.'/start_fruiting')->assertStatus(401);
        $this->browser()->patch($uri.'/retire')->assertStatus(401);
    }

    public function testAPersonOnlyListsTheLogsOfTheirOwnZones(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        MushroomLogFactory::createMany(2, ['zone' => ZoneFactory::createOne(['owner' => $alice])]);
        $bobsLog = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $bob])]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/mushroom_logs')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1)
            ->assertJsonMatches('member[0].uuid', (string) $bobsLog->getUuid());
    }

    public function testTheFiltersNeverShowAnotherPersonsLogs(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesZone = ZoneFactory::createOne(['owner' => $alice]);
        MushroomLogFactory::createOne(['zone' => $alicesZone, 'label' => 'B-001']);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/mushroom_logs?zone='.$alicesZone->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 0);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/mushroom_logs?label=B-001')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 0);
    }

    public function testAnotherPersonsLogIsNotFound(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $uri = '/api/mushroom_logs/'.MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'label' => 'B-001'])->getUuid();

        $this->browser()->actingAs($bob)->get($uri)->assertStatus(404);
        $this->browser()->actingAs($bob)->patch($uri, ['json' => ['label' => 'Piratée']])->assertStatus(404);
        $this->browser()->actingAs($bob)->delete($uri)->assertStatus(404);

        MushroomLogFactory::assert()->count(1, ['label' => 'B-001']);
    }

    public function testALogCannotBeCreatedInAnotherPersonsZone(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesZone = ZoneFactory::createOne(['owner' => $alice]);

        $this->browser()
            ->actingAs($bob)
            ->post('/api/mushroom_logs', ['json' => ['zone' => (string) $alicesZone->getUuid(), 'label' => 'B-001']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='zone'])", 1);

        MushroomLogFactory::assert()->empty();
    }

    public function testALogCannotBeMovedToAnotherPersonsZone(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesZone = ZoneFactory::createOne(['owner' => $alice]);
        $bobsZone = ZoneFactory::createOne(['owner' => $bob]);
        $bobsLog = MushroomLogFactory::createOne(['zone' => $bobsZone]);

        $this->browser()
            ->actingAs($bob)
            ->patch('/api/mushroom_logs/'.$bobsLog->getUuid(), ['json' => ['zone' => (string) $alicesZone->getUuid()]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='zone'])", 1);

        MushroomLogFactory::assert()->count(1, ['zone' => $bobsZone]);
    }

    public function testAPersonCannotChangeTheStateOfAnotherPersonsLog(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $uri = '/api/mushroom_logs/'.MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'state' => 'incubating'])->getUuid();

        $this->browser()->actingAs($bob)->patch($uri.'/start_fruiting')->assertStatus(404);
        $this->browser()->actingAs($bob)->patch($uri.'/retire')->assertStatus(404);

        MushroomLogFactory::assert()->count(1, ['state' => 'incubating']);
        JournalEntryFactory::assert()->empty();
    }
}
