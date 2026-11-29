<?php

namespace App\Tests\Functional;

use App\Factory\HarvestFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\WoodSpeciesFactory;
use App\Factory\ZoneFactory;
use Doctrine\Bundle\DoctrineBundle\DataCollector\DoctrineDataCollector;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Uid\Uuid;

class MushroomLogTest extends AbstractApiTestCase
{
    public function testGetExposesTheLogWithItsZoneAndWoodSpeciesByUuid(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $oak = WoodSpeciesFactory::createOne();
        $log = MushroomLogFactory::createOne([
            'zone' => $zone,
            'woodSpecies' => $oak,
            'label' => 'B-012',
            'cutAt' => new \DateTimeImmutable('2026-03-12'),
            'diameterCm' => 15,
            'lengthCm' => 100,
            'notes' => 'Chêne coupé en lune descendante',
        ]);

        $this->browser()
            ->actingAs($person)
            ->get('/api/mushroom_logs/'.$log->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('"@id"', '/api/mushroom_logs/'.$log->getUuid())
            ->assertJsonMatches('uuid', (string) $log->getUuid())
            ->assertJsonMatches('id', null)
            ->assertJsonMatches('owner', null)
            ->assertJsonMatches('zone', (string) $zone->getUuid())
            ->assertJsonMatches('woodSpecies', (string) $oak->getUuid())
            ->assertJsonMatches('label', 'B-012')
            ->assertJsonMatches('cutAt', '2026-03-12')
            ->assertJsonMatches('diameterCm', 15)
            ->assertJsonMatches('lengthCm', 100)
            ->assertJsonMatches('notes', 'Chêne coupé en lune descendante')
            ->assertJsonMatches('state', 'prepared');
    }

    public function testGetCollectionIsOrderedByLabel(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B-002']);
        MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B-001']);
        MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B-003']);

        $this->browser()
            ->actingAs($person)
            ->get('/api/mushroom_logs')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 3)
            ->assertJsonMatches('member[0].label', 'B-001')
            ->assertJsonMatches('member[1].label', 'B-002')
            ->assertJsonMatches('member[2].label', 'B-003');
    }

    public function testGetCollectionFilters(): void
    {
        $person = PersonFactory::createOne();
        $cellar = ZoneFactory::createOne(['owner' => $person]);
        $garden = ZoneFactory::createOne(['owner' => $person]);
        $oak = WoodSpeciesFactory::createOne();
        MushroomLogFactory::createOne(['zone' => $cellar, 'label' => 'B-001', 'woodSpecies' => $oak]);
        MushroomLogFactory::createOne(['zone' => $garden, 'label' => 'B-002', 'state' => 'incubating']);
        MushroomLogFactory::createOne(['zone' => $garden, 'label' => 'C-003']);

        $this->assertLabelsOf('/api/mushroom_logs?zone='.$garden->getUuid(), $person, ['B-002', 'C-003']);
        $this->assertLabelsOf('/api/mushroom_logs?state=incubating', $person, ['B-002']);
        $this->assertLabelsOf('/api/mushroom_logs?woodSpecies='.$oak->getUuid(), $person, ['B-001']);
        // The label is a partial search, and the filters add up.
        $this->assertLabelsOf('/api/mushroom_logs?label=B-', $person, ['B-001', 'B-002']);
        $this->assertLabelsOf('/api/mushroom_logs?label=B-&zone='.$garden->getUuid(), $person, ['B-002']);
    }

    public function testGetCollectionRejectsAMalformedOrEmptyUuidFilter(): void
    {
        $person = PersonFactory::createOne();

        $this->browser()->actingAs($person)->get('/api/mushroom_logs?zone=not-a-uuid')->assertStatus(422);
        $this->browser()->actingAs($person)->get('/api/mushroom_logs?zone=')->assertStatus(422);
        $this->browser()->actingAs($person)->get('/api/mushroom_logs?woodSpecies=not-a-uuid')->assertStatus(422);
        $this->browser()->actingAs($person)->get('/api/mushroom_logs?woodSpecies=')->assertStatus(422);
    }

    public function testPostCreatesAPreparedLogInTheZone(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $oak = WoodSpeciesFactory::createOne();

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => [
                'zone' => (string) $zone->getUuid(),
                'label' => 'B-012',
                'woodSpecies' => (string) $oak->getUuid(),
                'cutAt' => '2026-03-12',
                'diameterCm' => 15,
                'lengthCm' => 100,
                'notes' => 'Chêne',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('zone', (string) $zone->getUuid())
            ->assertJsonMatches('woodSpecies', (string) $oak->getUuid())
            ->assertJsonMatches('label', 'B-012')
            ->assertJsonMatches('cutAt', '2026-03-12')
            ->assertJsonMatches('diameterCm', 15)
            ->assertJsonMatches('lengthCm', 100)
            ->assertJsonMatches('notes', 'Chêne')
            ->assertJsonMatches('state', 'prepared')
            ->assertJsonMatches('type(uuid)', 'string');

        MushroomLogFactory::assert()->count(1, ['label' => 'B-012', 'zone' => $zone, 'woodSpecies' => $oak, 'state' => 'prepared']);
    }

    public function testPostWithOnlyTheRequiredFieldsLeavesTheOthersEmpty(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => (string) $zone->getUuid(), 'label' => 'B-001']])
            ->assertStatus(201)
            ->assertJsonMatches('woodSpecies', null)
            ->assertJsonMatches('cutAt', null)
            ->assertJsonMatches('diameterCm', null)
            ->assertJsonMatches('lengthCm', null)
            ->assertJsonMatches('notes', null);
    }

    public function testPostIgnoresAStateInTheBody(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => (string) $zone->getUuid(), 'label' => 'B-001', 'state' => 'retired']])
            ->assertStatus(201)
            ->assertJsonMatches('state', 'prepared');
    }

    public function testPostRequiresTheZoneAndALabel(): void
    {
        $person = PersonFactory::createOne();
        $zone = (string) ZoneFactory::createOne(['owner' => $person])->getUuid();

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['label' => 'B-001']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='zone'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => $zone]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='label'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => $zone, 'label' => '']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='label'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => $zone, 'label' => str_repeat('a', 256)]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='label'])", 1);

        MushroomLogFactory::assert()->empty();
    }

    public function testPostRejectsAnUnknownOrMalformedZoneOrWoodSpecies(): void
    {
        $person = PersonFactory::createOne();
        $zone = (string) ZoneFactory::createOne(['owner' => $person])->getUuid();

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => (string) Uuid::v7(), 'label' => 'B-001']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='zone'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => 'not-a-uuid', 'label' => 'B-001']])
            ->assertStatus(422);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => $zone, 'label' => 'B-001', 'woodSpecies' => (string) Uuid::v7()]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='woodSpecies'])", 1);

        MushroomLogFactory::assert()->empty();
    }

    public function testPostRejectsABadDateOrSize(): void
    {
        $person = PersonFactory::createOne();
        $zone = (string) ZoneFactory::createOne(['owner' => $person])->getUuid();
        $valid = ['zone' => $zone, 'label' => 'B-001'];

        // A day, not a date and time.
        $this->browser()->actingAs($person)->post('/api/mushroom_logs', ['json' => $valid + ['cutAt' => '12/03/2026']])->assertStatus(422);
        $this->browser()->actingAs($person)->post('/api/mushroom_logs', ['json' => $valid + ['cutAt' => '2026-03-12T10:00:00+00:00']])->assertStatus(422);

        foreach (['diameterCm', 'lengthCm'] as $size) {
            foreach ([0, -1, 10001] as $value) {
                $this->browser()
                    ->actingAs($person)
                    ->post('/api/mushroom_logs', ['json' => $valid + [$size => $value]])
                    ->assertStatus(422)
                    ->assertJsonMatches(\sprintf("length(violations[?propertyPath=='%s'])", $size), 1);
            }
        }

        MushroomLogFactory::assert()->empty();
    }

    public function testPostRejectsALabelAlreadyUsedByThePersonInAnyOfTheirZones(): void
    {
        $person = PersonFactory::createOne();
        $cellar = ZoneFactory::createOne(['owner' => $person]);
        $garden = ZoneFactory::createOne(['owner' => $person]);
        MushroomLogFactory::createOne(['zone' => $cellar, 'label' => 'B-012']);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => (string) $garden->getUuid(), 'label' => 'B-012']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='label'])", 1);

        MushroomLogFactory::assert()->count(1);
    }

    public function testTwoPersonsCanUseTheSameLabel(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'label' => 'B-012']);
        $bobsZone = ZoneFactory::createOne(['owner' => $bob]);

        $this->browser()
            ->actingAs($bob)
            ->post('/api/mushroom_logs', ['json' => ['zone' => (string) $bobsZone->getUuid(), 'label' => 'B-012']])
            ->assertStatus(201);

        MushroomLogFactory::assert()->count(2, ['label' => 'B-012']);
    }

    public function testPatchOnlyUpdatesTheSentFields(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $newZone = ZoneFactory::createOne(['owner' => $person]);
        $oak = WoodSpeciesFactory::createOne();
        $log = MushroomLogFactory::createOne([
            'zone' => $zone,
            'woodSpecies' => $oak,
            'label' => 'B-001',
            'cutAt' => new \DateTimeImmutable('2026-03-12'),
            'diameterCm' => 15,
            'lengthCm' => 100,
            'notes' => 'Des notes',
        ]);
        $uri = '/api/mushroom_logs/'.$log->getUuid();

        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['label' => 'B-002']])
            ->assertStatus(200)
            ->assertJsonMatches('label', 'B-002')
            ->assertJsonMatches('zone', (string) $zone->getUuid())
            ->assertJsonMatches('woodSpecies', (string) $oak->getUuid())
            ->assertJsonMatches('cutAt', '2026-03-12')
            ->assertJsonMatches('diameterCm', 15)
            ->assertJsonMatches('lengthCm', 100)
            ->assertJsonMatches('notes', 'Des notes');

        // The log moves to another zone of the person, and its day changes.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['zone' => (string) $newZone->getUuid(), 'cutAt' => '2026-04-01']])
            ->assertStatus(200)
            ->assertJsonMatches('zone', (string) $newZone->getUuid())
            ->assertJsonMatches('cutAt', '2026-04-01');

        // The nullable fields accept null, which clears them.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['woodSpecies' => null, 'cutAt' => null, 'diameterCm' => null, 'lengthCm' => null, 'notes' => null]])
            ->assertStatus(200)
            ->assertJsonMatches('woodSpecies', null)
            ->assertJsonMatches('cutAt', null)
            ->assertJsonMatches('diameterCm', null)
            ->assertJsonMatches('lengthCm', null)
            ->assertJsonMatches('notes', null);

        // The required ones reject null, and so do a blank or too long label, an unknown zone or wood species and bad numbers.
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['label' => null]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['label' => '']])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['label' => str_repeat('a', 256)]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['zone' => null]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['zone' => (string) Uuid::v7()]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['woodSpecies' => (string) Uuid::v7()]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['diameterCm' => 0]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['cutAt' => 'yesterday']])->assertStatus(422);

        MushroomLogFactory::assert()->count(1, ['label' => 'B-002', 'zone' => $newZone, 'woodSpecies' => null]);
    }

    public function testPatchKeepsTheLabelOfTheLogItself(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'label' => 'B-001']);

        $this->browser()
            ->actingAs($person)
            ->patch('/api/mushroom_logs/'.$log->getUuid(), ['json' => ['label' => 'B-001', 'notes' => 'Nouvelle note']])
            ->assertStatus(200)
            ->assertJsonMatches('label', 'B-001')
            ->assertJsonMatches('notes', 'Nouvelle note');
    }

    public function testPatchRejectsTheLabelOfAnotherLogOfThePerson(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B-001']);
        $log = MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B-002']);

        $this->browser()
            ->actingAs($person)
            ->patch('/api/mushroom_logs/'.$log->getUuid(), ['json' => ['label' => 'B-001']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='label'])", 1);

        MushroomLogFactory::assert()->count(1, ['label' => 'B-002']);
    }

    public function testPatchIgnoresAStateInTheBody(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);

        $this->browser()
            ->actingAs($person)
            ->patch('/api/mushroom_logs/'.$log->getUuid(), ['json' => ['notes' => 'Note', 'state' => 'retired']])
            ->assertStatus(200)
            ->assertJsonMatches('state', 'prepared');
    }

    public function testDeleteRemovesTheLogButNotItsZoneOrWoodSpecies(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $oak = WoodSpeciesFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => $zone, 'woodSpecies' => $oak]);
        MushroomLogFactory::createOne(['zone' => $zone]);

        $this->browser()
            ->actingAs($person)
            ->delete('/api/mushroom_logs/'.$log->getUuid())
            ->assertStatus(204);

        MushroomLogFactory::assert()->count(1);
        ZoneFactory::assert()->count(1);
        WoodSpeciesFactory::assert()->count(1);
    }

    public function testTheLogGivesTheTotalsOfItsHarvests(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $harvested = MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B-001', 'state' => 'fruiting']);
        MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B-002']);
        $first = HarvestFactory::createOne(['mushroomLog' => $harvested, 'weightGrams' => 240]);
        $second = HarvestFactory::createOne(['mushroomLog' => $harvested, 'weightGrams' => 90]);
        $uri = '/api/mushroom_logs/'.$harvested->getUuid();

        $this->browser()
            ->actingAs($person)
            ->get('/api/mushroom_logs')
            ->assertStatus(200)
            ->assertJsonMatches('member[*].totalHarvestedGrams', [330, 0])
            ->assertJsonMatches('member[*].harvestCount', [2, 0]);

        $this->browser()
            ->actingAs($person)
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('totalHarvestedGrams', 330)
            ->assertJsonMatches('harvestCount', 2);

        // A changed or deleted harvest changes the totals.
        $this->browser()->actingAs($person)->patch('/api/harvests/'.$first->getUuid(), ['json' => ['weightGrams' => 300]])->assertStatus(200);
        $this->browser()->actingAs($person)->get($uri)->assertJsonMatches('totalHarvestedGrams', 390)->assertJsonMatches('harvestCount', 2);

        $this->browser()->actingAs($person)->delete('/api/harvests/'.$second->getUuid())->assertStatus(204);
        $this->browser()->actingAs($person)->get($uri)->assertJsonMatches('totalHarvestedGrams', 300)->assertJsonMatches('harvestCount', 1);

        // The totals are read-only: a PATCH ignores them, and answers with the real ones.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['notes' => 'Note', 'totalHarvestedGrams' => 9999, 'harvestCount' => 99]])
            ->assertStatus(200)
            ->assertJsonMatches('totalHarvestedGrams', 300)
            ->assertJsonMatches('harvestCount', 1);

        // A transition answers with the totals too.
        $this->browser()
            ->actingAs($person)
            ->patch($uri.'/retire')
            ->assertStatus(200)
            ->assertJsonMatches('totalHarvestedGrams', 300)
            ->assertJsonMatches('harvestCount', 1);
    }

    public function testANewLogHasNoHarvests(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/mushroom_logs', ['json' => ['zone' => (string) $zone->getUuid(), 'label' => 'B-001', 'totalHarvestedGrams' => 9999, 'harvestCount' => 99]])
            ->assertStatus(201)
            ->assertJsonMatches('totalHarvestedGrams', 0)
            ->assertJsonMatches('harvestCount', 0);
    }

    public function testTheTotalsCostTheSameQueriesWhateverTheNumberOfLogs(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        HarvestFactory::createMany(2, ['mushroomLog' => MushroomLogFactory::createOne(['zone' => $zone])]);
        $queriesForOneLog = $this->countQueriesOf('/api/mushroom_logs', $person);

        foreach (MushroomLogFactory::createMany(4, ['zone' => $zone]) as $log) {
            HarvestFactory::createMany(2, ['mushroomLog' => $log]);
        }

        self::assertSame($queriesForOneLog, $this->countQueriesOf('/api/mushroom_logs', $person));
    }

    /**
     * The number of database queries of one GET, from the profiler.
     */
    private function countQueriesOf(string $uri, object $person): int
    {
        $collector = $this->browser()
            ->actingAs($person)
            ->withProfiling()
            ->get($uri)
            ->assertStatus(200)
            ->profile()
            ->getCollector('db');
        self::assertInstanceOf(DoctrineDataCollector::class, $collector);

        return $collector->getQueryCount();
    }

    /**
     * @param list<string> $labels the labels the collection must give, in this order
     */
    private function assertLabelsOf(string $uri, object $person, array $labels): void
    {
        $this->browser()
            ->actingAs($person)
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', \count($labels))
            ->assertJsonMatches('member[*].label', $labels);
    }
}
