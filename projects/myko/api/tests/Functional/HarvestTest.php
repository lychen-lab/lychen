<?php

namespace App\Tests\Functional;

use App\Factory\HarvestFactory;
use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use Doctrine\ORM\EntityManagerInterface;
use Lychen\Test\AbstractApiTestCase;

class HarvestTest extends AbstractApiTestCase
{
    public function testPostCreatesAHarvestOnAFruitingLog(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'fruiting']);

        $this->browser()
            ->actingAs($person)
            ->post('/api/harvests', ['json' => [
                'mushroomLog' => (string) $log->getUuid(),
                'harvestedAt' => '2026-03-12',
                'weightGrams' => 240,
                'notes' => 'Première volée',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('mushroomLog', (string) $log->getUuid())
            ->assertJsonMatches('harvestedAt', '2026-03-12')
            ->assertJsonMatches('weightGrams', 240)
            ->assertJsonMatches('notes', 'Première volée');

        HarvestFactory::assert()->count(1, ['weightGrams' => 240]);
        JournalEntryFactory::assert()->empty();
    }

    public function testTheFirstHarvestOfAnIncubatingLogStartsFruiting(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'incubating']);
        $body = ['mushroomLog' => (string) $log->getUuid(), 'harvestedAt' => '2026-03-12', 'weightGrams' => 150];

        $this->browser()->actingAs($person)->post('/api/harvests', ['json' => $body])->assertStatus(201);
        $this->browser()->actingAs($person)->post('/api/harvests', ['json' => ['weightGrams' => 90] + $body])->assertStatus(201);

        self::getContainer()->get(EntityManagerInterface::class)->clear();

        self::assertSame('fruiting', MushroomLogFactory::find(['uuid' => $log->getUuid()])->getState());
        // One state change only: the second harvest finds the log already fruiting.
        JournalEntryFactory::assert()->count(1, ['kind' => 'state_change', 'text' => 'incubating → fruiting']);
        HarvestFactory::assert()->count(2);
    }

    public function testPostRejectsAPreparedOrRetiredLog(): void
    {
        $person = PersonFactory::createOne();

        foreach (['prepared', 'retired'] as $state) {
            $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => $state]);

            $this->browser()
                ->actingAs($person)
                ->post('/api/harvests', ['json' => ['mushroomLog' => (string) $log->getUuid(), 'harvestedAt' => '2026-03-12', 'weightGrams' => 100]])
                ->assertStatus(422);
        }

        HarvestFactory::assert()->empty();
        JournalEntryFactory::assert()->empty();
    }

    public function testPostValidatesTheFields(): void
    {
        $person = PersonFactory::createOne();
        $valid = [
            'mushroomLog' => (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'fruiting'])->getUuid(),
            'harvestedAt' => '2026-03-12',
            'weightGrams' => 100,
        ];

        foreach ([
            'harvestedAt' => (new \DateTimeImmutable('tomorrow'))->format('Y-m-d'),
            'weightGrams' => 0,
        ] as $field => $value) {
            $this->browser()
                ->actingAs($person)
                ->post('/api/harvests', ['json' => [$field => $value] + $valid])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='$field'])", 1);
        }

        $this->browser()
            ->actingAs($person)
            ->post('/api/harvests', ['json' => ['weightGrams' => 3_000_000_000] + $valid])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='weightGrams'])", 1);

        foreach (['mushroomLog', 'harvestedAt', 'weightGrams'] as $field) {
            $body = $valid;
            unset($body[$field]);
            $this->browser()->actingAs($person)->post('/api/harvests', ['json' => $body])->assertStatus(422);
        }

        HarvestFactory::assert()->empty();
    }

    public function testPatchChangesTheFieldsButNotTheLogWhateverItsState(): void
    {
        $person = PersonFactory::createOne();
        $harvest = HarvestFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'retired']),
            'notes' => 'À corriger',
        ]);
        $log = (string) $harvest->getMushroomLog()->getUuid();
        $otherLog = (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])])->getUuid();
        $uri = '/api/harvests/'.$harvest->getUuid();

        $this->browser()->actingAs($person)->get($uri)->assertStatus(200)->assertJsonMatches('mushroomLog', $log);

        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['mushroomLog' => $otherLog, 'harvestedAt' => '2026-02-01', 'weightGrams' => 310, 'notes' => null]])
            ->assertStatus(200)
            ->assertJsonMatches('mushroomLog', $log)
            ->assertJsonMatches('harvestedAt', '2026-02-01')
            ->assertJsonMatches('weightGrams', 310)
            ->assertJsonMatches('notes', null);

        $this->browser()->actingAs($person)->patch($uri, ['json' => ['weightGrams' => 0]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['harvestedAt' => (new \DateTimeImmutable('tomorrow'))->format('Y-m-d')]])->assertStatus(422);
    }

    public function testDeleteRemovesTheHarvestButNotTheLogsState(): void
    {
        $person = PersonFactory::createOne();
        $harvest = HarvestFactory::createOne(['mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'fruiting'])]);
        $log = $harvest->getMushroomLog()->getUuid();

        $this->browser()->actingAs($person)->delete('/api/harvests/'.$harvest->getUuid())->assertStatus(204);

        self::getContainer()->get(EntityManagerInterface::class)->clear();

        HarvestFactory::assert()->empty();
        self::assertSame('fruiting', MushroomLogFactory::find(['uuid' => $log])->getState());
    }

    public function testGetCollectionIsFilteredAndOrderedByDay(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $log = MushroomLogFactory::createOne(['zone' => $zone, 'state' => 'fruiting']);
        foreach (['2026-03-01' => 100, '2026-03-20' => 300, '2026-03-10' => 200] as $day => $grams) {
            HarvestFactory::createOne(['mushroomLog' => $log, 'harvestedAt' => new \DateTimeImmutable($day), 'weightGrams' => $grams]);
        }
        HarvestFactory::createOne(['mushroomLog' => MushroomLogFactory::createOne(['zone' => $zone, 'state' => 'fruiting']), 'harvestedAt' => new \DateTimeImmutable('2026-03-11'), 'weightGrams' => 400]);

        $this->browser()
            ->actingAs($person)
            ->get('/api/harvests?mushroomLog='.$log->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('member[*].weightGrams', [300, 200, 100]);

        foreach ([
            'harvestedAt[after]=2026-03-10' => [300, 200],
            'harvestedAt[before]=2026-03-10' => [200, 100],
            'harvestedAt[after]=2026-03-05&harvestedAt[before]=2026-03-15' => [200],
        ] as $query => $weights) {
            $this->browser()
                ->actingAs($person)
                ->get('/api/harvests?mushroomLog='.$log->getUuid().'&'.$query)
                ->assertStatus(200)
                ->assertJsonMatches('member[*].weightGrams', $weights);
        }

        foreach (['', 'not-a-uuid'] as $value) {
            $this->browser()->actingAs($person)->get('/api/harvests?mushroomLog='.$value)->assertStatus(422);
        }
    }

    public function testDeletingTheLogDeletesItsHarvests(): void
    {
        $person = PersonFactory::createOne();
        $harvest = HarvestFactory::createOne(['mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'fruiting'])]);

        $this->browser()->actingAs($person)->delete('/api/mushroom_logs/'.$harvest->getMushroomLog()->getUuid())->assertStatus(204);

        HarvestFactory::assert()->empty();
    }
}
