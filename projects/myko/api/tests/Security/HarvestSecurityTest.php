<?php

namespace App\Tests\Security;

use App\Factory\HarvestFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Uid\Uuid;

class HarvestSecurityTest extends AbstractApiTestCase
{
    public function testAnonymousUserIsDenied(): void
    {
        $uri = '/api/harvests/'.HarvestFactory::createOne()->getUuid();

        $this->browser()->get('/api/harvests')->assertStatus(401);
        $this->browser()->post('/api/harvests', ['json' => ['weightGrams' => 100]])->assertStatus(401);
        $this->browser()->get($uri)->assertStatus(401);
        $this->browser()->patch($uri, ['json' => ['notes' => 'Anonyme']])->assertStatus(401);
        $this->browser()->delete($uri)->assertStatus(401);
    }

    public function testAPersonOnlyListsTheHarvestsOfTheirOwnLogs(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesLog = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'state' => 'fruiting']);
        HarvestFactory::createOne(['mushroomLog' => $alicesLog]);
        $bobsHarvest = HarvestFactory::createOne(['mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $bob]), 'state' => 'fruiting'])]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/harvests')
            ->assertStatus(200)
            ->assertJsonMatches('member[*].uuid', [(string) $bobsHarvest->getUuid()]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/harvests?mushroomLog='.$alicesLog->getUuid())
            ->assertJsonMatches('totalItems', 0);
    }

    public function testAnotherPersonsHarvestIsNotFound(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $harvest = HarvestFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'state' => 'fruiting']),
            'notes' => 'Privé',
        ]);
        $uri = '/api/harvests/'.$harvest->getUuid();

        $this->browser()->actingAs($bob)->get($uri)->assertStatus(404);
        $this->browser()->actingAs($bob)->patch($uri, ['json' => ['notes' => 'Piraté']])->assertStatus(404);
        $this->browser()->actingAs($bob)->delete($uri)->assertStatus(404);

        HarvestFactory::assert()->count(1, ['notes' => 'Privé']);
    }

    public function testAnotherPersonsLogCannotBeHarvested(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesLog = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'state' => 'incubating']);

        // The same answer for someone else's and an unknown log: its existence does not leak.
        foreach ([(string) $alicesLog->getUuid(), (string) Uuid::v7()] as $log) {
            $this->browser()
                ->actingAs($bob)
                ->post('/api/harvests', ['json' => ['mushroomLog' => $log, 'harvestedAt' => '2026-03-12', 'weightGrams' => 100]])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='mushroomLog'])", 1);
        }

        HarvestFactory::assert()->empty();
    }
}
