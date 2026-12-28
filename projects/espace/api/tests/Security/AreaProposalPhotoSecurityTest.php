<?php

namespace App\Tests\Security;

use App\Factory\AreaProposalFactory;
use App\Factory\AreaProposalPhotoFactory;
use App\Factory\PersonFactory;
use App\Tests\Utils\InMemoryPhotoStorage;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Test\AbstractApiTestCase;

/**
 * A photo is its proposal's owner's to manage: anyone else gets a 404 on it, as on a listing they
 * may not reach, and sees a proposal's ready photos only, through the proposal they may read.
 */
class AreaProposalPhotoSecurityTest extends AbstractApiTestCase
{
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        InMemoryPhotoStorage::reset();
    }

    public function testAnonymousReachesNoPhoto(): void
    {
        $photo = AreaProposalPhotoFactory::new()->ready()->create([
            'proposal' => AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED]),
        ]);

        $this->browser()
            ->post(\sprintf('/api/area_proposals/%s/photos', $photo->getProposal()?->getUuid()), ['json' => ['contentType' => 'image/jpeg', 'size' => 1000]])
            ->assertStatus(401);
        $this->browser()->get(\sprintf('/api/area_proposal_photos/%s', $photo->getUuid()))->assertStatus(401);
        $this->browser()->delete(\sprintf('/api/area_proposal_photos/%s', $photo->getUuid()))->assertStatus(401);
    }

    public function testAnotherPersonCannotManageSomeoneElsesPhotos(): void
    {
        $stranger = PersonFactory::createOne();
        foreach ([AreaProposalWorkflow::PLACE_DRAFT, AreaProposalWorkflow::PLACE_PUBLISHED] as $place) {
            $proposal = AreaProposalFactory::createOne(['proposer' => PersonFactory::createOne(), 'place' => $place]);
            $photo = AreaProposalPhotoFactory::createOne(['proposal' => $proposal, 'size' => 1000]);
            InMemoryPhotoStorage::upload((string) $photo->getObjectKey(), 1000, 'image/jpeg');
            $uri = \sprintf('/api/area_proposal_photos/%s', $photo->getUuid());

            $this->browser()
                ->actingAs($stranger)
                ->post(\sprintf('/api/area_proposals/%s/photos', $proposal->getUuid()), ['json' => ['contentType' => 'image/jpeg', 'size' => 1000]])
                ->assertStatus(404);
            $this->browser()->actingAs($stranger)->get($uri)->assertStatus(404);
            $this->browser()->actingAs($stranger)->patch($uri.'/confirm')->assertStatus(404);
            $this->browser()->actingAs($stranger)->patch($uri, ['json' => ['position' => 0]])->assertStatus(404);
            $this->browser()->actingAs($stranger)->delete($uri)->assertStatus(404);

            self::assertTrue(InMemoryPhotoStorage::has((string) $photo->getObjectKey()));
        }
        AreaProposalPhotoFactory::assert()->count(2);
    }

    public function testAProposalsPhotosShowOnlyToWhoMayReadIt(): void
    {
        $owner = PersonFactory::createOne();
        $draft = AreaProposalFactory::createOne(['proposer' => $owner, 'place' => AreaProposalWorkflow::PLACE_DRAFT]);
        AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $draft]);
        $published = AreaProposalFactory::createOne(['proposer' => $owner, 'place' => AreaProposalWorkflow::PLACE_PUBLISHED]);
        $ready = AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $published]);
        AreaProposalPhotoFactory::createOne(['proposal' => $published]);
        $stranger = PersonFactory::createOne();

        $this->browser()->actingAs($stranger)->get(\sprintf('/api/area_proposals/%s', $draft->getUuid()))->assertStatus(404);
        $this->browser()
            ->actingAs($stranger)
            ->get(\sprintf('/api/area_proposals/%s', $published->getUuid()))
            ->assertStatus(200)
            ->assertJsonMatches('photos[*].uuid', [(string) $ready->getUuid()]);
    }
}
