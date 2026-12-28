<?php

namespace App\Tests\Security;

use App\Factory\AreaMatchFactory;
use App\Factory\AreaMatchMessageFactory;
use App\Factory\PersonFactory;
use Lychen\Test\AbstractApiTestCase;

/**
 * A contact and its messages are its two parties' only: anyone else gets a 404 on every one of
 * its operations, and finds none of them in a list.
 */
class AreaMatchSecurityTest extends AbstractApiTestCase
{
    public function testAThirdPersonNeitherReadsNorWritesInAContact(): void
    {
        $match = AreaMatchFactory::new()->accepted()->create();
        $message = AreaMatchMessageFactory::createOne(['match' => $match, 'author' => $match->getRequester()]);
        $stranger = PersonFactory::createOne();
        $iri = '/api/area_matches/'.$match->getUuid();

        $this->browser()->actingAs($stranger)->get($iri)->assertStatus(404);
        $this->browser()->actingAs($stranger)->get('/api/area_match_messages/'.$message->getUuid())->assertStatus(404);
        foreach (['accept', 'decline', 'cancel', 'agree', 'read'] as $action) {
            $this->browser()->actingAs($stranger)->patch($iri.'/'.$action)->assertStatus(404);
        }
        $this->browser()->actingAs($stranger)->post($iri.'/messages', ['json' => ['content' => 'Bonjour']])->assertStatus(404);

        $this->browser()->actingAs($stranger)->get('/api/area_matches')->assertJsonMatches('totalItems', 0);
        $this->browser()->actingAs($stranger)->get('/api/area_matches/place_counts')->assertJsonMatches('max(values(counts))', 0);
        $this->browser()->actingAs($stranger)->get('/api/area_match_messages?match='.$match->getUuid())->assertJsonMatches('totalItems', 0);
        self::assertNull($message->getReadAt());
    }

    public function testAnonymousRequestsReachNoContact(): void
    {
        $match = AreaMatchFactory::new()->accepted()->create();
        $iri = '/api/area_matches/'.$match->getUuid();

        $this->browser()->get('/api/area_matches')->assertStatus(401);
        $this->browser()->get($iri)->assertStatus(401);
        $this->browser()->post('/api/area_matches', ['json' => []])->assertStatus(401);
        $this->browser()->post($iri.'/messages', ['json' => ['content' => 'Bonjour']])->assertStatus(401);
        $this->browser()->get('/api/area_match_messages?match='.$match->getUuid())->assertStatus(401);
    }

    public function testAMessagesListNeedsItsContact(): void
    {
        $this->browser()->actingAs(PersonFactory::createOne())->get('/api/area_match_messages')->assertStatus(422);
    }
}
