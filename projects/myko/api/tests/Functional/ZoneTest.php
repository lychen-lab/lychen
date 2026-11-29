<?php

namespace App\Tests\Functional;

use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;

class ZoneTest extends AbstractApiTestCase
{
    public function testGetExposesTheZoneByItsUuid(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person, 'name' => 'Sous-bois', 'description' => 'Sous les chênes']);

        $this->browser()
            ->actingAs($person)
            ->get('/api/zones/'.$zone->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('"@id"', '/api/zones/'.$zone->getUuid())
            ->assertJsonMatches('uuid', (string) $zone->getUuid())
            ->assertJsonMatches('id', null)
            ->assertJsonMatches('owner', null)
            ->assertJsonMatches('name', 'Sous-bois')
            ->assertJsonMatches('description', 'Sous les chênes');
    }

    public function testGetCollectionListsTheZones(): void
    {
        $person = PersonFactory::createOne();
        ZoneFactory::createMany(2, ['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->get('/api/zones')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 2);
    }

    public function testPostCreatesAZoneOwnedByTheCurrentPerson(): void
    {
        $person = PersonFactory::createOne();

        $this->browser()
            ->actingAs($person)
            ->post('/api/zones', ['json' => [
                'name' => 'Cave',
                'description' => 'La cave voûtée',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('name', 'Cave')
            ->assertJsonMatches('description', 'La cave voûtée')
            ->assertJsonMatches('type(uuid)', 'string');

        ZoneFactory::assert()->count(1, ['name' => 'Cave', 'owner' => $person]);
    }

    public function testPostIgnoresAnOwnerInTheBody(): void
    {
        $person = PersonFactory::createOne();
        $other = PersonFactory::createOne();

        $this->browser()
            ->actingAs($person)
            ->post('/api/zones', ['json' => ['name' => 'Serre', 'owner' => (string) $other->getId()]])
            ->assertStatus(201);

        ZoneFactory::assert()->count(1, ['name' => 'Serre', 'owner' => $person]);
    }

    public function testPostWithoutDescriptionLeavesItEmpty(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/zones', ['json' => ['name' => 'Cour']])
            ->assertStatus(201)
            ->assertJsonMatches('description', null);
    }

    public function testPostRejectsAMissingOrBlankName(): void
    {
        $person = PersonFactory::createOne();

        $this->browser()
            ->actingAs($person)
            ->post('/api/zones', ['json' => ['description' => 'Sans nom']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='name'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/zones', ['json' => ['name' => '']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='name'])", 1);

        ZoneFactory::assert()->empty();
    }

    public function testPostRejectsANameLongerThan255Characters(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/zones', ['json' => ['name' => str_repeat('a', 256)]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='name'])", 1);

        ZoneFactory::assert()->empty();
    }

    public function testPatchOnlyUpdatesTheSentFields(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person, 'name' => 'Avant', 'description' => 'Une description']);
        $uri = '/api/zones/'.$zone->getUuid();

        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['name' => 'Après']])
            ->assertStatus(200)
            ->assertJsonMatches('name', 'Après')
            ->assertJsonMatches('description', 'Une description');

        // A nullable field accepts null, which clears it.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['description' => null]])
            ->assertStatus(200)
            ->assertJsonMatches('name', 'Après')
            ->assertJsonMatches('description', null);

        // A non-nullable one rejects it, and a blank name is refused.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['name' => null]])
            ->assertStatus(422);
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['name' => '']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='name'])", 1);
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['name' => str_repeat('a', 256)]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='name'])", 1);
    }

    public function testPatchIgnoresAnOwnerInTheBody(): void
    {
        $person = PersonFactory::createOne();
        $other = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->patch('/api/zones/'.$zone->getUuid(), ['json' => ['name' => 'Nouveau', 'owner' => (string) $other->getId()]])
            ->assertStatus(200);

        ZoneFactory::assert()->count(1, ['name' => 'Nouveau', 'owner' => $person]);
    }

    public function testDeleteRemovesTheZone(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        ZoneFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->delete('/api/zones/'.$zone->getUuid())
            ->assertStatus(204);

        ZoneFactory::assert()->count(1);
    }

    public function testDeleteIsRefusedWhileTheZoneHoldsLogs(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $log = MushroomLogFactory::createOne(['zone' => $zone]);
        $uri = '/api/zones/'.$zone->getUuid();

        $this->browser()->actingAs($person)->delete($uri)->assertStatus(409);

        ZoneFactory::assert()->count(1);
        MushroomLogFactory::assert()->count(1);

        // Once the log is gone, so can the zone.
        $this->browser()->actingAs($person)->delete('/api/mushroom_logs/'.$log->getUuid())->assertStatus(204);
        $this->browser()->actingAs($person)->delete($uri)->assertStatus(204);

        ZoneFactory::assert()->empty();
    }
}
