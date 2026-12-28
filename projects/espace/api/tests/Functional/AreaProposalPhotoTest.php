<?php

namespace App\Tests\Functional;

use App\Entity\AreaProposal;
use App\Entity\AreaProposalPhoto;
use App\Entity\Enum\PhotoStatus;
use App\Factory\AreaProposalFactory;
use App\Factory\AreaProposalPhotoFactory;
use App\Factory\PersonFactory;
use App\Storage\PhotoRules;
use App\Tests\Utils\InMemoryPhotoStorage;
use App\Tests\Utils\TestImage;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * A proposal's photos: added with an upload URL, uploaded straight to the storage, confirmed,
 * moved, removed with their objects, shown through the proposal once ready.
 */
class AreaProposalPhotoTest extends AbstractApiTestCase
{
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        InMemoryPhotoStorage::reset();
    }

    public function testTheOwnerAddsUploadsAndConfirmsAPhoto(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner]);

        $this->browser()
            ->actingAs($owner)
            ->post(\sprintf('/api/area_proposals/%s/photos', $proposal->getUuid()), ['json' => ['contentType' => 'image/webp', 'size' => 123_456]])
            ->assertStatus(201)
            ->assertJsonMatches('status', 'pending')
            ->assertJsonMatches('contentType', 'image/webp')
            ->assertJsonMatches('size', 123_456)
            ->assertJsonMatches('position', 0)
            ->assertJsonMatches('url', null)
            ->assertJsonMatches("starts_with(uploadUrl, 'https://storage.test/area-proposals/{$proposal->getUuid()}/')", true)
            ->assertJsonMatches("contains(uploadUrl, '.webp?method=PUT&expires=')", true);

        $photo = AreaProposalPhotoFactory::first();
        self::assertSame(PhotoStatus::Pending, $photo->getStatus());
        InMemoryPhotoStorage::upload((string) $photo->getObjectKey(), 123_456, 'image/webp');

        $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s/confirm', $photo->getUuid()))
            ->assertStatus(200)
            ->assertJsonMatches('status', 'ready')
            ->assertJsonMatches('uploadUrl', null)
            ->assertJsonMatches('url', \sprintf('https://storage.test/%s?expires=%d', $photo->getObjectKey(), new \DateTimeImmutable(PhotoRules::DOWNLOAD_TTL)->getTimestamp()));

        $this->browser()
            ->actingAs($owner)
            ->get(\sprintf('/api/area_proposals/%s', $proposal->getUuid()))
            ->assertStatus(200)
            ->assertJsonMatches('length(photos)', 1)
            ->assertJsonMatches('photos[0].uuid', (string) $photo->getUuid())
            ->assertJsonMatches("starts_with(photos[0].url, 'https://storage.test/{$photo->getObjectKey()}?expires=')", true);
    }

    public function testAProposalShowsItsReadyPhotosOnlyInTheirOrder(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED]);
        $second = AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal, 'position' => 1]);
        AreaProposalPhotoFactory::createOne(['proposal' => $proposal]);
        $first = AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal, 'position' => 0]);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get(\sprintf('/api/area_proposals/%s', $proposal->getUuid()))
            ->assertStatus(200)
            ->assertJsonMatches('photos[*].uuid', [(string) $first->getUuid(), (string) $second->getUuid()]);
    }

    public function testTheUploadIsChecked(): void
    {
        $owner = PersonFactory::createOne();
        $photo = AreaProposalPhotoFactory::createOne([
            'proposal' => AreaProposalFactory::createOne(['proposer' => $owner]),
            'size' => 1000,
            'contentType' => 'image/png',
        ]);
        $confirm = \sprintf('/api/area_proposal_photos/%s/confirm', $photo->getUuid());

        // Nothing uploaded yet: the upload may still come.
        $this->browser()->actingAs($owner)->patch($confirm)->assertStatus(409);
        self::assertSame(PhotoStatus::Pending, $photo->getStatus());

        // Another file than the one announced is removed, to be uploaded again.
        InMemoryPhotoStorage::upload((string) $photo->getObjectKey(), 2000, 'image/png');
        $this->browser()->actingAs($owner)->patch($confirm)->assertStatus(422);
        self::assertFalse(InMemoryPhotoStorage::has((string) $photo->getObjectKey()));

        InMemoryPhotoStorage::upload((string) $photo->getObjectKey(), 1000, 'image/jpeg');
        $this->browser()->actingAs($owner)->patch($confirm)->assertStatus(422);

        InMemoryPhotoStorage::upload((string) $photo->getObjectKey(), 1000, 'image/png');
        $this->browser()->actingAs($owner)->patch($confirm)->assertStatus(200)->assertJsonMatches('status', 'ready');
        // Confirming it again changes nothing.
        $this->browser()->actingAs($owner)->patch($confirm)->assertStatus(200)->assertJsonMatches('status', 'ready');
    }

    /**
     * The upload URL still holds after the confirmation, and the file of a phone says where it was
     * taken: what is shown is a copy, cleaned, under a key no one was given a URL to write to.
     */
    public function testThePhotoShownIsACleanCopyTheUploadUrlCannotReach(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner]);
        $photo = AreaProposalPhotoFactory::createOne(['proposal' => $proposal, 'size' => 1000, 'contentType' => 'image/jpeg']);
        $uploadKey = (string) $photo->getObjectKey();
        InMemoryPhotoStorage::upload($uploadKey, 1000, 'image/jpeg');
        self::assertStringContainsString(TestImage::SECRET, (string) InMemoryPhotoStorage::content($uploadKey));

        $url = $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s/confirm', $photo->getUuid()))
            ->assertStatus(200)
            ->json()->decoded()['url'];

        self::assertStringNotContainsString($uploadKey, $url);
        self::assertCount(1, InMemoryPhotoStorage::keys(), 'What was uploaded is gone.');
        [$shownKey] = InMemoryPhotoStorage::keys();
        self::assertStringContainsString($shownKey, $url);
        $shown = (string) InMemoryPhotoStorage::content($shownKey);
        self::assertStringNotContainsString(TestImage::SECRET, $shown);

        // The size is the one of the file shown.
        $this->browser()
            ->actingAs($owner)
            ->get(\sprintf('/api/area_proposal_photos/%s', $photo->getUuid()))
            ->assertStatus(200)
            ->assertJsonMatches('size', \strlen($shown));

        // Uploaded again to the same URL: the photo does not change.
        InMemoryPhotoStorage::upload($uploadKey, 2000, 'image/jpeg');
        $this->browser()->actingAs($owner)->patch(\sprintf('/api/area_proposal_photos/%s/confirm', $photo->getUuid()))->assertStatus(200);
        self::assertSame($shown, InMemoryPhotoStorage::content($shownKey));
    }

    public function testAFileThatIsNoImageIsRefusedWhateverItSaysItIs(): void
    {
        $owner = PersonFactory::createOne();
        $photo = AreaProposalPhotoFactory::createOne([
            'proposal' => AreaProposalFactory::createOne(['proposer' => $owner]),
            'size' => 13,
            'contentType' => 'image/jpeg',
        ]);
        InMemoryPhotoStorage::upload((string) $photo->getObjectKey(), 13, 'image/jpeg', '<html></html>');

        $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s/confirm', $photo->getUuid()))
            ->assertStatus(422);

        self::assertSame([], InMemoryPhotoStorage::keys());
        self::assertSame(PhotoStatus::Pending, $photo->getStatus());
    }

    public function testAPhotoIsAJpegPngOrWebpOfFiveMegabytesAtMost(): void
    {
        $owner = PersonFactory::createOne();
        $uri = \sprintf('/api/area_proposals/%s/photos', AreaProposalFactory::createOne(['proposer' => $owner])->getUuid());

        $this->browser()
            ->actingAs($owner)
            ->post($uri, ['json' => ['contentType' => 'image/gif', 'size' => 1000]])
            ->assertStatus(422)
            ->assertJsonMatches('violations[0].propertyPath', 'contentType');
        $this->browser()
            ->actingAs($owner)
            ->post($uri, ['json' => ['contentType' => 'image/jpeg', 'size' => PhotoRules::MAX_SIZE + 1]])
            ->assertStatus(422)
            ->assertJsonMatches('violations[0].propertyPath', 'size');
        $this->browser()
            ->actingAs($owner)
            ->post($uri, ['json' => ['contentType' => 'image/jpeg', 'size' => PhotoRules::MAX_SIZE]])
            ->assertStatus(201);
    }

    public function testAProposalHasTenPhotosAtMost(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner]);
        AreaProposalPhotoFactory::createMany(PhotoRules::MAX_PHOTOS, ['proposal' => $proposal]);

        $this->browser()
            ->actingAs($owner)
            ->post(\sprintf('/api/area_proposals/%s/photos', $proposal->getUuid()), ['json' => ['contentType' => 'image/jpeg', 'size' => 1000]])
            ->assertStatus(422);
    }

    public function testTheOwnerMovesAPhoto(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner]);
        [$a, $b, $c] = array_map(
            static fn (int $position): AreaProposalPhoto => AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal, 'position' => $position]),
            [0, 1, 2],
        );

        $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s', $c->getUuid()), ['json' => ['position' => 0]])
            ->assertStatus(200)
            ->assertJsonMatches('position', 0);
        self::assertSame($this->uuids($c, $a, $b), $this->readyPhotos($proposal));

        // Past the last, it becomes the last.
        $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s', $c->getUuid()), ['json' => ['position' => 99]])
            ->assertStatus(200)
            ->assertJsonMatches('position', 2);
        self::assertSame($this->uuids($a, $b, $c), $this->readyPhotos($proposal));

        $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s', $a->getUuid()), ['json' => ['position' => -1]])
            ->assertStatus(422);

        $pending = AreaProposalPhotoFactory::createOne(['proposal' => $proposal]);
        $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s', $pending->getUuid()), ['json' => ['position' => 0]])
            ->assertStatus(409);
    }

    public function testRemovingAPhotoRemovesItsObject(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner]);
        [$a, $b, $c] = array_map(
            static fn (int $position): AreaProposalPhoto => AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal, 'position' => $position]),
            [0, 1, 2],
        );
        foreach ([$a, $b, $c] as $photo) {
            InMemoryPhotoStorage::upload((string) $photo->getObjectKey(), (int) $photo->getSize(), (string) $photo->getContentType());
        }
        $removedKey = (string) $a->getObjectKey();

        $this->browser()
            ->actingAs($owner)
            ->delete(\sprintf('/api/area_proposal_photos/%s', $a->getUuid()))
            ->assertStatus(204);

        self::assertFalse(InMemoryPhotoStorage::has($removedKey));
        self::assertTrue(InMemoryPhotoStorage::has((string) $b->getObjectKey()));
        self::assertSame($this->uuids($b, $c), $this->readyPhotos($proposal));
    }

    public function testRemovingAProposalRemovesItsPhotosObjects(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner]);
        $photo = AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal]);
        $key = (string) $photo->getObjectKey();
        InMemoryPhotoStorage::upload($key, 1000, 'image/jpeg');

        $this->browser()
            ->actingAs($owner)
            ->delete(\sprintf('/api/area_proposals/%s', $proposal->getUuid()))
            ->assertStatus(204);

        self::assertFalse(InMemoryPhotoStorage::has($key));
        AreaProposalPhotoFactory::assert()->empty();
    }

    public function testTheMoreThanADraftsPhotosDoNotChange(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner, 'place' => AreaProposalWorkflow::PLACE_VERIFICATION]);
        $photo = AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal]);

        $this->browser()
            ->actingAs($owner)
            ->post(\sprintf('/api/area_proposals/%s/photos', $proposal->getUuid()), ['json' => ['contentType' => 'image/jpeg', 'size' => 1000]])
            ->assertStatus(409);
        $this->browser()
            ->actingAs($owner)
            ->patch(\sprintf('/api/area_proposal_photos/%s', $photo->getUuid()), ['json' => ['position' => 0]])
            ->assertStatus(409);
        $this->browser()
            ->actingAs($owner)
            ->delete(\sprintf('/api/area_proposal_photos/%s', $photo->getUuid()))
            ->assertStatus(409);
        AreaProposalPhotoFactory::assert()->count(1);
    }

    public function testThePurgeRemovesThePhotosWhoseUploadNeverCame(): void
    {
        $stale = AreaProposalPhotoFactory::createOne();
        $staleKey = (string) $stale->getObjectKey();
        InMemoryPhotoStorage::upload($staleKey, 1000, 'image/jpeg');
        $stale->setCreatedAt(new \DateTimeImmutable('-2 hours'));
        AreaProposalPhotoFactory::new()->ready()->create()->setCreatedAt(new \DateTimeImmutable('-2 hours'));
        AreaProposalPhotoFactory::createOne();
        self::getContainer()->get('doctrine')->getManager()->flush();

        $command = new CommandTester(new Application(self::bootKernel())->find('app:area-proposal-photos:purge-pending'));
        $command->execute([]);

        $command->assertCommandIsSuccessful();
        self::assertStringContainsString('1 pending photo(s) removed', $command->getDisplay());
        self::assertFalse(InMemoryPhotoStorage::has($staleKey));
        AreaProposalPhotoFactory::assert()->count(2);
    }

    /**
     * The proposal's ready photos as the database holds them now: rank => uuid.
     *
     * @return list<string>
     */
    private function readyPhotos(AreaProposal $proposal): array
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $entityManager->clear();
        $fresh = $entityManager->find(AreaProposal::class, $proposal->getId());
        self::assertInstanceOf(AreaProposal::class, $fresh);

        $photos = $fresh->getReadyPhotos();
        self::assertSame(array_keys($photos), array_map(static fn (AreaProposalPhoto $photo): int => $photo->getPosition(), $photos), 'The ready photos are ranked from 0, without a gap.');

        return array_map(static fn (AreaProposalPhoto $photo): string => (string) $photo->getUuid(), $photos);
    }

    /**
     * @return list<string>
     */
    private function uuids(AreaProposalPhoto ...$photos): array
    {
        return array_values(array_map(static fn (AreaProposalPhoto $photo): string => (string) $photo->getUuid(), $photos));
    }
}
