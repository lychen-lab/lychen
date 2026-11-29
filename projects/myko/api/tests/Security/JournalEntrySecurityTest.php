<?php

namespace App\Tests\Security;

use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Uid\Uuid;

class JournalEntrySecurityTest extends AbstractApiTestCase
{
    public function testAnonymousUserIsDenied(): void
    {
        $uri = '/api/journal_entries/'.JournalEntryFactory::createOne()->getUuid();

        $this->browser()->get('/api/journal_entries')->assertStatus(401);
        $this->browser()->post('/api/journal_entries', ['json' => ['kind' => 'note']])->assertStatus(401);
        $this->browser()->get($uri)->assertStatus(401);
        $this->browser()->patch($uri, ['json' => ['text' => 'Anonyme']])->assertStatus(401);
        $this->browser()->delete($uri)->assertStatus(401);
    }

    public function testAPersonOnlyListsTheEntriesOfTheirOwnLogs(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        JournalEntryFactory::createMany(2, ['mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice])])]);
        $bobsEntry = JournalEntryFactory::createOne(['mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $bob])])]);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/journal_entries')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1)
            ->assertJsonMatches('member[0].uuid', (string) $bobsEntry->getUuid());
    }

    public function testTheFiltersNeverShowAnotherPersonsEntries(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesLog = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice])]);
        JournalEntryFactory::createOne(['mushroomLog' => $alicesLog, 'kind' => 'watering']);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/journal_entries?mushroomLog='.$alicesLog->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 0);

        $this->browser()
            ->actingAs($bob)
            ->get('/api/journal_entries?kind=watering')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 0);
    }

    public function testAnotherPersonsEntryIsNotFound(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $entry = JournalEntryFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice])]),
            'text' => 'Privé',
        ]);
        $uri = '/api/journal_entries/'.$entry->getUuid();

        $this->browser()->actingAs($bob)->get($uri)->assertStatus(404);
        $this->browser()->actingAs($bob)->patch($uri, ['json' => ['text' => 'Piraté']])->assertStatus(404);
        $this->browser()->actingAs($bob)->delete($uri)->assertStatus(404);

        JournalEntryFactory::assert()->count(1, ['text' => 'Privé']);
    }

    public function testAnEntryCannotBeCreatedInAnotherPersonsLogOrAnUnknownOne(): void
    {
        $alice = PersonFactory::createOne();
        $bob = PersonFactory::createOne();
        $alicesLog = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $alice])]);

        // The same answer for both: the existence of Alice's log does not leak.
        foreach ([(string) $alicesLog->getUuid(), (string) Uuid::v7()] as $log) {
            $this->browser()
                ->actingAs($bob)
                ->post('/api/journal_entries', ['json' => ['mushroomLog' => $log, 'kind' => 'note', 'text' => 'Intrus']])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='mushroomLog'])", 1);
        }

        JournalEntryFactory::assert()->empty();
    }
}
