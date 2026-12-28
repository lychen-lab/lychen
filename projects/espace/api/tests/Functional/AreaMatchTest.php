<?php

namespace App\Tests\Functional;

use App\Api\State\AreaMatch\CreateAreaMatchProcessor;
use App\Entity\AreaMatch;
use App\Entity\AreaProposal;
use App\Entity\Person;
use App\Factory\AreaMatchFactory;
use App\Factory\AreaProposalFactory;
use App\Factory\AreaRequestFactory;
use App\Factory\PersonFactory;
use App\Mercure\AreaMatchTopics;
use App\Story\DefaultAreaMatchesStory;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * A contact, from the request to the agreement: who does what, when, and what each party reads.
 */
class AreaMatchTest extends AbstractApiTestCase
{
    private const string INTRODUCTION = 'Bonjour, je cherche un potager près de chez moi pour cultiver des légumes.';

    public function testARequesterAsksAPublishedProposalsOwnerForAContact(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $requester = PersonFactory::createOne(['givenName' => 'Alex']);

        $iri = $this->browser()
            ->actingAs($requester)
            ->post('/api/area_matches', ['json' => ['proposal' => (string) $proposal->getUuid(), 'introduction' => '  '.self::INTRODUCTION.'  ']])
            ->assertStatus(201)
            ->assertJsonMatches('place', AreaMatchWorkflow::PLACE_REQUESTED)
            ->assertJsonMatches('myRole', 'requester')
            ->assertJsonMatches('introduction', self::INTRODUCTION)
            ->assertJsonMatches('proposalId', (string) $proposal->getUuid())
            ->assertJsonMatches('ownerFirstName', 'Camille')
            ->assertJsonMatches('unreadMessages', 0)
            ->json()->decoded()['@id'];

        $match = $this->browser()->actingAs($owner)->get($iri)
            ->assertStatus(200)
            ->assertJsonMatches('myRole', 'owner')
            ->assertJsonMatches('requesterFirstName', 'Alex')
            ->json()->decoded();
        $respondBy = new \DateTimeImmutable($match['respondBy']);
        self::assertEqualsWithDelta(new \DateTimeImmutable('+14 days')->getTimestamp(), $respondBy->getTimestamp(), 60);
    }

    public function testAContactNeedsAPublishedProposalOfSomeoneElseAndOneOfOnesOwnRequests(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $requester = PersonFactory::createOne();
        $draft = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_DRAFT, 'proposer' => $owner]);
        $othersRequest = AreaRequestFactory::createOne(['place' => AreaRequestWorkflow::PLACE_ACTIVE, 'requester' => PersonFactory::createOne()]);

        $cases = [
            'a draft' => [$requester, ['proposal' => (string) $draft->getUuid()], 'proposal'],
            'an unknown proposal' => [$requester, ['proposal' => '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e'], 'proposal'],
            'one\'s own' => [$owner, ['proposal' => (string) $proposal->getUuid()], 'proposal'],
            'someone else\'s request' => [$requester, ['proposal' => (string) $proposal->getUuid(), 'request' => (string) $othersRequest->getUuid()], 'request'],
            'too short' => [$requester, ['proposal' => (string) $proposal->getUuid(), 'introduction' => 'Bonjour'], 'introduction'],
        ];
        foreach ($cases as $case => [$person, $json, $path]) {
            $this->browser()
                ->actingAs($person)
                ->post('/api/area_matches', ['json' => $json + ['introduction' => self::INTRODUCTION]])
                ->assertStatus(422)
                ->assertJsonMatches('violations[0].propertyPath', $path);
        }
    }

    public function testOneContactAtATimeWithAProposalAndSoManyADay(): void
    {
        [, $proposal] = $this->publishedProposal();
        $requester = PersonFactory::createOne();
        $match = AreaMatchFactory::createOne(['proposal' => $proposal, 'requester' => $requester]);

        $this->ask($requester, $proposal)->assertStatus(409);
        $this->browser()->actingAs($requester)->patch(\sprintf('/api/area_matches/%s/cancel', $match->getUuid()))->assertStatus(200);
        $this->ask($requester, $proposal)->assertStatus(201);

        $busy = PersonFactory::createOne();
        AreaMatchFactory::createMany(CreateAreaMatchProcessor::DAILY_LIMIT, ['requester' => $busy, 'place' => AreaMatchWorkflow::PLACE_CANCELLED]);
        $this->ask($busy, $proposal)->assertStatus(429);
    }

    public function testOnceAcceptedBothWriteReadAndTheRequesterConfirmsTheAgreement(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $requester = PersonFactory::createOne();
        $request = AreaRequestFactory::createOne(['place' => AreaRequestWorkflow::PLACE_ACTIVE, 'requester' => $requester]);
        $uuid = $this->ask($requester, $proposal, ['request' => (string) $request->getUuid()])->assertStatus(201)->json()->decoded()['uuid'];
        $iri = '/api/area_matches/'.$uuid;

        // No conversation before the owner accepts: the introduction says it all.
        $this->write($requester, $iri, 'Avez-vous reçu ma demande ?')->assertStatus(409);

        $this->browser()->actingAs($owner)->patch($iri.'/accept')
            ->assertStatus(200)
            ->assertJsonMatches('place', AreaMatchWorkflow::PLACE_ACCEPTED)
            ->assertJsonMatches('answeredAt != null', true);
        $this->write($owner, $iri, '  Oui, venez samedi !  ')
            ->assertStatus(201)
            ->assertJsonMatches('content', 'Oui, venez samedi !')
            ->assertJsonMatches('mine', true);

        $this->browser()->actingAs($requester)->get($iri)->assertJsonMatches('unreadMessages', 1);
        $this->browser()->actingAs($requester)->get('/api/area_match_messages?match='.$uuid)
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 1)
            ->assertJsonMatches('member[0].mine', false)
            ->assertJsonMatches('member[0].authorFirstName', 'Camille')
            ->assertJsonMatches('member[0].readAt', null);
        $this->browser()->actingAs($requester)->patch($iri.'/read')->assertStatus(200)->assertJsonMatches('unreadMessages', 0);
        $this->write($requester, $iri, str_repeat('Merci ! ', 30))->assertStatus(201);
        $this->browser()->actingAs($owner)->get('/api/area_matches')
            ->assertJsonMatches('member[0].lastMessage', rtrim(mb_substr(str_repeat('Merci ! ', 30), 0, 139)).'…')
            ->assertJsonMatches('member[0].lastMessageAt != null', true);
        $this->browser()->actingAs($owner)->get('/api/area_match_messages?order[createdAt]=desc&match='.$uuid)
            ->assertJsonMatches('member[0].mine', false)
            ->assertJsonMatches('member[1].content', 'Oui, venez samedi !');
        $this->browser()->actingAs($owner)->get('/api/area_match_messages?match='.$uuid)->assertJsonMatches('member[0].readAt != null', true);

        $this->browser()->actingAs($requester)->patch($iri.'/agree')
            ->assertStatus(200)
            ->assertJsonMatches('place', AreaMatchWorkflow::PLACE_AGREED)
            ->assertJsonMatches('endedAt != null', true);
        self::assertSame(AreaRequestWorkflow::PLACE_ARCHIVED, AreaRequestFactory::find(['uuid' => $request->getUuid()])->getPlace());
        // Still a conversation after the agreement.
        $this->write($requester, $iri, 'Merci beaucoup !')->assertStatus(201);
    }

    public function testEachSideAppliesItsOwnTransitionsInTheirPlace(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $requester = PersonFactory::createOne();
        $match = AreaMatchFactory::createOne(['proposal' => $proposal, 'requester' => $requester]);
        $iri = '/api/area_matches/'.$match->getUuid();

        foreach (['accept', 'decline'] as $ownersOnly) {
            $this->browser()->actingAs($requester)->patch($iri.'/'.$ownersOnly)->assertStatus(404);
        }
        foreach (['cancel', 'agree'] as $requestersOnly) {
            $this->browser()->actingAs($owner)->patch($iri.'/'.$requestersOnly)->assertStatus(404);
        }
        // Not accepted yet.
        $this->browser()->actingAs($requester)->patch($iri.'/agree')->assertStatus(409);

        $this->browser()->actingAs($owner)->patch($iri.'/decline')->assertStatus(200)->assertJsonMatches('place', AreaMatchWorkflow::PLACE_DECLINED);
        $this->browser()->actingAs($owner)->patch($iri.'/accept')->assertStatus(409);
        $this->browser()->actingAs($requester)->patch($iri.'/cancel')->assertStatus(409);
    }

    public function testAnUnansweredRequestExpiresPastItsDeadline(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $late = AreaMatchFactory::createOne(['proposal' => $proposal, 'respondBy' => new \DateTimeImmutable('-1 hour')]);
        $inTime = AreaMatchFactory::createOne(['proposal' => $proposal]);

        $this->browser()->actingAs($owner)->patch(\sprintf('/api/area_matches/%s/accept', $late->getUuid()))->assertStatus(409);

        $command = new CommandTester(new Application(self::bootKernel())->find('app:area-matches:expire'));
        self::assertSame(0, $command->execute([]));
        self::assertStringContainsString('1 contact request(s) expired', $command->getDisplay());

        $this->browser()->actingAs($owner)->get('/api/area_matches/'.$late->getUuid())
            ->assertJsonMatches('place', AreaMatchWorkflow::PLACE_EXPIRED)
            ->assertJsonMatches('endedAt != null', true);
        $this->browser()->actingAs($owner)->get('/api/area_matches/'.$inTime->getUuid())->assertJsonMatches('place', AreaMatchWorkflow::PLACE_REQUESTED);
    }

    public function testEachPartyListsAndCountsTheContactsTheyReceivedOrAskedFor(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $requester = PersonFactory::createOne();
        AreaMatchFactory::createOne(['proposal' => $proposal, 'requester' => $requester]);
        AreaMatchFactory::new()->accepted()->create(['proposal' => $proposal]);
        // One the owner asked for, on someone else's proposal.
        AreaMatchFactory::createOne(['requester' => $owner]);

        $this->browser()->actingAs($owner)->get('/api/area_matches')->assertJsonMatches('totalItems', 3);
        $this->browser()->actingAs($owner)->get('/api/area_matches?role=owner')->assertJsonMatches('totalItems', 2);
        $this->browser()->actingAs($owner)->get('/api/area_matches?role=requester')->assertJsonMatches('totalItems', 1);
        $this->browser()->actingAs($owner)->get('/api/area_matches?role=owner&place=accepted')->assertJsonMatches('totalItems', 1);
        $this->browser()->actingAs($owner)->get('/api/area_matches/place_counts?role=owner')
            ->assertStatus(200)
            ->assertJsonMatches('counts.requested', 1)
            ->assertJsonMatches('counts.accepted', 1);
        $this->browser()->actingAs($requester)->get('/api/area_matches')->assertJsonMatches('totalItems', 1);
    }

    public function testTheContactsAreListedByTheirLatestActivity(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $long = new \DateTimeImmutable('-1 month');
        [$written, $answered, $asked] = array_map(
            static fn (string $lastActivity, string $place): AreaMatch => AreaMatchFactory::createOne([
                'proposal' => $proposal,
                'place' => $place,
                'createdAt' => $long,
                'lastActivityAt' => new \DateTimeImmutable($lastActivity),
            ]),
            ['-3 days', '-2 days', '-1 day'],
            [AreaMatchWorkflow::PLACE_ACCEPTED, AreaMatchWorkflow::PLACE_REQUESTED, AreaMatchWorkflow::PLACE_REQUESTED],
        );
        $order = fn (): array => array_column($this->browser()->actingAs($owner)->get('/api/area_matches')->assertStatus(200)->json()->decoded()['member'], 'uuid');
        $uuids = static fn (AreaMatch ...$matches): array => array_map(static fn (AreaMatch $match): string => (string) $match->getUuid(), array_values($matches));
        self::assertSame($uuids($asked, $answered, $written), $order());

        $this->browser()->actingAs($owner)->patch('/api/area_matches/'.$answered->getUuid().'/accept')->assertStatus(200);
        self::assertSame($uuids($answered, $asked, $written), $order());

        // The database counts in seconds, and this test takes less: the answer was an hour ago.
        self::getContainer()->get('doctrine')->getConnection()->executeStatement('UPDATE area_match SET last_activity_at = ? WHERE uuid = ?', [new \DateTimeImmutable('-1 hour', new \DateTimeZone('UTC'))->format('Y-m-d H:i:s'), (string) $answered->getUuid()]);
        $this->write($written->getRequester(), '/api/area_matches/'.$written->getUuid(), 'Toujours là ?')->assertStatus(201);
        self::assertSame($uuids($written, $answered, $asked), $order());

        // Reading is no activity: the list would move under the reader.
        $this->browser()->actingAs($asked->getRequester())->patch('/api/area_matches/'.$asked->getUuid().'/read')->assertStatus(200);
        self::assertSame($uuids($written, $answered, $asked), $order());
    }

    public function testAContactAndItsMessagesGoToBothPartiesTopicsOnly(): void
    {
        [$owner, $proposal] = $this->publishedProposal();
        $requester = PersonFactory::createOne();
        $match = AreaMatchFactory::new()->accepted()->create(['proposal' => $proposal, 'requester' => $requester]);
        $iri = '/api/area_matches/'.$match->getUuid();
        $partyTopics = [AreaMatchTopics::forPerson($requester), AreaMatchTopics::forPerson($owner)];

        self::getMercureHub()->reset();
        $this->write($owner, $iri, 'Bienvenue !')->assertStatus(201);

        $updates = self::getMercureMessages();
        self::assertCount(1, $updates);
        self::assertSame($iri.'/messages', $updates[0]->getTopics()[1]);
        self::assertSame($partyTopics, \array_slice($updates[0]->getTopics(), 2));
        self::assertTrue($updates[0]->isPrivate());
        $published = json_decode($updates[0]->getData(), true, flags: \JSON_THROW_ON_ERROR);
        self::assertSame('Bienvenue !', $published['content']);
        self::assertArrayNotHasKey('mine', $published);

        self::getMercureHub()->reset();
        $this->browser()->actingAs($requester)->patch($iri.'/cancel')->assertStatus(200);
        $updates = self::getMercureMessages();
        self::assertSame([$iri, ...$partyTopics], $updates[0]->getTopics());
        self::assertArrayNotHasKey('myRole', json_decode($updates[0]->getData(), true, flags: \JSON_THROW_ON_ERROR));
    }

    public function testTheDevelopmentStoryGivesContactsInEveryPlaceToOtherPeoplesProposals(): void
    {
        PersonFactory::createMany(3);
        for ($i = 0; $i < 6; ++$i) {
            $this->publishedProposal();
        }

        DefaultAreaMatchesStory::load();

        $matches = AreaMatchFactory::all();
        self::assertCount(6, $matches);
        foreach ($matches as $match) {
            self::assertFalse($match->isOwner($match->getRequester()), 'Nobody asks their own proposal for a contact.');
            self::assertCount($match->isConversationOpen() ? 3 : 0, $match->getMessages());
        }
    }

    /**
     * @return array{Person, AreaProposal}
     */
    private function publishedProposal(): array
    {
        $owner = PersonFactory::createOne(['givenName' => 'Camille']);

        return [$owner, AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED, 'proposer' => $owner])];
    }

    /**
     * @param array<string, string> $json
     */
    private function ask(Person $requester, AreaProposal $proposal, array $json = []): \Lychen\Test\TestBrowser
    {
        return $this->browser()->actingAs($requester)->post('/api/area_matches', ['json' => $json + ['proposal' => (string) $proposal->getUuid(), 'introduction' => self::INTRODUCTION]]);
    }

    private function write(Person $author, string $matchIri, string $content): \Lychen\Test\TestBrowser
    {
        return $this->browser()->actingAs($author)->post($matchIri.'/messages', ['json' => ['content' => $content]]);
    }
}
