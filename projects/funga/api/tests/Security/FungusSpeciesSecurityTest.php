<?php

namespace App\Tests\Security;

use App\Factory\FungusSpeciesFactory;
use App\Factory\PersonFactory;
use Lychen\Test\AbstractApiTestCase;

class FungusSpeciesSecurityTest extends AbstractApiTestCase
{
    public function testAnAnonymousUserReadsNothing(): void
    {
        $species = FungusSpeciesFactory::createOne();

        $this->browser()->get('/api/fungus_species')->assertStatus(401);
        $this->browser()->get('/api/fungus_species/'.$species->getUuid())->assertStatus(401);
    }

    public function testASignedInUserWritesNothing(): void
    {
        $person = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne(['code' => 'shiitake']);
        $body = ['json' => ['code' => 'oyster', 'scientificName' => 'Pleurotus ostreatus']];

        $this->browser()->actingAs($person)->post('/api/fungus_species', $body)->assertStatus(405);
        $this->browser()->actingAs($person)->patch('/api/fungus_species/'.$species->getUuid(), $body)->assertStatus(405);
        $this->browser()->actingAs($person)->delete('/api/fungus_species/'.$species->getUuid())->assertStatus(405);

        FungusSpeciesFactory::assert()->count(1);
        FungusSpeciesFactory::assert()->exists(['code' => 'shiitake']);
    }
}
