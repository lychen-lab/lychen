<?php

namespace App\Tests\Functional;

use App\Factory\FungusSpeciesFactory;
use App\Factory\PersonFactory;
use App\Story\DefaultFungusSpeciesStory;
use Lychen\Test\AbstractApiTestCase;

class FungusSpeciesTest extends AbstractApiTestCase
{
    public function testASpeciesIsReadByItsUuid(): void
    {
        $species = FungusSpeciesFactory::createOne(['code' => 'shiitake', 'scientificName' => 'Lentinula edodes']);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species/'.$species->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('uuid', (string) $species->getUuid())
            ->assertJsonMatches('code', 'shiitake')
            ->assertJsonMatches('scientificName', 'Lentinula edodes');
    }

    public function testTheSpeciesAreListedByCode(): void
    {
        FungusSpeciesFactory::createOne(['code' => 'shiitake']);
        FungusSpeciesFactory::createOne(['code' => 'maitake']);
        FungusSpeciesFactory::createOne(['code' => 'oyster']);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species')
            ->assertStatus(200)
            ->assertJsonMatches('member[].code', ['maitake', 'oyster', 'shiitake']);
    }

    public function testTheStorySeedsTheListEveryoneReads(): void
    {
        DefaultFungusSpeciesStory::load();

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', \count(DefaultFungusSpeciesStory::ALL))
            ->assertJsonMatches("length(member[?code=='shiitake' && scientificName=='Lentinula edodes'])", 1);
    }
}
