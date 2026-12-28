<?php

namespace App\Tests\Security;

use App\Factory\AreaProposalFactory;
use App\Factory\AreaRequestFactory;
use App\Factory\PersonFactory;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Lychen\Test\AbstractApiTestCase;

/**
 * A listing's precise coordinates never leave the API: it gives them rounded to about a
 * kilometre, and measures every distance from there, so that no search pinpoints a listing.
 */
class AreaListingLocationSecurityTest extends AbstractApiTestCase
{
    private const float LATITUDE = 45.767634;
    private const float LONGITUDE = 4.834312;

    public function testNoResponseGivesThePreciseCoordinates(): void
    {
        $proposal = AreaProposalFactory::createOne([
            'place' => AreaProposalWorkflow::PLACE_PUBLISHED,
            'latitude' => self::LATITUDE,
            'longitude' => self::LONGITUDE,
        ]);
        $request = AreaRequestFactory::createOne([
            'place' => AreaRequestWorkflow::PLACE_ACTIVE,
            'latitude' => self::LATITUDE,
            'longitude' => self::LONGITUDE,
        ]);

        foreach ([
            '/api/area_proposals/'.$proposal->getUuid(),
            '/api/area_proposals',
            '/api/area_proposals?near=45.76,4.84&radius=2',
            '/api/area_requests/'.$request->getUuid(),
            '/api/area_requests',
            '/api/area_requests?near=45.76,4.84&radius=2',
        ] as $uri) {
            $content = $this->browser()
                ->actingAs(PersonFactory::createOne())
                ->get($uri)
                ->assertStatus(200)
                ->content();

            self::assertStringContainsString('45.77', $content, $uri);
            self::assertStringNotContainsString('45.767', $content, $uri);
            self::assertStringNotContainsString('4.834', $content, $uri);
        }
    }

    public function testADistanceIsMeasuredFromThePublicPosition(): void
    {
        AreaProposalFactory::createOne([
            'place' => AreaProposalWorkflow::PLACE_PUBLISHED,
            'latitude' => self::LATITUDE,
            'longitude' => self::LONGITUDE,
        ]);
        $user = PersonFactory::createOne();

        // At the precise point, the listing is still 400 m away: where the API says it lies.
        $this->browser()->actingAs($user)->get('/api/area_proposals?near=45.767634,4.834312&radius=1')
            ->assertStatus(200)
            ->assertJsonMatches('member[0].distance', 0.4);
        $this->browser()->actingAs($user)->get('/api/area_proposals?near=45.77,4.83&radius=1')
            ->assertStatus(200)
            ->assertJsonMatches('member[0].distance', 0.0);
    }

    public function testTheRadiusCannotNarrowBelowAKilometre(): void
    {
        $user = PersonFactory::createOne();

        foreach (['radius=0', 'radius=0.1', 'radius=500', 'near=lyon', 'near=95,4'] as $query) {
            $this->browser()->actingAs($user)->get('/api/area_proposals?near=45.77,4.83&'.$query)->assertStatus(422);
        }
    }
}
