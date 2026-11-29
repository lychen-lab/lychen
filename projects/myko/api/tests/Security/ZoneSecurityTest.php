<?php

namespace App\Tests\Security;

use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;

class ZoneSecurityTest extends AbstractApiTestCase
{
    public function testAnonymousUserIsDenied(): void
    {
        $uri = '/api/zones/'.ZoneFactory::createOne()->getUuid();

        $this->browser()->get('/api/zones')->assertStatus(401);
        $this->browser()->post('/api/zones', ['json' => ['name' => 'Anonyme']])->assertStatus(401);
        $this->browser()->get($uri)->assertStatus(401);
        $this->browser()->patch($uri, ['json' => ['name' => 'Anonyme']])->assertStatus(401);
        $this->browser()->delete($uri)->assertStatus(401);
    }

    public function testAPersonOnlyListsTheirOwnZones(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        ZoneFactory::createMany(2, ['owner' => $alice]);
        $bobsZone = ZoneFactory::createOne(['owner' => $bob]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/zones')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1)
            ->assertJsonMatches('member[0].uuid', (string) $bobsZone->getUuid());
    }

    public function testAnotherPersonsZoneIsNotFound(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $alice, 'name' => 'Sous-bois']);
        // Holding a log must not turn the deletion's 404 into a 409, which would reveal the zone.
        MushroomLogFactory::createOne(['zone' => $zone]);
        $uri = '/api/zones/'.$zone->getUuid();

        $this->browser()->actingAs($bob)->get($uri)->assertStatus(404);
        $this->browser()->actingAs($bob)->patch($uri, ['json' => ['name' => 'Piraté']])->assertStatus(404);
        $this->browser()->actingAs($bob)->delete($uri)->assertStatus(404);

        ZoneFactory::assert()->count(1, ['name' => 'Sous-bois', 'owner' => $alice]);
    }
}
