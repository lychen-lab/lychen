<?php

namespace App\Tests\Functional;

use App\Entity\Enum\AreaType;
use App\Factory\AreaProposalFactory;
use App\Factory\AreaRequestFactory;
use App\Factory\PersonFactory;
use App\Tests\Utils\StubGeocoder;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Lychen\Test\AbstractApiTestCase;
use PHPUnit\Framework\Attributes\TestWith;

/**
 * What a listing says beyond its title (kind of space, what it offers, rules, availability), where
 * it lies (postal code, geocoded coordinates) and the filters on them.
 */
class AreaListingDetailsTest extends AbstractApiTestCase
{
    private const array PROPOSAL = [
        'title' => 'Jardin partagé',
        'description' => 'Un grand jardin ensoleillé',
        'surfaceTotal' => 200,
        'surfaceToShare' => 50,
        'city' => 'Lyon',
        'altitude' => 170,
    ];

    public function testPostSavesTheDetailsAndGeocodesTheProposal(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_proposals', ['json' => [
                ...self::PROPOSAL,
                'postalCode' => '69001',
                'areaType' => 'garden',
                'waterAccess' => true,
                'toolsAvailable' => false,
                'storageAvailable' => true,
                'accessibleForReducedMobility' => true,
                'sunExposure' => 'partial_shade',
                'soilType' => 'loamy',
                'rules' => ['Prévenir avant de venir.', 'Pas de feu.'],
                'compensation' => 'harvest_sharing',
                'availableFrom' => '2027-03-01',
                'availableUntil' => '2027-10-31',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('areaType', 'garden')
            ->assertJsonMatches('waterAccess', true)
            ->assertJsonMatches('toolsAvailable', false)
            ->assertJsonMatches('storageAvailable', true)
            ->assertJsonMatches('accessibleForReducedMobility', true)
            ->assertJsonMatches('sunExposure', 'partial_shade')
            ->assertJsonMatches('soilType', 'loamy')
            ->assertJsonMatches('rules', ['Prévenir avant de venir.', 'Pas de feu.'])
            ->assertJsonMatches('compensation', 'harvest_sharing')
            ->assertJsonMatches('availableFrom', '2027-03-01')
            ->assertJsonMatches('availableUntil', '2027-10-31')
            ->assertJsonMatches('postalCode', '69001')
            // The town hall of 69001, to about a kilometre.
            ->assertJsonMatches('latitude', 45.77)
            ->assertJsonMatches('longitude', 4.83)
            ->assertJsonMatches('distance', null);

        // Kept precise, for what the API computes.
        $proposal = AreaProposalFactory::first();
        self::assertSame(StubGeocoder::KNOWN['69001'], [$proposal->getLatitude(), $proposal->getLongitude()]);
    }

    public function testAProposalLeftWithoutDetailsHasNone(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_proposals', ['json' => self::PROPOSAL])
            ->assertStatus(201)
            ->assertJsonMatches('postalCode', null)
            ->assertJsonMatches('latitude', null)
            ->assertJsonMatches('areaType', null)
            ->assertJsonMatches('waterAccess', null)
            ->assertJsonMatches('rules', []);
    }

    public function testAPostalCodeTheGeocoderDoesNotKnowLeavesNoCoordinates(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_proposals', ['json' => [...self::PROPOSAL, 'postalCode' => '99999']])
            ->assertStatus(201)
            ->assertJsonMatches('postalCode', '99999')
            ->assertJsonMatches('latitude', null)
            ->assertJsonMatches('longitude', null);
    }

    public function testPatchGeocodesTheNewPostalCodeAndKeepsTheRest(): void
    {
        $proposer = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne([
            'proposer' => $proposer,
            'postalCode' => '69001',
            'latitude' => StubGeocoder::KNOWN['69001'][0],
            'longitude' => StubGeocoder::KNOWN['69001'][1],
            'rules' => ['Pas de feu.'],
        ]);
        $uri = '/api/area_proposals/'.$proposal->getUuid();

        $this->browser()
            ->actingAs($proposer)
            ->patch($uri, ['json' => ['postalCode' => '69100', 'city' => 'Villeurbanne']])
            ->assertStatus(200)
            ->assertJsonMatches('latitude', 45.77)
            ->assertJsonMatches('longitude', 4.88)
            ->assertJsonMatches('rules', ['Pas de feu.']);

        $this->browser()
            ->actingAs($proposer)
            ->patch($uri, ['json' => ['areaType' => 'orchard', 'rules' => []]])
            ->assertStatus(200)
            ->assertJsonMatches('areaType', 'orchard')
            ->assertJsonMatches('rules', [])
            ->assertJsonMatches('longitude', 4.88);

        // A null clears what is optional, the location included.
        $this->browser()
            ->actingAs($proposer)
            ->patch($uri, ['json' => ['areaType' => null, 'postalCode' => null]])
            ->assertStatus(200)
            ->assertJsonMatches('areaType', null)
            ->assertJsonMatches('latitude', null);
    }

    /**
     * The other day may only be on the entity: a merge patch sends what changes.
     *
     * @param array<string, string> $patch
     */
    #[TestWith([['availableUntil' => '2027-02-28']])]
    #[TestWith([['availableFrom' => '2027-11-01']])]
    #[TestWith([['availableFrom' => '2028-03-01', 'availableUntil' => '2028-02-01']])]
    public function testPatchRejectsAnAvailabilityThatEndsBeforeItStarts(array $patch): void
    {
        $owner = PersonFactory::createOne();
        $availability = ['availableFrom' => new \DateTimeImmutable('2027-03-01'), 'availableUntil' => new \DateTimeImmutable('2027-10-31')];
        $uris = [
            '/api/area_proposals/'.AreaProposalFactory::createOne(['proposer' => $owner, ...$availability])->getUuid(),
            '/api/area_requests/'.AreaRequestFactory::createOne(['requester' => $owner, ...$availability])->getUuid(),
        ];

        foreach ($uris as $uri) {
            $this->browser()
                ->actingAs($owner)
                ->patch($uri, ['json' => $patch])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='availableUntil'])", 1);

            $this->browser()
                ->actingAs($owner)
                ->get($uri)
                ->assertStatus(200)
                ->assertJsonMatches('availableFrom', '2027-03-01')
                ->assertJsonMatches('availableUntil', '2027-10-31');
        }
    }

    public function testSubmittingGeocodesAListingLeftWithoutCoordinates(): void
    {
        $owner = PersonFactory::createOne();
        // As the geocoder's failure at their creation leaves them.
        $location = ['postalCode' => '69001', 'latitude' => null, 'longitude' => null];
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner, 'place' => AreaProposalWorkflow::PLACE_DRAFT, ...$location]);
        $request = AreaRequestFactory::createOne(['requester' => $owner, 'place' => AreaRequestWorkflow::PLACE_DRAFT, ...$location]);

        $places = [
            '/api/area_proposals/'.$proposal->getUuid() => AreaProposalWorkflow::PLACE_VERIFICATION,
            '/api/area_requests/'.$request->getUuid() => AreaRequestWorkflow::PLACE_PENDING_VALIDATION,
        ];
        foreach ($places as $uri => $place) {
            $this->browser()
                ->actingAs($owner)
                ->patch($uri.'/submit')
                ->assertStatus(200)
                ->assertJsonMatches('place', $place)
                ->assertJsonMatches('latitude', 45.77)
                ->assertJsonMatches('longitude', 4.83);
        }
    }

    public function testAListingTheGeocoderDoesNotFindIsSubmittedAllTheSame(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['proposer' => $owner, 'postalCode' => '99999', 'latitude' => null, 'longitude' => null]);

        $this->browser()
            ->actingAs($owner)
            ->patch('/api/area_proposals/'.$proposal->getUuid().'/submit')
            ->assertStatus(200)
            ->assertJsonMatches('latitude', null);
    }

    public function testPostRejectsInvalidDetails(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_proposals', ['json' => [
                ...self::PROPOSAL,
                'postalCode' => '6900',
                'rules' => [''],
                'availableFrom' => '2027-10-31',
                'availableUntil' => '2027-03-01',
            ]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='postalCode'])", 1)
            ->assertJsonMatches("length(violations[?propertyPath=='rules[0]'])", 1)
            ->assertJsonMatches("length(violations[?propertyPath=='availableUntil'])", 1);

        // A value of no kind is refused before the rules are checked.
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_proposals', ['json' => [...self::PROPOSAL, 'areaType' => 'castle', 'sunExposure' => 'moon']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='areaType'])", 1)
            ->assertJsonMatches("length(violations[?propertyPath=='sunExposure'])", 1);

        AreaProposalFactory::assert()->empty();
    }

    public function testFilterByAreaTypeAndSurfaceToShare(): void
    {
        $published = ['place' => AreaProposalWorkflow::PLACE_PUBLISHED, 'surfaceTotal' => 1000];
        AreaProposalFactory::createOne([...$published, 'title' => 'Petit jardin', 'areaType' => AreaType::Garden, 'surfaceToShare' => 50]);
        AreaProposalFactory::createOne([...$published, 'title' => 'Cave', 'areaType' => AreaType::Cellar, 'surfaceToShare' => 150]);
        AreaProposalFactory::createOne([...$published, 'title' => 'Grand jardin', 'areaType' => AreaType::Garden, 'surfaceToShare' => 300]);

        $expectations = [
            'areaType=garden' => ['Grand jardin', 'Petit jardin'],
            'surfaceToShare[gte]=150' => ['Cave', 'Grand jardin'],
            'surfaceToShare[lt]=150' => ['Petit jardin'],
            'surfaceToShare[between]=100..200' => ['Cave'],
            'surfaceToShare[gte]=' => ['Cave', 'Grand jardin', 'Petit jardin'],
            'areaType=garden&surfaceToShare[gte]=100' => ['Grand jardin'],
        ];
        foreach ($expectations as $query => $titles) {
            self::assertSame($titles, $this->titles('/api/area_proposals?'.$query), $query);
        }

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/area_proposals?areaType=castle')
            ->assertStatus(422);
    }

    #[TestWith(['gte', '12.5'])]
    #[TestWith(['gte', 'abc'])]
    #[TestWith(['lte', '99999999999'])]
    #[TestWith(['gt', '-1'])]
    #[TestWith(['ne', '1e3'])]
    #[TestWith(['between', '10..12.5'])]
    #[TestWith(['between', '10'])]
    public function testASurfaceThatIsNotAWholeNumberIsRefused(string $operator, string $value): void
    {
        foreach (['', '/place_counts'] as $path) {
            $this->browser()
                ->actingAs(PersonFactory::createOne())
                ->get(\sprintf('/api/area_proposals%s?surfaceToShare[%s]=%s', $path, $operator, $value))
                ->assertStatus(422);
        }
    }

    public function testNearFindsTheProposalsWithinTheRadiusWithTheirDistance(): void
    {
        $this->publishedProposalIn('Lyon', '69001');
        $this->publishedProposalIn('Villeurbanne', '69100');
        $this->publishedProposalIn('Lille', '59000');
        AreaProposalFactory::createOne(['title' => 'Nulle part', 'place' => AreaProposalWorkflow::PLACE_PUBLISHED, 'latitude' => null, 'longitude' => null]);

        self::assertSame(['Lyon', 'Villeurbanne'], $this->titles('/api/area_proposals?near=45.7676,4.8343&radius=5'));
        self::assertSame(['Lyon'], $this->titles('/api/area_proposals?near=45.7676,4.8343&radius=1'));
        // 10 km without a radius.
        self::assertSame(['Lyon', 'Villeurbanne'], $this->titles('/api/area_proposals?near=45.7676,4.8343'));

        $members = $this->members('/api/area_proposals?near=45.7676,4.8343&radius=5');
        self::assertSame(['Lyon' => 0.4, 'Villeurbanne' => 3.6], array_column($members, 'distance', 'title'));

        // Without a point, no distance (the API leaves out what is null).
        foreach ($this->members('/api/area_proposals') as $member) {
            self::assertArrayNotHasKey('distance', $member);
        }
    }

    public function testPlaceCountsFollowTheNewFilters(): void
    {
        $user = PersonFactory::createOne();
        $this->publishedProposalIn('Lyon', '69001', ['areaType' => AreaType::Garden, 'surfaceToShare' => 300, 'surfaceTotal' => 400]);
        $this->publishedProposalIn('Lille', '59000', ['areaType' => AreaType::Garden, 'surfaceToShare' => 30, 'surfaceTotal' => 400]);
        AreaProposalFactory::createOne([
            'proposer' => $user,
            'place' => AreaProposalWorkflow::PLACE_DRAFT,
            'areaType' => AreaType::Garden,
            'surfaceToShare' => 300,
            'surfaceTotal' => 400,
            'latitude' => StubGeocoder::KNOWN['69100'][0],
            'longitude' => StubGeocoder::KNOWN['69100'][1],
        ]);

        $expectations = [
            'areaType=garden' => ['draft' => 1, 'published' => 2],
            'surfaceToShare[gte]=100' => ['draft' => 1, 'published' => 1],
            'near=45.7676,4.8343&radius=5' => ['draft' => 1, 'published' => 1],
            'near=45.7676,4.8343&radius=1' => ['published' => 1],
        ];
        foreach ($expectations as $query => $counts) {
            $total = $this->browser()
                ->actingAs($user)
                ->get('/api/area_proposals?'.$query)
                ->assertStatus(200)
                ->json()->decoded()['totalItems'];

            $this->browser()
                ->actingAs($user)
                ->get('/api/area_proposals/place_counts?'.$query)
                ->assertStatus(200)
                ->assertJsonMatches('counts', $counts)
                ->assertJsonMatches('total', $total);
        }
    }

    public function testARequestSaysWhatItLooksForAndWhere(): void
    {
        $requester = PersonFactory::createOne();

        $uuid = $this->browser()
            ->actingAs($requester)
            ->post('/api/area_requests', ['json' => [
                'title' => 'Un coin de potager',
                'description' => 'Pour des tomates.',
                'minimalSurfaceRequested' => 20,
                'city' => 'Lille',
                'postalCode' => '59000',
                'areaTypes' => ['garden', 'orchard', 'garden'],
                'searchRadius' => 15,
                'availableFrom' => '2027-04-01',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('areaTypes', ['garden', 'orchard'])
            ->assertJsonMatches('searchRadius', 15)
            ->assertJsonMatches('latitude', 50.64)
            ->assertJsonMatches('longitude', 3.06)
            ->assertJsonMatches('availableFrom', '2027-04-01')
            ->assertJsonMatches('availableUntil', null)
            ->json()->decoded()['uuid'];

        $this->browser()
            ->actingAs($requester)
            ->patch('/api/area_requests/'.$uuid, ['json' => ['areaTypes' => [], 'searchRadius' => null]])
            ->assertStatus(200)
            ->assertJsonMatches('areaTypes', [])
            ->assertJsonMatches('searchRadius', null)
            ->assertJsonMatches('latitude', 50.64);
    }

    public function testARequestRejectsUnknownKindsAndRadii(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_requests', ['json' => [
                'title' => 'Un coin de potager',
                'description' => 'Pour des tomates.',
                'minimalSurfaceRequested' => 20,
                'city' => 'Lille',
                'areaTypes' => ['castle'],
                'searchRadius' => 500,
            ]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='areaTypes[0]'])", 1)
            ->assertJsonMatches("length(violations[?propertyPath=='searchRadius'])", 1);

        AreaRequestFactory::assert()->empty();
    }

    public function testNearFindsTheRequestsWithinTheRadius(): void
    {
        foreach (['Lyon' => '69001', 'Lille' => '59000'] as $city => $postalCode) {
            AreaRequestFactory::createOne([
                'title' => $city,
                'place' => AreaRequestWorkflow::PLACE_ACTIVE,
                'latitude' => StubGeocoder::KNOWN[$postalCode][0],
                'longitude' => StubGeocoder::KNOWN[$postalCode][1],
            ]);
        }

        $members = $this->members('/api/area_requests?near=50.63,3.06&radius=10');
        self::assertSame(['Lille'], array_column($members, 'title'));
        self::assertIsFloat($members[0]['distance']);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function publishedProposalIn(string $title, string $postalCode, array $attributes = []): void
    {
        AreaProposalFactory::createOne([
            'title' => $title,
            'place' => AreaProposalWorkflow::PLACE_PUBLISHED,
            'postalCode' => $postalCode,
            'latitude' => StubGeocoder::KNOWN[$postalCode][0],
            'longitude' => StubGeocoder::KNOWN[$postalCode][1],
            ...$attributes,
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function members(string $uri): array
    {
        $members = $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get($uri)
            ->assertStatus(200)
            ->json()->decoded()['member'];
        usort($members, static fn (array $a, array $b): int => $a['title'] <=> $b['title']);

        return $members;
    }

    /**
     * @return list<string>
     */
    private function titles(string $uri): array
    {
        return array_column($this->members($uri), 'title');
    }
}
