<?php

namespace App\Tests\Functional;

use App\Entity\AreaProposal;
use App\Entity\Enum\AreaType;
use App\Entity\Enum\PhotoStatus;
use App\Factory\AreaProposalFactory;
use App\Factory\AreaProposalPhotoFactory;
use App\Tests\Utils\InMemoryPhotoStorage;
use App\Tests\Utils\StubGeocoder;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Test\AbstractApiTestCase;

/**
 * The published proposals, as anyone reads them without signing in: the public site's listings.
 */
class PublicAreaProposalTest extends AbstractApiTestCase
{
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        InMemoryPhotoStorage::reset();
    }

    public function testAnyoneReadsThePublishedProposalsOnly(): void
    {
        $this->publishedProposalIn('Lyon', '69001');
        $this->publishedProposalIn('Lille', '59000');
        foreach ([AreaProposalWorkflow::PLACE_DRAFT, AreaProposalWorkflow::PLACE_VERIFICATION, AreaProposalWorkflow::PLACE_ARCHIVED] as $place) {
            AreaProposalFactory::createOne(['title' => $place, 'place' => $place]);
        }

        $this->browser()
            ->get('/api/public/area_proposals')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 2)
            ->assertJsonMatches('sort(member[*].title)', ['Lille', 'Lyon'])
            ->assertJsonMatches("starts_with(member[0].\"@id\", '/api/public/area_proposals/')", true);
    }

    public function testAProposalGivesItsPointRoundedAndItsFirstPhoto(): void
    {
        $proposal = AreaProposalFactory::createOne([
            'title' => 'Potager',
            'place' => AreaProposalWorkflow::PLACE_PUBLISHED,
            'postalCode' => '69001',
            'city' => 'Lyon',
            'latitude' => StubGeocoder::KNOWN['69001'][0],
            'longitude' => StubGeocoder::KNOWN['69001'][1],
            'areaType' => AreaType::Orchard,
        ]);
        AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal, 'position' => 1]);
        $first = AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal, 'position' => 0]);
        AreaProposalPhotoFactory::createOne(['proposal' => $proposal, 'position' => 2, 'status' => PhotoStatus::Pending]);

        $this->browser()
            ->get(\sprintf('/api/public/area_proposals/%s', $proposal->getUuid()))
            ->assertStatus(200)
            ->assertJsonMatches('title', 'Potager')
            ->assertJsonMatches('city', 'Lyon')
            ->assertJsonMatches('postalCode', '69001')
            ->assertJsonMatches('areaType', 'orchard')
            ->assertJsonMatches('latitude', 45.77)
            ->assertJsonMatches('longitude', 4.83)
            ->assertJsonMatches('photo.uuid', (string) $first->getUuid())
            ->assertJsonMatches("starts_with(photo.url, 'https://storage.test/{$first->getObjectKey()}?expires=')", true);
    }

    public function testTheSiteFiltersAndSearchesAroundAPoint(): void
    {
        $this->publishedProposalIn('Lyon', '69001', ['areaType' => AreaType::Garden]);
        $this->publishedProposalIn('Villeurbanne', '69100', ['areaType' => AreaType::Field]);
        $this->publishedProposalIn('Lille', '59000', ['areaType' => AreaType::Garden]);

        $this->browser()
            ->get('/api/public/area_proposals?areaType=garden')
            ->assertJsonMatches('sort(member[*].title)', ['Lille', 'Lyon']);
        $this->browser()
            ->get('/api/public/area_proposals?city=lill')
            ->assertJsonMatches('member[*].title', ['Lille']);
        $this->browser()
            ->get('/api/public/area_proposals?near=45.7676,4.8343&radius=5')
            ->assertJsonMatches('sort_by(member, &distance)[*].[title, distance]', [['Lyon', 0.4], ['Villeurbanne', 3.6]]);
    }

    public function testThePagesAreBounded(): void
    {
        foreach (['Lyon' => '69001', 'Villeurbanne' => '69100', 'Lille' => '59000'] as $city => $postalCode) {
            $this->publishedProposalIn($city, $postalCode);
        }

        $this->browser()
            ->get('/api/public/area_proposals?itemsPerPage=2')
            ->assertJsonMatches('totalItems', 3)
            ->assertJsonMatches('length(member)', 2)
            ->assertJsonMatches('view.next', '/api/public/area_proposals?itemsPerPage=2&page=2');

        // No client turns the pages off, which would read every proposal at once.
        $this->browser()
            ->get('/api/public/area_proposals?itemsPerPage=2&pagination=false')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 3)
            ->assertJsonMatches('length(member)', 2);
    }

    public function testASurfaceThatIsNotAWholeNumberIsRefused(): void
    {
        foreach (['[gte]=12.5', '[gte]=abc', '[lte]=99999999999', '[between]=10..12.5'] as $filter) {
            $this->browser()
                ->get('/api/public/area_proposals?surfaceToShare'.$filter)
                ->assertStatus(422);
        }
    }

    public function testAResponseIsCachedPubliclyAndRevalidatedWithItsETag(): void
    {
        $proposal = $this->publishedProposalIn('Lyon', '69001');
        AreaProposalPhotoFactory::new()->ready()->create(['proposal' => $proposal]);
        $uri = \sprintf('/api/public/area_proposals/%s', $proposal->getUuid());

        $etag = (string) $this->browser()
            ->get($uri)
            ->assertStatus(200)
            ->assertHeaderContains('Cache-Control', 'public')
            ->assertHeaderContains('Cache-Control', 'max-age=60')
            ->client()
            ->getInternalResponse()
            ->getHeader('ETag');
        self::assertNotSame('', $etag);

        // The same photo URL for a while: the same representation, so the same ETag.
        $this->browser()
            ->get($uri, ['headers' => ['If-None-Match' => $etag]])
            ->assertStatus(304)
            ->assertHeaderEquals('ETag', $etag);
        $this->browser()
            ->get($uri, ['headers' => ['If-None-Match' => '"another"']])
            ->assertStatus(200);
    }

    public function testThePublicSiteMayReadThemFromABrowser(): void
    {
        $this->publishedProposalIn('Lyon', '69001');

        $this->browser()
            ->get('/api/public/area_proposals', ['headers' => ['Origin' => 'https://espace.lychen.org']])
            ->assertStatus(200)
            ->assertHeaderEquals('Access-Control-Allow-Origin', 'https://espace.lychen.org')
            ->assertHeaderContains('Access-Control-Expose-Headers', 'ETag');
        $this->browser()
            ->get('/api/public/area_proposals', ['headers' => ['Origin' => 'https://elsewhere.example']])
            ->assertStatus(200)
            ->assertHeaderEquals('Access-Control-Allow-Origin', null);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function publishedProposalIn(string $city, string $postalCode, array $attributes = []): AreaProposal
    {
        return AreaProposalFactory::createOne([
            'title' => $city,
            'city' => $city,
            'place' => AreaProposalWorkflow::PLACE_PUBLISHED,
            'postalCode' => $postalCode,
            'latitude' => StubGeocoder::KNOWN[$postalCode][0],
            'longitude' => StubGeocoder::KNOWN[$postalCode][1],
            ...$attributes,
        ]);
    }
}
