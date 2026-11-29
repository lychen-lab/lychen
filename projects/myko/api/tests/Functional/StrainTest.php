<?php

namespace App\Tests\Functional;

use App\Factory\FungusSpeciesFactory;
use App\Factory\InoculationFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Uid\Uuid;

class StrainTest extends AbstractApiTestCase
{
    public function testGetExposesTheStrainAndItsSpeciesByUuid(): void
    {
        $person = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne();
        $strain = StrainFactory::createOne([
            'owner' => $person,
            'fungusSpecies' => $species,
            'name' => 'M3782',
            'supplier' => 'Mycelium du coin',
            'notes' => 'Très vigoureuse',
        ]);

        $this->browser()
            ->actingAs($person)
            ->get('/api/strains/'.$strain->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('"@id"', '/api/strains/'.$strain->getUuid())
            ->assertJsonMatches('uuid', (string) $strain->getUuid())
            ->assertJsonMatches('id', null)
            ->assertJsonMatches('owner', null)
            ->assertJsonMatches('fungusSpecies', (string) $species->getUuid())
            ->assertJsonMatches('name', 'M3782')
            ->assertJsonMatches('supplier', 'Mycelium du coin')
            ->assertJsonMatches('notes', 'Très vigoureuse');
    }

    public function testGetCollectionIsOrderedByName(): void
    {
        $person = PersonFactory::createOne();
        StrainFactory::createOne(['owner' => $person, 'name' => 'B-2']);
        StrainFactory::createOne(['owner' => $person, 'name' => 'A-1']);
        StrainFactory::createOne(['owner' => $person, 'name' => 'C-3']);

        $this->browser()
            ->actingAs($person)
            ->get('/api/strains')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 3)
            ->assertJsonMatches('member[0].name', 'A-1')
            ->assertJsonMatches('member[1].name', 'B-2')
            ->assertJsonMatches('member[2].name', 'C-3');
    }

    public function testGetCollectionFiltersByFungusSpecies(): void
    {
        $person = PersonFactory::createOne();
        $shiitake = FungusSpeciesFactory::createOne();
        $oyster = FungusSpeciesFactory::createOne();
        StrainFactory::createOne(['owner' => $person, 'fungusSpecies' => $shiitake, 'name' => 'Shii']);
        StrainFactory::createOne(['owner' => $person, 'fungusSpecies' => $oyster, 'name' => 'Pleuro']);

        $this->browser()
            ->actingAs($person)
            ->get('/api/strains?fungusSpecies='.$shiitake->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1)
            ->assertJsonMatches('member[0].name', 'Shii');
    }

    public function testGetCollectionRejectsAMalformedOrEmptySpeciesFilter(): void
    {
        $person = PersonFactory::createOne();

        $this->browser()->actingAs($person)->get('/api/strains?fungusSpecies=not-a-uuid')->assertStatus(422);
        $this->browser()->actingAs($person)->get('/api/strains?fungusSpecies=')->assertStatus(422);
    }

    public function testPostCreatesAStrainOwnedByTheCurrentPerson(): void
    {
        $person = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne();

        $this->browser()
            ->actingAs($person)
            ->post('/api/strains', ['json' => [
                'fungusSpecies' => (string) $species->getUuid(),
                'name' => 'M3782',
                'supplier' => 'Mycelium du coin',
                'notes' => 'Très vigoureuse',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('fungusSpecies', (string) $species->getUuid())
            ->assertJsonMatches('name', 'M3782')
            ->assertJsonMatches('supplier', 'Mycelium du coin')
            ->assertJsonMatches('notes', 'Très vigoureuse')
            ->assertJsonMatches('type(uuid)', 'string');

        StrainFactory::assert()->count(1, ['name' => 'M3782', 'fungusSpecies' => $species, 'owner' => $person]);
    }

    public function testPostWithOnlyTheRequiredFieldsLeavesTheOthersEmpty(): void
    {
        $species = FungusSpeciesFactory::createOne();

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/strains', ['json' => ['fungusSpecies' => (string) $species->getUuid(), 'name' => 'M3782']])
            ->assertStatus(201)
            ->assertJsonMatches('supplier', null)
            ->assertJsonMatches('notes', null);
    }

    public function testPostIgnoresAnOwnerInTheBody(): void
    {
        $person = PersonFactory::createOne();
        $other = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne();

        $this->browser()
            ->actingAs($person)
            ->post('/api/strains', ['json' => [
                'fungusSpecies' => (string) $species->getUuid(),
                'name' => 'M3782',
                'owner' => (string) $other->getId(),
            ]])
            ->assertStatus(201);

        StrainFactory::assert()->count(1, ['name' => 'M3782', 'owner' => $person]);
    }

    public function testPostRequiresTheFungusSpecies(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/strains', ['json' => ['name' => 'M3782']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='fungusSpecies'])", 1);

        StrainFactory::assert()->empty();
    }

    public function testPostRejectsAnUnknownFungusSpecies(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/strains', ['json' => ['fungusSpecies' => (string) Uuid::v7(), 'name' => 'M3782']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='fungusSpecies'])", 1);

        StrainFactory::assert()->empty();
    }

    public function testPostRejectsAMalformedFungusSpecies(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/strains', ['json' => ['fungusSpecies' => 'not-a-uuid', 'name' => 'M3782']])
            ->assertStatus(422);

        StrainFactory::assert()->empty();
    }

    public function testPostRejectsAMissingOrTooLongName(): void
    {
        $person = PersonFactory::createOne();
        $species = (string) FungusSpeciesFactory::createOne()->getUuid();

        $this->browser()
            ->actingAs($person)
            ->post('/api/strains', ['json' => ['fungusSpecies' => $species]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='name'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/strains', ['json' => ['fungusSpecies' => $species, 'name' => str_repeat('a', 256)]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='name'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/strains', ['json' => ['fungusSpecies' => $species, 'name' => 'M3782', 'supplier' => str_repeat('a', 256)]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='supplier'])", 1);

        StrainFactory::assert()->empty();
    }

    public function testPatchOnlyUpdatesTheSentFields(): void
    {
        $person = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne();
        $newSpecies = FungusSpeciesFactory::createOne();
        $strain = StrainFactory::createOne([
            'owner' => $person,
            'fungusSpecies' => $species,
            'name' => 'Avant',
            'supplier' => 'Un fournisseur',
            'notes' => 'Des notes',
        ]);
        $uri = '/api/strains/'.$strain->getUuid();

        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['name' => 'Après']])
            ->assertStatus(200)
            ->assertJsonMatches('name', 'Après')
            ->assertJsonMatches('fungusSpecies', (string) $species->getUuid())
            ->assertJsonMatches('supplier', 'Un fournisseur')
            ->assertJsonMatches('notes', 'Des notes');

        // The species changes by uuid, the nullable fields accept null, which clears them.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['fungusSpecies' => (string) $newSpecies->getUuid(), 'supplier' => null, 'notes' => null]])
            ->assertStatus(200)
            ->assertJsonMatches('fungusSpecies', (string) $newSpecies->getUuid())
            ->assertJsonMatches('supplier', null)
            ->assertJsonMatches('notes', null);

        // The required ones reject null and a blank or too long name, and a species that does not exist.
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['name' => null]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['name' => '']])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['name' => str_repeat('a', 256)]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['fungusSpecies' => null]])->assertStatus(422);
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['fungusSpecies' => (string) Uuid::v7()]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='fungusSpecies'])", 1);

        StrainFactory::assert()->count(1, ['name' => 'Après', 'fungusSpecies' => $newSpecies]);
    }

    public function testPatchIgnoresAnOwnerInTheBody(): void
    {
        $person = PersonFactory::createOne();
        $other = PersonFactory::createOne();
        $strain = StrainFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->patch('/api/strains/'.$strain->getUuid(), ['json' => ['name' => 'Nouvelle', 'owner' => (string) $other->getId()]])
            ->assertStatus(200);

        StrainFactory::assert()->count(1, ['name' => 'Nouvelle', 'owner' => $person]);
    }

    public function testDeleteRemovesTheStrainButNotItsSpecies(): void
    {
        $person = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne();
        $strain = StrainFactory::createOne(['owner' => $person, 'fungusSpecies' => $species]);
        StrainFactory::createOne(['owner' => $person]);

        $this->browser()
            ->actingAs($person)
            ->delete('/api/strains/'.$strain->getUuid())
            ->assertStatus(204);

        StrainFactory::assert()->count(1);
        FungusSpeciesFactory::assert()->count(2);
    }

    public function testDeleteIsRefusedWhileAnInoculationUsesTheStrain(): void
    {
        $person = PersonFactory::createOne();
        $inoculation = InoculationFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person]), 'state' => 'incubating']),
            'strain' => StrainFactory::createOne(['owner' => $person]),
        ]);
        $uri = '/api/strains/'.$inoculation->getStrain()->getUuid();

        $this->browser()->actingAs($person)->delete($uri)->assertStatus(409);

        StrainFactory::assert()->count(1);
        InoculationFactory::assert()->count(1);

        // Once the inoculation is cancelled, so can the strain.
        $this->browser()->actingAs($person)->delete('/api/inoculations/'.$inoculation->getUuid())->assertStatus(204);
        $this->browser()->actingAs($person)->delete($uri)->assertStatus(204);

        StrainFactory::assert()->empty();
    }
}
