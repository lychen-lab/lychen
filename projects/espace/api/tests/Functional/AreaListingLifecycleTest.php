<?php

namespace App\Tests\Functional;

use App\Entity\Person;
use App\Factory\PersonFactory;
use App\Security\Role;
use App\Tests\AreaListingCase;
use Lychen\Test\AbstractApiTestCase;
use PHPUnit\Framework\Attributes\DataProviderExternal;

/**
 * The lifecycle area proposals and area requests share: the owner submits a draft,
 * moderation accepts it or sends it back with a reason, the owner archives it. Who may
 * do what is covered by AreaListingModerationSecurityTest.
 */
class AreaListingLifecycleTest extends AbstractApiTestCase
{
    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testOwnerSubmitsThenModerationAccepts(AreaListingCase $case): void
    {
        $owner = PersonFactory::createOne();
        $uri = $case->uri($owner, 'draft');

        $this->browser()
            ->actingAs($owner)
            ->patch($uri.'/submit')
            ->assertStatus(200)
            // The listing itself, under its own IRI, not the transition's.
            ->assertJsonMatches('"@id"', $uri)
            ->assertJsonMatches('place', $case->pending);

        $this->browser()
            ->actingAs(self::moderator())
            ->patch($uri.'/'.$case->accept)
            ->assertStatus(200)
            ->assertJsonMatches('"@id"', $uri)
            ->assertJsonMatches('place', $case->public);

        // Which is what makes it visible to everyone.
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('place', $case->public);
    }

    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testRejectedListingIsFixedThenSubmittedAgain(AreaListingCase $case): void
    {
        $owner = PersonFactory::createOne();
        $uri = $case->uri($owner, $case->pending, ['title' => 'Avant']);

        $this->browser()
            ->actingAs(self::moderator())
            ->patch($uri.'/reject', ['json' => ['rejectionReason' => 'Précisez la surface.']])
            ->assertStatus(200)
            ->assertJsonMatches('place', 'draft')
            ->assertJsonMatches('rejectionReason', 'Précisez la surface.');

        // The owner reads why, and it is a draft again: editable.
        $this->browser()
            ->actingAs($owner)
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('rejectionReason', 'Précisez la surface.');

        $this->browser()
            ->actingAs($owner)
            ->patch($uri, ['json' => ['title' => 'Après']])
            ->assertStatus(200)
            ->assertJsonMatches('title', 'Après')
            ->assertJsonMatches('rejectionReason', 'Précisez la surface.');

        // Submitting again clears the reason.
        $submitted = $this->browser()
            ->actingAs($owner)
            ->patch($uri.'/submit')
            ->assertStatus(200)
            ->assertJsonMatches('place', $case->pending)
            ->json()->decoded();

        self::assertArrayNotHasKey('rejectionReason', $submitted);
    }

    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testRejectionNeedsAReason(AreaListingCase $case): void
    {
        $owner = PersonFactory::createOne();
        $uri = $case->uri($owner, $case->pending);

        foreach ([[], ['rejectionReason' => ''], ['rejectionReason' => '   '], ['rejectionReason' => str_repeat('a', 2001)]] as $payload) {
            $this->browser()
                ->actingAs(self::moderator())
                ->patch($uri.'/reject', ['json' => $payload])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='rejectionReason'])", 1);
        }

        $this->browser()
            ->actingAs($owner)
            ->get($uri)
            ->assertJsonMatches('place', $case->pending);
    }

    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testArchivingDatesTheListing(AreaListingCase $case): void
    {
        $owner = PersonFactory::createOne();

        foreach ([$case->pending, $case->public] as $place) {
            $before = new \DateTimeImmutable('-1 minute');

            $archived = $this->browser()
                ->actingAs($owner)
                ->patch($case->uri($owner, $place).'/archive')
                ->assertStatus(200)
                ->assertJsonMatches('place', 'archived')
                ->json()->decoded();

            self::assertGreaterThan($before, new \DateTimeImmutable($archived['archivedAt']));
        }
    }

    /**
     * Every transition from every place, each by whom it is for: the owner's (submit,
     * archive) by the owner, moderation's (accept, reject) by a moderator on someone
     * else's listing, nobody deciding on their own. 200 where the workflow allows it, 409
     * elsewhere; a moderator cannot read a draft or an archived listing, so moderation
     * gets a 404 there (AreaListingModerationSecurityTest).
     */
    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testTransitionThePlaceDoesNotAllowIsAConflict(AreaListingCase $case): void
    {
        $owner = PersonFactory::createOne();
        $moderator = self::moderator();

        foreach ($case->places as $place) {
            foreach ($case->transitions as $transition => ['from' => $from, 'to' => $to]) {
                $uri = $case->uri($owner, $place);
                $allowed = \in_array($place, $from, true);
                $isModeration = \in_array($transition, [$case->accept, AreaListingCase::REJECT], true);
                $readable = !$isModeration || \in_array($place, [$case->pending, $case->public], true);

                $this->browser()
                    ->actingAs($isModeration ? $moderator : $owner)
                    ->patch($uri.'/'.$transition, AreaListingCase::body($transition))
                    ->assertStatus(match (true) {
                        !$readable => 404,
                        $allowed => 200,
                        default => 409,
                    });

                $listing = $this->browser()
                    ->actingAs($owner)
                    ->get($uri)
                    ->assertStatus(200)
                    ->assertJsonMatches('place', $allowed ? $to : $place)
                    ->json()->decoded();

                if (!$allowed) {
                    // Nothing of a refused transition is kept, its reason included.
                    self::assertArrayNotHasKey('rejectionReason', $listing, \sprintf('%s from %s', $transition, $place));
                    self::assertArrayNotHasKey('archivedAt', $listing, \sprintf('%s from %s', $transition, $place));
                }
            }
        }
    }

    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testContentCanOnlyBeEditedAsADraft(AreaListingCase $case): void
    {
        $owner = PersonFactory::createOne();

        foreach ($case->places as $place) {
            $uri = $case->uri($owner, $place, ['title' => 'Avant']);
            $editable = 'draft' === $place;

            $this->browser()
                ->actingAs($owner)
                ->patch($uri, ['json' => ['title' => 'Après']])
                ->assertStatus($editable ? 200 : 409);

            $this->browser()
                ->actingAs($owner)
                ->get($uri)
                ->assertJsonMatches('title', $editable ? 'Après' : 'Avant');
        }
    }

    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testMineKeepsTheUsersOwnListings(AreaListingCase $case): void
    {
        $user = PersonFactory::createOne();
        $other = PersonFactory::createOne();
        $case->create($user, 'draft');
        $case->create($user, $case->public);
        $case->create($other, $case->public);
        $case->create($other, 'draft');

        $total = fn (string $query): int => $this->browser()
            ->actingAs($user)
            ->get($case->collection.$query)
            ->assertStatus(200)
            ->json()->decoded()['totalItems'];

        self::assertSame(3, $total(''));
        self::assertSame(2, $total('?mine=true'));
        self::assertSame(1, $total('?mine=true&place=draft'));
        // false leaves the user's own out: what remains is what they read of others'.
        self::assertSame(1, $total('?mine=false'));
        // An empty value filters nothing.
        self::assertSame(3, $total('?mine='));
    }

    #[DataProviderExternal(AreaListingCase::class, 'all')]
    public function testPlaceFilterGivesModeratorsTheirQueue(AreaListingCase $case): void
    {
        $moderator = self::moderator();
        $case->create(PersonFactory::createOne(), $case->pending);
        $case->create(PersonFactory::createOne(), $case->pending);
        $case->create($moderator, $case->pending);
        $case->create(PersonFactory::createOne(), $case->public);
        $case->create(PersonFactory::createOne(), 'draft');

        $this->browser()
            ->actingAs($moderator)
            ->get($case->collection.'?place='.$case->pending)
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 3);
    }

    private static function moderator(): Person
    {
        return PersonFactory::createOne(['roles' => [Role::MODERATOR]]);
    }
}
