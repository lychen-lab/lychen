<?php

namespace App\Tests\Functional;

use App\Factory\FungusSpeciesFactory;
use App\Factory\InoculationFactory;
use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\ZoneFactory;
use Doctrine\ORM\EntityManagerInterface;
use Lychen\Test\AbstractApiTestCase;

class InoculationTest extends AbstractApiTestCase
{
    public function testPostInoculatesAPreparedLog(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        $strain = StrainFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/inoculations', ['json' => [
                'mushroomLog' => (string) $log->getUuid(),
                'strain' => (string) $strain->getUuid(),
                'inoculatedAt' => '2026-03-12',
                'method' => 'dowels',
                'quantity' => 40,
                'notes' => 'Chevilles M3782',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('mushroomLog', (string) $log->getUuid())
            ->assertJsonMatches('strain', (string) $strain->getUuid())
            ->assertJsonMatches('inoculatedAt', '2026-03-12')
            ->assertJsonMatches('method', 'dowels')
            ->assertJsonMatches('quantity', 40)
            ->assertJsonMatches('notes', 'Chevilles M3782');

        self::getContainer()->get(EntityManagerInterface::class)->clear();

        self::assertSame('incubating', MushroomLogFactory::find(['uuid' => $log->getUuid()])->getState());
        JournalEntryFactory::assert()->count(1, ['kind' => 'state_change', 'text' => 'prepared → incubating']);
    }

    public function testPostRejectsALogThatIsNotPrepared(): void
    {
        $person = PersonFactory::createOne();
        $strain = (string) StrainFactory::createOne(['owner' => $person])->getUuid();

        foreach (['incubating', 'fruiting', 'retired'] as $state) {
            $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => $state]);

            $this->browser()
                ->actingAs($person)
                ->post('/api/inoculations', ['json' => ['mushroomLog' => (string) $log->getUuid(), 'strain' => $strain, 'inoculatedAt' => '2026-03-12', 'method' => 'dowels']])
                ->assertStatus(422);
        }

        InoculationFactory::assert()->empty();
        JournalEntryFactory::assert()->empty();
    }

    public function testPostRejectsASecondInoculationOfALog(): void
    {
        $person = PersonFactory::createOne();
        $inoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'incubating']),
            'strain' => StrainFactory::createOne(['owner' => $person]),
        ]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/inoculations', ['json' => [
                'mushroomLog' => (string) $inoculation->getMushroomLog()->getUuid(),
                'strain' => (string) $inoculation->getStrain()->getUuid(),
                'inoculatedAt' => '2026-03-12',
                'method' => 'dowels',
            ]])
            ->assertStatus(422)
            // The rule of the entity, not the workflow's refusal (that one has no violations).
            ->assertJsonMatches("length(violations[?propertyPath=='mushroomLog'])", 1);

        InoculationFactory::assert()->count(1);
    }

    public function testPostValidatesTheFields(): void
    {
        $person = PersonFactory::createOne();
        $valid = [
            'mushroomLog' => (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])])->getUuid(),
            'strain' => (string) StrainFactory::createOne(['owner' => $person])->getUuid(),
            'inoculatedAt' => '2026-03-12',
            'method' => 'dowels',
        ];

        foreach ([
            'inoculatedAt' => (new \DateTimeImmutable('tomorrow'))->format('Y-m-d'),
            'method' => 'spray',
            'quantity' => 0,
        ] as $field => $value) {
            $this->browser()
                ->actingAs($person)
                ->post('/api/inoculations', ['json' => [$field => $value] + $valid])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='$field'])", 1);
        }

        foreach (['mushroomLog', 'strain', 'inoculatedAt', 'method'] as $field) {
            $body = $valid;
            unset($body[$field]);
            $this->browser()->actingAs($person)->post('/api/inoculations', ['json' => $body])->assertStatus(422);
        }

        InoculationFactory::assert()->empty();
    }

    public function testPatchChangesTheFieldsButNotTheLog(): void
    {
        $person = PersonFactory::createOne();
        $inoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'fruiting']),
            'strain' => StrainFactory::createOne(['owner' => $person]),
        ]);
        $log = (string) $inoculation->getMushroomLog()->getUuid();
        $otherStrain = (string) StrainFactory::createOne(['owner' => $person])->getUuid();
        $otherLog = (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])])->getUuid();

        $this->browser()
            ->actingAs($person)
            ->patch('/api/inoculations/'.$inoculation->getUuid(), ['json' => [
                'mushroomLog' => $otherLog,
                'strain' => $otherStrain,
                'inoculatedAt' => '2026-02-01',
                'method' => 'sawdust',
                'quantity' => null,
                'notes' => null,
            ]])
            ->assertStatus(200)
            ->assertJsonMatches('mushroomLog', $log)
            ->assertJsonMatches('strain', $otherStrain)
            ->assertJsonMatches('inoculatedAt', '2026-02-01')
            ->assertJsonMatches('method', 'sawdust')
            ->assertJsonMatches('quantity', null)
            ->assertJsonMatches('notes', null);

        $this->browser()
            ->actingAs($person)
            ->patch('/api/inoculations/'.$inoculation->getUuid(), ['json' => ['inoculatedAt' => (new \DateTimeImmutable('tomorrow'))->format('Y-m-d')]])
            ->assertStatus(422);
    }

    public function testDeleteCancelsTheInoculationOfAnIncubatingLog(): void
    {
        $person = PersonFactory::createOne();
        $inoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'incubating']),
            'strain' => StrainFactory::createOne(['owner' => $person]),
        ]);
        $log = $inoculation->getMushroomLog()->getUuid();

        $this->browser()->actingAs($person)->delete('/api/inoculations/'.$inoculation->getUuid())->assertStatus(204);

        self::getContainer()->get(EntityManagerInterface::class)->clear();

        InoculationFactory::assert()->empty();
        self::assertSame('prepared', MushroomLogFactory::find(['uuid' => $log])->getState());
        JournalEntryFactory::assert()->count(1, ['kind' => 'state_change', 'text' => 'incubating → prepared']);
    }

    public function testDeleteIsRejectedOnceTheLogIsNoLongerIncubating(): void
    {
        $person = PersonFactory::createOne();

        foreach (['fruiting', 'retired'] as $state) {
            $inoculation = InoculationFactory::createOne([
                'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => $state]),
                'strain' => StrainFactory::createOne(['owner' => $person]),
            ]);

            $this->browser()->actingAs($person)->delete('/api/inoculations/'.$inoculation->getUuid())->assertStatus(422);
        }

        InoculationFactory::assert()->count(2);
        JournalEntryFactory::assert()->empty();
    }

    public function testDeletingTheLogDeletesItsInoculation(): void
    {
        $person = PersonFactory::createOne();
        $inoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'incubating']),
            'strain' => StrainFactory::createOne(['owner' => $person]),
        ]);

        $this->browser()->actingAs($person)->delete('/api/mushroom_logs/'.$inoculation->getMushroomLog()->getUuid())->assertStatus(204);

        InoculationFactory::assert()->empty();
        StrainFactory::assert()->count(1);
    }

    public function testTheLogExposesItsInoculationAndIsFilteredByItsStrain(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $shiitake = FungusSpeciesFactory::createOne();
        $strain = StrainFactory::createOne(['owner' => $person, 'fungusSpecies' => $shiitake]);
        $inoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'A', 'state' => 'incubating']),
            'strain' => $strain,
        ]);
        InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'B', 'state' => 'incubating']),
            'strain' => StrainFactory::createOne(['owner' => $person]),
        ]);
        MushroomLogFactory::createOne(['zone' => $zone, 'label' => 'C']);
        self::getContainer()->get(EntityManagerInterface::class)->clear();

        $this->browser()
            ->actingAs($person)
            ->get('/api/mushroom_logs/'.$inoculation->getMushroomLog()->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('inoculation', (string) $inoculation->getUuid())
            ->assertJsonMatches('strain', (string) $strain->getUuid());

        $this->browser()
            ->actingAs($person)
            ->get('/api/mushroom_logs?label=C')
            ->assertJsonMatches('member[0].inoculation', null)
            ->assertJsonMatches('member[0].strain', null);

        foreach ([
            '/api/mushroom_logs?inoculation.strain='.$strain->getUuid(),
            '/api/mushroom_logs?inoculation.strain.fungusSpecies='.$shiitake->getUuid(),
        ] as $uri) {
            $this->browser()
                ->actingAs($person)
                ->get($uri)
                ->assertStatus(200)
                ->assertJsonMatches('member[*].label', ['A'])
                ->assertJsonMatches('member[*].strain', [(string) $strain->getUuid()]);
        }

        $this->browser()
            ->actingAs($person)
            ->get('/api/inoculations?mushroomLog='.$inoculation->getMushroomLog()->getUuid())
            ->assertJsonMatches('member[*].uuid', [(string) $inoculation->getUuid()]);
    }
}
