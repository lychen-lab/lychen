<?php

namespace App\Tests\Security;

use App\Factory\FungusSpeciesFactory;
use App\Factory\PersonFactory;
use Lychen\Test\AbstractApiTestCase;
use Lychen\UtilZitadelBundle\Services\OpenIDConnect;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

class FungusSpeciesSecurityTest extends AbstractApiTestCase
{
    public function testAnAnonymousUserReadsNothing(): void
    {
        $species = FungusSpeciesFactory::createOne();

        $this->browser()->get('/api/fungus_species')->assertStatus(401);
        $this->browser()->get('/api/fungus_species/'.$species->getUuid())->assertStatus(401);
    }

    public function testAZitadelTokenReadsTheSpecies(): void
    {
        FungusSpeciesFactory::createOne(['code' => 'shiitake']);

        $this->browser()
            ->addMock(OpenIDConnect::class, $this->zitadel(
                new JsonMockResponse(['active' => true]),
                new JsonMockResponse([
                    'sub' => '312345678901234567',
                    'email' => 'someone@lychen.example',
                    'given_name' => 'Some',
                    'family_name' => 'One',
                ]),
            ))
            ->get('/api/fungus_species', ['headers' => ['Authorization' => 'Bearer access-token']])
            ->assertStatus(200)
            ->assertJsonMatches('member[].code', ['shiitake']);

        // Created on their first authenticated request.
        PersonFactory::assert()->exists(['authId' => '312345678901234567']);
    }

    public function testAnInactiveTokenReadsNothing(): void
    {
        $this->browser()
            ->addMock(OpenIDConnect::class, $this->zitadel(new JsonMockResponse(['active' => false])))
            ->get('/api/fungus_species', ['headers' => ['Authorization' => 'Bearer expired-token']])
            ->assertStatus(401);

        PersonFactory::assert()->empty();
    }

    public function testASignedInUserWritesNothing(): void
    {
        $person = PersonFactory::createOne();
        $species = FungusSpeciesFactory::createOne(['code' => 'shiitake', 'scientificName' => 'Lentinula edodes']);
        $item = '/api/fungus_species/'.$species->getUuid();
        $body = ['json' => ['code' => 'oyster', 'scientificName' => 'Pleurotus ostreatus']];

        $this->browser()->actingAs($person)->post('/api/fungus_species', $body)->assertStatus(405);
        $this->browser()->actingAs($person)->put($item, $body)->assertStatus(405);
        $this->browser()->actingAs($person)->patch($item, $body)->assertStatus(405);
        $this->browser()->actingAs($person)->delete($item)->assertStatus(405);

        FungusSpeciesFactory::assert()->count(1);
        FungusSpeciesFactory::assert()->exists(['code' => 'shiitake', 'scientificName' => 'Lentinula edodes']);
    }

    private function zitadel(JsonMockResponse ...$responses): OpenIDConnect
    {
        return new OpenIDConnect(new MockHttpClient($responses), 'https://zitadel.example', 'client', 'secret');
    }
}
