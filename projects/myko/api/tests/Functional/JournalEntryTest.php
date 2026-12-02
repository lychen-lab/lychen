<?php

namespace App\Tests\Functional;

use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\ZoneFactory;
use Doctrine\ORM\EntityManagerInterface;
use Lychen\Test\AbstractApiTestCase;

class JournalEntryTest extends AbstractApiTestCase
{
    public function testGetExposesTheEntryWithItsLogByUuid(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        $entry = JournalEntryFactory::createOne([
            'mushroomLog' => $log,
            'occurredAt' => new \DateTimeImmutable('2026-03-12T10:00:00+00:00'),
            'kind' => 'observation',
            'text' => 'Mycélium blanc aux deux bouts',
        ]);

        $this->browser()
            ->actingAs($person)
            ->get('/api/journal_entries/'.$entry->getUuid())
            ->assertStatus(200)
            ->assertJsonMatches('"@id"', '/api/journal_entries/'.$entry->getUuid())
            ->assertJsonMatches('uuid', (string) $entry->getUuid())
            ->assertJsonMatches('id', null)
            ->assertJsonMatches('owner', null)
            ->assertJsonMatches('mushroomLog', (string) $log->getUuid())
            ->assertJsonMatches('occurredAt', '2026-03-12T10:00:00+00:00')
            ->assertJsonMatches('kind', 'observation')
            ->assertJsonMatches('text', 'Mycélium blanc aux deux bouts');
    }

    public function testGetCollectionIsOrderedByMostRecentFirst(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        JournalEntryFactory::createOne(['mushroomLog' => $log, 'text' => 'B', 'occurredAt' => new \DateTimeImmutable('2026-03-02T08:00:00+00:00')]);
        JournalEntryFactory::createOne(['mushroomLog' => $log, 'text' => 'C', 'occurredAt' => new \DateTimeImmutable('2026-03-03T08:00:00+00:00')]);
        JournalEntryFactory::createOne(['mushroomLog' => $log, 'text' => 'A', 'occurredAt' => new \DateTimeImmutable('2026-03-01T08:00:00+00:00')]);
        // Two entries of the same second: the one created last comes first.
        JournalEntryFactory::createOne(['mushroomLog' => $log, 'text' => 'D1', 'occurredAt' => new \DateTimeImmutable('2026-03-04T08:00:00+00:00')]);
        JournalEntryFactory::createOne(['mushroomLog' => $log, 'text' => 'D2', 'occurredAt' => new \DateTimeImmutable('2026-03-04T08:00:00+00:00')]);

        $this->browser()
            ->actingAs($person)
            ->get('/api/journal_entries')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 5)
            ->assertJsonMatches('member[*].text', ['D2', 'D1', 'C', 'B', 'A']);
    }

    public function testGetCollectionFilters(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $first = MushroomLogFactory::createOne(['zone' => $zone]);
        $second = MushroomLogFactory::createOne(['zone' => $zone]);
        JournalEntryFactory::createOne(['mushroomLog' => $first, 'kind' => 'note', 'text' => 'one', 'occurredAt' => new \DateTimeImmutable('2026-03-03T08:00:00+00:00')]);
        JournalEntryFactory::createOne(['mushroomLog' => $first, 'kind' => 'soaking', 'text' => 'two', 'occurredAt' => new \DateTimeImmutable('2026-03-02T08:00:00+00:00')]);
        JournalEntryFactory::createOne(['mushroomLog' => $second, 'kind' => 'soaking', 'text' => 'three', 'occurredAt' => new \DateTimeImmutable('2026-03-01T08:00:00+00:00')]);
        // Written by the API on a transition: the newest, so that it would come first if it were not left out.
        JournalEntryFactory::createOne(['mushroomLog' => $second, 'kind' => 'state_change', 'text' => 'four', 'occurredAt' => new \DateTimeImmutable('2026-03-04T08:00:00+00:00')]);

        $this->assertTextsOf('/api/journal_entries?mushroomLog='.$first->getUuid(), $person, ['one', 'two']);
        $this->assertTextsOf('/api/journal_entries?kind=soaking', $person, ['two', 'three']);
        $this->assertTextsOf('/api/journal_entries?kind[]=note&kind[]=soaking', $person, ['one', 'two', 'three']);
        $this->assertTextsOf('/api/journal_entries?kind=soaking&mushroomLog='.$second->getUuid(), $person, ['three']);
    }

    public function testGetCollectionRejectsAMalformedOrEmptyLogFilter(): void
    {
        $person = PersonFactory::createOne();

        $this->browser()->actingAs($person)->get('/api/journal_entries?mushroomLog=not-a-uuid')->assertStatus(422);
        $this->browser()->actingAs($person)->get('/api/journal_entries?mushroomLog=')->assertStatus(422);
    }

    public function testPostCreatesAnEntryInTheLog(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/journal_entries', ['json' => [
                'mushroomLog' => (string) $log->getUuid(),
                'occurredAt' => '2026-03-12T10:00:00+00:00',
                'kind' => 'note',
                'text' => 'Trempée une nuit',
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('mushroomLog', (string) $log->getUuid())
            ->assertJsonMatches('occurredAt', '2026-03-12T10:00:00+00:00')
            ->assertJsonMatches('kind', 'note')
            ->assertJsonMatches('text', 'Trempée une nuit')
            ->assertJsonMatches('type(uuid)', 'string');

        JournalEntryFactory::assert()->count(1, ['mushroomLog' => $log, 'kind' => 'note', 'text' => 'Trempée une nuit']);
    }

    public function testPostKeepsTheInstantOfADateWithAnOffset(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/journal_entries', ['json' => ['mushroomLog' => (string) $log->getUuid(), 'kind' => 'watering', 'occurredAt' => '2026-03-12T10:00:00+01:00']])
            ->assertStatus(201);

        // Read again from the database, not from the entity the request left in memory.
        self::getContainer()->get(EntityManagerInterface::class)->clear();

        self::assertSame(
            (new \DateTimeImmutable('2026-03-12T09:00:00+00:00'))->getTimestamp(),
            JournalEntryFactory::find(['kind' => 'watering'])->getOccurredAt()->getTimestamp(),
        );
    }

    public function testPostWithoutADateHappensNow(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);

        $this->browser()
            ->actingAs($person)
            ->post('/api/journal_entries', ['json' => ['mushroomLog' => (string) $log->getUuid(), 'kind' => 'watering']])
            ->assertStatus(201)
            ->assertJsonMatches('type(occurredAt)', 'string')
            ->assertJsonMatches('text', null);

        self::assertEqualsWithDelta(time(), JournalEntryFactory::find(['kind' => 'watering'])->getOccurredAt()->getTimestamp(), 60);
    }

    public function testPostRequiresALogAndAKind(): void
    {
        $person = PersonFactory::createOne();
        $log = (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])])->getUuid();

        $this->browser()
            ->actingAs($person)
            ->post('/api/journal_entries', ['json' => ['kind' => 'watering']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='mushroomLog'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/journal_entries', ['json' => ['mushroomLog' => $log]])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='kind'])", 1);

        $this->browser()
            ->actingAs($person)
            ->post('/api/journal_entries', ['json' => ['mushroomLog' => $log, 'kind' => 'watering', 'occurredAt' => null]])
            ->assertStatus(422);

        $this->browser()
            ->actingAs($person)
            ->post('/api/journal_entries', ['json' => ['mushroomLog' => $log, 'kind' => 'watering', 'occurredAt' => 'not a date']])
            ->assertStatus(422);

        JournalEntryFactory::assert()->empty();
    }

    public function testPostRejectsAnUnknownKindAndAStateChange(): void
    {
        $person = PersonFactory::createOne();
        $log = (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])])->getUuid();

        foreach (['dancing', 'state_change'] as $kind) {
            $this->browser()
                ->actingAs($person)
                ->post('/api/journal_entries', ['json' => ['mushroomLog' => $log, 'kind' => $kind, 'text' => 'x']])
                ->assertStatus(422)
                ->assertJsonMatches("length(violations[?propertyPath=='kind'])", 1);
        }

        JournalEntryFactory::assert()->empty();
    }

    public function testTheTextIsRequiredForANoteAndAnObservationOnly(): void
    {
        $person = PersonFactory::createOne();
        $log = (string) MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])])->getUuid();

        foreach (['note', 'observation'] as $kind) {
            foreach ([['kind' => $kind], ['kind' => $kind, 'text' => ''], ['kind' => $kind, 'text' => '   '], ['kind' => $kind, 'text' => null]] as $body) {
                $this->browser()
                    ->actingAs($person)
                    ->post('/api/journal_entries', ['json' => ['mushroomLog' => $log] + $body])
                    ->assertStatus(422)
                    ->assertJsonMatches("length(violations[?propertyPath=='text'])", 1);
            }
        }

        foreach (['soaking', 'watering', 'moving', 'treatment', 'other'] as $kind) {
            $this->browser()
                ->actingAs($person)
                ->post('/api/journal_entries', ['json' => ['mushroomLog' => $log, 'kind' => $kind]])
                ->assertStatus(201)
                ->assertJsonMatches('text', null);
        }

        JournalEntryFactory::assert()->count(5);
    }

    public function testPatchOnlyUpdatesTheSentFields(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        $entry = JournalEntryFactory::createOne([
            'mushroomLog' => $log,
            'occurredAt' => new \DateTimeImmutable('2026-03-12T10:00:00+00:00'),
            'kind' => 'soaking',
            'text' => 'Une nuit',
        ]);
        $uri = '/api/journal_entries/'.$entry->getUuid();

        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['text' => 'Deux nuits']])
            ->assertStatus(200)
            ->assertJsonMatches('mushroomLog', (string) $log->getUuid())
            ->assertJsonMatches('occurredAt', '2026-03-12T10:00:00+00:00')
            ->assertJsonMatches('kind', 'soaking')
            ->assertJsonMatches('text', 'Deux nuits');

        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['occurredAt' => '2026-03-13T07:30:00+00:00']])
            ->assertStatus(200)
            ->assertJsonMatches('occurredAt', '2026-03-13T07:30:00+00:00')
            ->assertJsonMatches('kind', 'soaking')
            ->assertJsonMatches('text', 'Deux nuits');

        // The text of a kind that does not need one can be cleared.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['text' => null]])
            ->assertStatus(200)
            ->assertJsonMatches('text', null);

        JournalEntryFactory::assert()->count(1, ['mushroomLog' => $log, 'kind' => 'soaking', 'text' => null]);
    }

    public function testPatchRejectsABadDateABlankNoteAndAKind(): void
    {
        $person = PersonFactory::createOne();
        $entry = JournalEntryFactory::createOne([
            'mushroomLog' => MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]),
            'kind' => 'note',
            'text' => 'Une note',
        ]);
        $uri = '/api/journal_entries/'.$entry->getUuid();

        $this->browser()->actingAs($person)->patch($uri, ['json' => ['occurredAt' => null]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['occurredAt' => 'not a date']])->assertStatus(422);
        // A note keeps its text.
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['text' => null]])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['text' => '']])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['text' => '   ']])->assertStatus(422);
        // The kind is never an input of a PATCH: whatever it says, and a null is as if it was not sent.
        $this->browser()
            ->actingAs($person)
            ->patch($uri, ['json' => ['kind' => 'state_change']])
            ->assertStatus(422)
            ->assertJsonMatches("length(violations[?propertyPath=='kind'])", 1);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['kind' => 'observation']])->assertStatus(422);
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['kind' => null]])->assertStatus(200)->assertJsonMatches('kind', 'note');

        JournalEntryFactory::assert()->count(1, ['kind' => 'note', 'text' => 'Une note']);
    }

    public function testAnEntryStaysInItsLog(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $log = MushroomLogFactory::createOne(['zone' => $zone]);
        $other = MushroomLogFactory::createOne(['zone' => $zone]);
        $entry = JournalEntryFactory::createOne(['mushroomLog' => $log]);

        $this->browser()
            ->actingAs($person)
            ->patch('/api/journal_entries/'.$entry->getUuid(), ['json' => ['mushroomLog' => (string) $other->getUuid(), 'text' => 'Autre']])
            ->assertStatus(200)
            ->assertJsonMatches('mushroomLog', (string) $log->getUuid());

        JournalEntryFactory::assert()->count(1, ['mushroomLog' => $log, 'text' => 'Autre']);
    }

    public function testAStateChangeEntryIsReadOnly(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        $entry = JournalEntryFactory::createOne(['mushroomLog' => $log, 'kind' => 'state_change', 'text' => 'prepared → incubating']);
        $uri = '/api/journal_entries/'.$entry->getUuid();

        $this->browser()->actingAs($person)->get($uri)->assertStatus(200)->assertJsonMatches('kind', 'state_change');
        $this->assertTextsOf('/api/journal_entries?kind=state_change', $person, ['prepared → incubating']);

        $this->browser()->actingAs($person)->patch($uri, ['json' => ['text' => 'Réécrit']])->assertStatus(422);
        // The kind cannot be sent to turn it into a note: that is a 422 too.
        $this->browser()->actingAs($person)->patch($uri, ['json' => ['kind' => 'note']])->assertStatus(422);
        $this->browser()->actingAs($person)->delete($uri)->assertStatus(422);

        JournalEntryFactory::assert()->count(1, ['kind' => 'state_change', 'text' => 'prepared → incubating']);
    }

    public function testDeleteRemovesTheEntryButNotItsLog(): void
    {
        $person = PersonFactory::createOne();
        $log = MushroomLogFactory::createOne(['zone' => ZoneFactory::createOne(['owner' => $person])]);
        $entry = JournalEntryFactory::createOne(['mushroomLog' => $log]);
        JournalEntryFactory::createOne(['mushroomLog' => $log]);

        $this->browser()
            ->actingAs($person)
            ->delete('/api/journal_entries/'.$entry->getUuid())
            ->assertStatus(204);

        JournalEntryFactory::assert()->count(1);
        MushroomLogFactory::assert()->count(1);
    }

    public function testDeletingALogDeletesItsJournal(): void
    {
        $person = PersonFactory::createOne();
        $zone = ZoneFactory::createOne(['owner' => $person]);
        $log = MushroomLogFactory::createOne(['zone' => $zone]);
        $kept = MushroomLogFactory::createOne(['zone' => $zone]);
        JournalEntryFactory::createMany(2, ['mushroomLog' => $log]);
        JournalEntryFactory::createOne(['mushroomLog' => $log, 'kind' => 'state_change']);
        JournalEntryFactory::createOne(['mushroomLog' => $kept]);

        $this->browser()
            ->actingAs($person)
            ->delete('/api/mushroom_logs/'.$log->getUuid())
            ->assertStatus(204);

        JournalEntryFactory::assert()->count(1, ['mushroomLog' => $kept]);
        JournalEntryFactory::assert()->count(1);
    }

    /**
     * @param list<string> $texts the texts the collection must give, in this order
     */
    private function assertTextsOf(string $uri, object $person, array $texts): void
    {
        $this->browser()
            ->actingAs($person)
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', \count($texts))
            ->assertJsonMatches('member[*].text', $texts);
    }
}
