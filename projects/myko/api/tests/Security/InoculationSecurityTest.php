<?php

namespace App\Tests\Security;

use App\Factory\InoculationFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Uid\Uuid;

class InoculationSecurityTest extends AbstractApiTestCase
{
    public function testAnonymousUserIsDenied(): void
    {
        $uri = '/api/inoculations/'.InoculationFactory::createOne()->getUuid();

        $this->browser()->get('/api/inoculations')->assertStatus(401);
        $this->browser()->post('/api/inoculations', ['json' => ['method' => 'dowels']])->assertStatus(401);
        $this->browser()->get($uri)->assertStatus(401);
        $this->browser()->patch($uri, ['json' => ['notes' => 'Anonyme']])->assertStatus(401);
        $this->browser()->delete($uri)->assertStatus(401);
    }

    public function testAPersonOnlyListsTheInoculationsOfTheirOwnLogs(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesLog = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'state' => 'incubating']);
        InoculationFactory::createOne(['mushroomLog' => $alicesLog]);
        $bobsInoculation = InoculationFactory::createOne(['mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $bob]), 'state' => 'incubating'])]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/inoculations')
            ->assertStatus(200)
            ->assertJsonMatches('member[*].uuid', [(string) $bobsInoculation->getUuid()]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/inoculations?mushroomLog='.$alicesLog->getUuid())
            ->assertJsonMatches('totalItems', 0);
    }

    public function testAnotherPersonsInoculationIsNotFound(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $inoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice]), 'state' => 'incubating']),
            'notes' => 'Privé',
        ]);
        $uri = '/api/inoculations/'.$inoculation->getUuid();

        $this->browser()->actingAs($bob)->get($uri)->assertStatus(404);
        $this->browser()->actingAs($bob)->patch($uri, ['json' => ['notes' => 'Piraté']])->assertStatus(404);
        $this->browser()->actingAs($bob)->delete($uri)->assertStatus(404);

        InoculationFactory::assert()->count(1, ['notes' => 'Privé']);
    }

    public function testAnotherPersonsLogOrStrainCannotBeLinked(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesLog = (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice])])->getUuid();
        $alicesStrain = (string) StrainFactory::createOne(['owner' => $alice])->getUuid();
        $bobsLog = (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $bob])])->getUuid();
        $bobsStrain = (string) StrainFactory::createOne(['owner' => $bob])->getUuid();

        // The same answer for someone else's and an unknown one: their existence does not leak.
        foreach ([$alicesLog, (string) Uuid::v7()] as $log) {
            $this->browser()
                ->actingAs($bob)
                ->post('/api/inoculations', ['json' => ['mushroomLog' => $log, 'strain' => $bobsStrain, 'inoculatedAt' => '2026-03-12', 'method' => 'dowels']])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='mushroomLog'])", 1);
        }
        foreach ([$alicesStrain, (string) Uuid::v7()] as $strain) {
            $this->browser()
                ->actingAs($bob)
                ->post('/api/inoculations', ['json' => ['mushroomLog' => $bobsLog, 'strain' => $strain, 'inoculatedAt' => '2026-03-12', 'method' => 'dowels']])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='strain'])", 1);
        }

        $bobsInoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $bob]), 'state' => 'incubating']),
            'strain' => StrainFactory::createOne(['owner' => $bob]),
        ]);
        $this->browser()
            ->actingAs($bob)
            ->patch('/api/inoculations/'.$bobsInoculation->getUuid(), ['json' => ['strain' => $alicesStrain]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='strain'])", 1);

        InoculationFactory::assert()->count(1);
    }
}
