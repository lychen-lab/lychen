<?php

namespace App\Tests\Functional;

use App\Factory\FungusSpeciesFactory;
use App\Factory\HarvestFactory;
use App\Factory\InoculationFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\WoodSpeciesFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;

class HarvestStatTest extends AbstractApiTestCase
{
    public function testEachGroupTotalsTheHarvestsBiggestFirst(): void
    {
        $person = PersonFactory::createOne();
        $undergrowth = ZoneFactory::createOne(['owner' => $person, 'name' => 'Sous-bois']);
        $cellar = ZoneFactory::createOne(['owner' => $person, 'name' => 'Cave']);
        $oak = WoodSpeciesFactory::createOne(['code' => 'oak']);
        $shiitake = FungusSpeciesFactory::createOne(['code' => 'shiitake']);
        $strain = StrainFactory::createOne(['owner' => $person, 'fungusSpecies' => $shiitake, 'name' => 'M3782']);

        // An inoculated oak log, and a log with neither a strain nor a wood species.
        $inoculated = MushroomLogFactory::createOne(['zone' => $undergrowth, 'label' => 'B-001', 'woodSpecies' => $oak]);
        InoculationFactory::createOne(['mushroomLog' => $inoculated, 'strain' => $strain]);
        $bare = MushroomLogFactory::createOne(['zone' => $cellar, 'label' => 'B-002']);
        HarvestFactory::createOne(['mushroomLog' => $inoculated, 'harvestedAt' => new \DateTimeImmutable('2026-03-10'), 'weightGrams' => 100]);
        HarvestFactory::createOne(['mushroomLog' => $inoculated, 'harvestedAt' => new \DateTimeImmutable('2026-04-02'), 'weightGrams' => 300]);
        HarvestFactory::createOne(['mushroomLog' => $bare, 'harvestedAt' => new \DateTimeImmutable('2026-04-20'), 'weightGrams' => 500]);

        // The bare log, created last, is the biggest: the order comes from the totals, not from the
        // keys. March comes before April although April is the biggest month: months go by date.
        foreach ([
            'mushroomLog' => [[(string) $bare->getUuid(), 'B-002', 500, 1], [(string) $inoculated->getUuid(), 'B-001', 400, 2]],
            'strain' => [[null, null, 500, 1], [(string) $strain->getUuid(), 'M3782', 400, 2]],
            'fungusSpecies' => [[null, null, 500, 1], [(string) $shiitake->getUuid(), 'shiitake', 400, 2]],
            'woodSpecies' => [[null, null, 500, 1], [(string) $oak->getUuid(), 'oak', 400, 2]],
            'zone' => [[(string) $cellar->getUuid(), 'Cave', 500, 1], [(string) $undergrowth->getUuid(), 'Sous-bois', 400, 2]],
            'month' => [['2026-03', '2026-03', 100, 1], ['2026-04', '2026-04', 800, 2]],
        ] as $groupBy => $stats) {
            $this->browser()
                ->actingAs($person)
                ->get('/api/harvest_stats?groupBy='.$groupBy)
                ->assertStatus(200)
                ->assertJsonMatches('member[*].[key, label, totalGrams, harvestCount]', $stats);
        }
    }

    public function testFromAndToBoundTheHarvestDayInclusively(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        foreach (['2026-03-01' => 100, '2026-03-10' => 200, '2026-03-20' => 400] as $day => $weight) {
            HarvestFactory::createOne(['mushroomLog' => $log, 'harvestedAt' => new \DateTimeImmutable($day), 'weightGrams' => $weight]);
        }

        foreach ([
            '' => [[700, 3]],
            '&from=2026-03-10' => [[600, 2]],
            '&to=2026-03-10' => [[300, 2]],
            '&from=2026-03-10&to=2026-03-10' => [[200, 1]],
            '&from=2026-03-11&to=2026-03-19' => [],
        ] as $period => $stats) {
            $this->browser()
                ->actingAs($person)
                ->get('/api/harvest_stats?groupBy=mushroomLog'.$period)
                ->assertStatus(200)
                ->assertJsonMatches('member[*].[totalGrams, harvestCount]', $stats);
        }
    }

    public function testTheQueryParametersAreValidated(): void
    {
        $person = PersonFactory::createOne();

        foreach ([
            '',
            'groupBy=',
            'groupBy=year',
            'groupBy=month&from=',
            'groupBy=month&from=2026-13-01',
            'groupBy=month&to=yesterday',
        ] as $query) {
            $this->browser()->actingAs($person)->get('/api/harvest_stats?'.$query)->assertStatus(422);
        }
    }
}
