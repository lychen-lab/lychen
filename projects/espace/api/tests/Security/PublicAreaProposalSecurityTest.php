<?php

namespace App\Tests\Security;

use App\Factory\AreaProposalFactory;
use App\Factory\AreaProposalPhotoFactory;
use App\Factory\PersonFactory;
use App\Tests\Utils\InMemoryPhotoStorage;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Test\AbstractApiTestCase;

/**
 * The public reads give the published proposals only, to anyone, and nothing of whom they
 * belong to nor exactly where they are; the rest of the API stays closed to anonymous requests.
 */
class PublicAreaProposalSecurityTest extends AbstractApiTestCase
{
    /** Every field a public proposal may give: any other would be a leak. */
    private const array PUBLIC_FIELDS = [
        '@context', '@id', '@type', 'uuid', 'createdAt', 'title', 'description', 'surfaceToShare',
        'city', 'postalCode', 'activities', 'latitude', 'longitude', 'distance', 'areaType',
        'waterAccess', 'toolsAvailable', 'storageAvailable', 'accessibleForReducedMobility',
        'sunExposure', 'soilType', 'compensation', 'rules', 'availableFrom', 'availableUntil', 'photo',
    ];

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        InMemoryPhotoStorage::reset();
    }

    public function testAProposalNotPublishedIsNotFoundEvenByItsOwner(): void
    {
        $owner = PersonFactory::createOne();
        foreach ([AreaProposalWorkflow::PLACE_DRAFT, AreaProposalWorkflow::PLACE_VERIFICATION, AreaProposalWorkflow::PLACE_ARCHIVED] as $place) {
            $proposal = AreaProposalFactory::createOne(['proposer' => $owner, 'place' => $place]);
            $uri = \sprintf('/api/public/area_proposals/%s', $proposal->getUuid());

            $this->browser()->get($uri)->assertStatus(404);
            $this->browser()->actingAs($owner)->get($uri)->assertStatus(404);
        }

        $this->browser()->get('/api/public/area_proposals')->assertJsonMatches('totalItems', 0);
        $this->browser()->actingAs($owner)->get('/api/public/area_proposals?mine=true')->assertJsonMatches('totalItems', 0);
    }

    public function testAProposalGivesNothingOfItsOwnerNorItsExactPoint(): void
    {
        $proposal = AreaProposalFactory::createOne([
            'proposer' => PersonFactory::createOne(['givenName' => 'Camille', 'familyName' => 'Tournesol']),
            'place' => AreaProposalWorkflow::PLACE_PUBLISHED,
            'rejectionReason' => 'Une ancienne raison',
            'latitude' => 45.767634,
            'longitude' => 4.834312,
        ]);
        AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal]);

        $item = $this->browser()
            ->get(\sprintf('/api/public/area_proposals/%s?near=45.7,4.8', $proposal->getUuid()))
            ->assertStatus(200)
            ->json()
            ->decoded();
        $collection = $this->browser()->get('/api/public/area_proposals?near=45.7,4.8')->json()->decoded();

        self::assertIsArray($item);
        self::assertIsArray($collection);
        foreach ([$item, ...$collection['member']] as $proposalJson) {
            self::assertSame([], array_values(array_diff(array_keys($proposalJson), self::PUBLIC_FIELDS)));
            self::assertSame(45.77, $proposalJson['latitude']);
            self::assertSame(4.83, $proposalJson['longitude']);
            $encoded = (string) json_encode($proposalJson);
            foreach (['Camille', 'Tournesol', 'Une ancienne raison', '45.767634', '4.834312'] as $secret) {
                self::assertStringNotContainsString($secret, $encoded);
            }
        }
    }

    public function testTheRestOfTheApiStaysClosedToAnonymousRequests(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED]);

        $this->browser()->get('/api/area_proposals')->assertStatus(401);
        $this->browser()->get(\sprintf('/api/area_proposals/%s', $proposal->getUuid()))->assertStatus(401);
        $this->browser()->get('/api/area_requests')->assertStatus(401);
        // The public prefix reads only.
        $this->browser()->post('/api/public/area_proposals', ['json' => ['title' => 'x']])->assertStatus(405);
        $this->browser()->delete(\sprintf('/api/public/area_proposals/%s', $proposal->getUuid()))->assertStatus(405);
    }
}
