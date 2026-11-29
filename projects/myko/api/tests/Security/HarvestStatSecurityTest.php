<?php

namespace App\Tests\Security;

use App\Api\State\HarvestStatProvider;
use App\Factory\HarvestFactory;
use App\Factory\InoculationFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;

class HarvestStatSecurityTest extends AbstractApiTestCase
{
    public function testAnonymousUserIsDenied(): void
    {
        $this->browser()->get('/api/harvest_stats?groupBy=month')->assertStatus(401);
    }

    public function testAPersonOnlyCountsTheHarvestsOfTheirOwnLogs(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        foreach ([[$alice, 700], [$bob, 150]] as [$person, $weight]) {
            $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'fruiting']);
            InoculationFactory::createOne(['mushroomLog' => $log, 'strain' => StrainFactory::createOne(['owner' => $person])]);
            HarvestFactory::createOne(['mushroomLog' => $log, 'weightGrams' => $weight]);
        }

        foreach (HarvestStatProvider::GROUP_BY as $groupBy) {
            $this->browser()
                ->actingAs($bob)
                ->get('/api/harvest_stats?groupBy='.$groupBy)
                ->assertStatus(200)
                ->assertJsonMatches('member[*].[totalGrams, harvestCount]', [[150, 1]]);
        }

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/harvest_stats?groupBy=zone')
            ->assertStatus(200)
            ->assertJsonMatches('length(member)', 0);
    }
}
