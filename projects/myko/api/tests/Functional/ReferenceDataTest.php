<?php

namespace App\Tests\Functional;

use App\Factory\FungusSpeciesFactory;
use App\Factory\PersonFactory;
use App\Factory\WoodSpeciesFactory;
use App\Story\DefaultFungusSpeciesStory;
use App\Story\DefaultWoodSpeciesStory;
use Lychen\Test\AbstractApiTestCase;

class ReferenceDataTest extends AbstractApiTestCase
{
    public function testAFungusSpeciesIsReadByItsUuid(): void
    {
        $species = FungusSpeciesFactory::createOne(['code' => 'shiitake', 'scientificName' => 'Lentinula edodes']);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species/'.$species->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('code', 'shiitake')
            ->assertJsonMatches('scientificName', 'Lentinula edodes');
    }

    public function testAWoodSpeciesIsReadByItsUuid(): void
    {
        $species = WoodSpeciesFactory::createOne(['code' => 'oak', 'scientificName' => 'Quercus']);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/wood_species/'.$species->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('code', 'oak')
            ->assertJsonMatches('scientificName', 'Quercus');
    }

    public function testTheFungusSpeciesStorySeedsTheListEveryoneReads(): void
    {
        DefaultFungusSpeciesStory::load();

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', \count(DefaultFungusSpeciesStory::ALL))
            ->assertJsonMatches("length(member[?code=='shiitake' && scientificName=='Lentinula edodes'])", 1);
    }

    public function testTheWoodSpeciesStorySeedsTheListEveryoneReads(): void
    {
        DefaultWoodSpeciesStory::load();

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/wood_species')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', \count(DefaultWoodSpeciesStory::ALL))
            ->assertJsonMatches("length(member[?code=='oak' && scientificName=='Quercus'])", 1);
    }
}
