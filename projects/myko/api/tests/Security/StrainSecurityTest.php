<?php

namespace App\Tests\Security;

use App\Factory\FungusSpeciesFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use Lychen\Test\AbstractApiTestCase;

class StrainSecurityTest extends AbstractApiTestCase
{
    public function testAnonymousUserIsDenied(): void
    {
        $uri = '/api/strains/'.StrainFactory::createOne()->getUuid();

        $this->browser()->get('/api/strains')->assertStatus(401);
        $this->browser()->post('/api/strains', ['json' => ['name' => 'Anonyme']])->assertStatus(401);
        $this->browser()->get($uri)->assertStatus(401);
        $this->browser()->patch($uri, ['json' => ['name' => 'Anonyme']])->assertStatus(401);
        $this->browser()->delete($uri)->assertStatus(401);
    }

    public function testAPersonOnlyListsTheirOwnStrains(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        StrainFactory::createMany(2, ['owner' => $alice]);
        $bobsStrain = StrainFactory::createOne(['owner' => $bob]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/strains')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1)
            ->assertJsonMatches('member[0].uuid', (string) $bobsStrain->getUuid());
    }

    public function testTheSpeciesFilterNeverShowsAnotherPersonsStrains(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne();
        StrainFactory::createOne(['owner' => $alice, 'fungusSpecies' => $species]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/strains?fungusSpecies='.$species->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 0);
    }

    public function testAnotherPersonsStrainIsNotFound(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $uri = '/api/strains/'.StrainFactory::createOne(['owner' => $alice, 'name' => 'M3782'])->getUuid();

        $this->browser()->actingAs($bob)->get($uri)->assertStatus(404);
        $this->browser()->actingAs($bob)->patch($uri, ['json' => ['name' => 'Piratée']])->assertStatus(404);
        $this->browser()->actingAs($bob)->delete($uri)->assertStatus(404);

        StrainFactory::assert()->count(1, ['name' => 'M3782', 'owner' => $alice]);
    }
}
