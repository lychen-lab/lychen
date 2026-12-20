<?php

namespace App\Tests\Functional;

use App\Factory\AreaActivityFactory;
use App\Factory\AreaRequestFactory;
use App\Factory\PersonFactory;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Lychen\Test\AbstractApiTestCase;

class AreaRequestTest extends AbstractApiTestCase
{
    public function testGetExposesRequesterNameAndActivityCodes(): void
    {
        $requester = PersonFactory::createOne(['givenName' => 'Grace', 'familyName' => 'Hopper']);
        $areaRequest = AreaRequestFactory::createOne([
            'requester' => $requester,
            'place' => AreaRequestWorkflow::PLACE_ACTIVE,
            'activities' => [AreaActivityFactory::createOne(['code' => 'gardening'])],
        ]);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/area_requests/'.$areaRequest->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('requesterFirstName', 'Grace')
            ->assertJsonMatches('requesterLastName', 'Hopper')
            ->assertJsonMatches('activities', ['gardening'])
            ->assertJsonMatches('place', AreaRequestWorkflow::PLACE_ACTIVE);
    }

    public function testGetArchivedRequestExposesArchivedAt(): void
    {
        $requester = PersonFactory::createOne();
        $areaRequest = AreaRequestFactory::createOne([
            'requester' => $requester,
            'place' => AreaRequestWorkflow::PLACE_ARCHIVED,
            'archivedAt' => new \DateTimeImmutable('2026-09-01 10:00:00'),
        ]);

        $this->browser()
            ->actingAs($requester)
            ->get('/api/area_requests/'.$areaRequest->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches("starts_with(archivedAt, '2026-09-01T10:00:00')", true);
    }

    public function testWorkflowIsAMermaidDiagramOutliningTheCurrentPlace(): void
    {
        $requester = PersonFactory::createOne();
        $areaRequest = AreaRequestFactory::createOne([
            'requester' => $requester,
            'place' => AreaRequestWorkflow::PLACE_PENDING_VALIDATION,
        ]);

        $diagram = $this->browser()
            ->actingAs($requester)
            ->get('/api/area_requests/'.$areaRequest->getUuid().'/workflow_mermaid')
            ->assertStatus(200)
            ->json()->decoded();

        self::assertSame(AreaRequestWorkflow::NAME, $diagram['name']);
        self::assertSame(<<<'MERMAID'
            graph LR
            place0(["draft"])
            place1(("pending_validation"))
            style place1 stroke-width:4px
            place2(("active"))
            place3(("archived"))
            place1-->|"archive"|place3
            place2-->|"archive"|place3
            place1-->|"approve"|place2
            place1-->|"reject"|place0
            place0-->|"submit"|place1
            MERMAID, $diagram['mermaid']);
    }

    public function testFilterByPlaceAndActivityCode(): void
    {
        $requester = PersonFactory::createOne();
        AreaRequestFactory::createOne([
            'requester' => $requester,
            'place' => AreaRequestWorkflow::PLACE_ACTIVE,
            'title' => 'Ruches',
            'activities' => [AreaActivityFactory::createOne(['code' => 'beehives'])],
        ]);
        AreaRequestFactory::createOne([
            'requester' => $requester,
            'place' => AreaRequestWorkflow::PLACE_DRAFT,
            'activities' => [AreaActivityFactory::createOne(['code' => 'gardening'])],
        ]);

        $this->browser()
            ->actingAs($requester)
            ->get('/api/area_requests?place=active')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1);

        $this->browser()
            ->actingAs($requester)
            ->get('/api/area_requests?activity=beehives')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1)
            ->assertJsonMatches('member[0].title', 'Ruches');
    }

    public function testPostCreatesDraftForCurrentUser(): void
    {
        $user = PersonFactory::createOne(['givenName' => 'Grace', 'familyName' => 'Hopper']);
        AreaActivityFactory::createOne(['code' => 'gardening']);

        $this->browser()
            ->actingAs($user)
            ->post('/api/area_requests', ['json' => [
                'title' => 'Je cherche un jardin',
                'description' => 'Pour cultiver des légumes',
                'minimalSurfaceRequested' => 20,
                'city' => 'Lyon',
                'activities' => ['gardening'],
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('place', AreaRequestWorkflow::PLACE_DRAFT)
            ->assertJsonMatches('requesterFirstName', 'Grace')
            ->assertJsonMatches('activities', ['gardening']);

        AreaRequestFactory::assert()->count(1, ['requester' => $user]);
    }

    public function testPostRejectsInvalidPayload(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_requests', ['json' => [
                'title' => 'Je cherche un jardin',
                'description' => '',
                'minimalSurfaceRequested' => -1,
                'city' => 'Lyon',
            ]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='description'])", 1)
            ->assertJsonMatches("length(violations[?propertyPath=='minimalSurfaceRequested'])", 1);

        AreaRequestFactory::assert()->empty();
    }

    public function testPatchOnlyUpdatesSentFieldsAndRejectsNull(): void
    {
        $requester = PersonFactory::createOne();
        $areaRequest = AreaRequestFactory::createOne([
            'requester' => $requester,
            'title' => 'Avant',
            'description' => 'Inchangée',
        ]);
        $uri = '/api/area_requests/'.$areaRequest->getUuid();

        $this->browser()
            ->actingAs($requester)
            ->patch($uri, ['json' => ['title' => 'Après']])
            ->assertStatus(200)
            ->assertJsonMatches('title', 'Après')
            ->assertJsonMatches('description', 'Inchangée');

        $this->browser()
            ->actingAs($requester)
            ->patch($uri, ['json' => ['description' => null]])
            ->assertStatus(422);
    }

    public function testDeleteOwnRequest(): void
    {
        $requester = PersonFactory::createOne();
        $areaRequest = AreaRequestFactory::createOne(['requester' => $requester]);

        $this->browser()
            ->actingAs($requester)
            ->delete('/api/area_requests/'.$areaRequest->getUuid())
            ->assertStatus(204);

        AreaRequestFactory::assert()->empty();
    }

    public function testPlaceCountsGroupTheCollectionByPlace(): void
    {
        $user = PersonFactory::createOne();
        AreaRequestFactory::createMany(2, ['requester' => $user, 'place' => AreaRequestWorkflow::PLACE_DRAFT]);
        AreaRequestFactory::createOne(['requester' => $user, 'place' => AreaRequestWorkflow::PLACE_PENDING_VALIDATION]);
        AreaRequestFactory::createMany(3, ['requester' => PersonFactory::createOne(), 'place' => AreaRequestWorkflow::PLACE_ACTIVE]);

        $this->browser()
            ->actingAs($user)
            ->get('/api/area_requests/place_counts')
            ->assertStatus(200)
            ->assertJsonMatches('counts', ['draft' => 2, 'pending_validation' => 1, 'active' => 3])
            ->assertJsonMatches('total', 6);
    }

    public function testPlaceCountsApplyTheCollectionFilters(): void
    {
        $user = PersonFactory::createOne();
        $beehives = AreaActivityFactory::createOne(['code' => 'beehives']);
        $gardening = AreaActivityFactory::createOne(['code' => 'gardening']);
        AreaRequestFactory::createOne(['requester' => $user, 'place' => AreaRequestWorkflow::PLACE_DRAFT, 'city' => 'Grenoble', 'activities' => [$beehives, $gardening]]);
        AreaRequestFactory::createOne(['requester' => $user, 'place' => AreaRequestWorkflow::PLACE_ACTIVE, 'city' => 'Lyon', 'activities' => [$gardening]]);
        AreaRequestFactory::createOne(['requester' => PersonFactory::createOne(), 'place' => AreaRequestWorkflow::PLACE_ACTIVE, 'city' => 'Grenoble', 'activities' => [$beehives]]);
        // Matches no filter: it is counted only when none applies.
        AreaRequestFactory::createOne(['requester' => PersonFactory::createOne(), 'place' => AreaRequestWorkflow::PLACE_ACTIVE, 'city' => 'Annecy', 'activities' => [AreaActivityFactory::createOne(['code' => 'compost'])]]);

        $expectations = [
            '' => ['draft' => 1, 'active' => 3],
            'city=GRENO' => ['draft' => 1, 'active' => 1],
            'mine=true' => ['draft' => 1, 'active' => 1],
            'activity=gardening' => ['draft' => 1, 'active' => 1],
            // Two matching activities join the first request twice: it is still counted once.
            'activity[]=beehives&activity[]=gardening' => ['draft' => 1, 'active' => 2],
            'mine=true&city=lyon' => ['active' => 1],
            // All but the user's own; an empty value filters nothing.
            'mine=false' => ['active' => 2],
            'mine=' => ['draft' => 1, 'active' => 3],
        ];

        foreach ($expectations as $query => $counts) {
            $total = $this->browser()
                ->actingAs($user)
                ->get('/api/area_requests?'.$query)
                ->assertStatus(200)
                ->json()->decoded()['totalItems'];

            $this->browser()
                ->actingAs($user)
                ->get('/api/area_requests/place_counts?'.$query)
                ->assertStatus(200)
                ->assertJsonMatches('counts', $counts)
                // The subtotals add up to what the collection lists with the same filters.
                ->assertJsonMatches('total', $total);
        }
    }

    public function testPlaceCountsCountEveryPlaceWhateverThePlaceFilter(): void
    {
        $user = PersonFactory::createOne();
        AreaRequestFactory::createOne(['requester' => $user, 'place' => AreaRequestWorkflow::PLACE_DRAFT]);
        AreaRequestFactory::createOne(['requester' => $user, 'place' => AreaRequestWorkflow::PLACE_ACTIVE]);

        $this->browser()
            ->actingAs($user)
            ->get('/api/area_requests/place_counts?place=draft&order[createdAt]=desc')
            ->assertStatus(200)
            ->assertJsonMatches('counts', ['draft' => 1, 'active' => 1])
            ->assertJsonMatches('total', 2);
    }
}
