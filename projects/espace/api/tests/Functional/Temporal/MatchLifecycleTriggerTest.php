<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal;

use App\Factory\AreaMatchFactory;
use App\Factory\AreaProposalFactory;
use App\Factory\PersonFactory;
use App\Temporal\AreaMatch\MatchLifecycleWorkflow;
use App\Tests\Utils\RecordingTemporalClient;
use App\Workflow\AreaMatch\AreaMatchLifecycle;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Test\AbstractApiTestCase;

/**
 * The API hands a contact's lifecycle to Temporal: its request starts
 * MatchLifecycleWorkflow, the owner's answer or the requester's withdrawal before it
 * signals it.
 */
final class MatchLifecycleTriggerTest extends AbstractApiTestCase
{
    private const string INTRODUCTION = 'Bonjour, je cherche un terrain pour un potager partagé.';

    protected function setUp(): void
    {
        parent::setUp();
        RecordingTemporalClient::reset();
    }

    public function testARequestStartsTheLifecycleThatTheAnswerSignals(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED, 'proposer' => $owner]);
        $requester = PersonFactory::createOne();

        $iri = $this->browser()
            ->actingAs($requester)
            ->post('/api/area_matches', ['json' => ['proposal' => (string) $proposal->getUuid(), 'introduction' => self::INTRODUCTION]])
            ->assertStatus(201)
            ->json()->decoded()['@id'];
        $id = basename($iri);
        $this->browser()->actingAs($owner)->patch('/api/area_matches/'.$id.'/accept')->assertStatus(200);
        // Their conversation is no longer the workflow's concern.
        $this->browser()->actingAs($requester)->patch('/api/area_matches/'.$id.'/cancel')->assertStatus(200);

        $workflowId = MatchLifecycleWorkflow::workflowId($id);
        self::assertSame([
            ['start', MatchLifecycleWorkflow::TYPE, $workflowId, $id],
            ['signalWithStart', MatchLifecycleWorkflow::TYPE, $workflowId, MatchLifecycleWorkflow::SIGNAL_ANSWERED, $id],
        ], RecordingTemporalClient::calls());
    }

    public function testAWithdrawalBeforeTheAnswerSignalsIt(): void
    {
        $requester = PersonFactory::createOne();
        $id = (string) AreaMatchFactory::createOne(['requester' => $requester])->getUuid();
        RecordingTemporalClient::reset();

        $this->browser()->actingAs($requester)->patch('/api/area_matches/'.$id.'/cancel')->assertStatus(200);

        self::assertSame([
            ['signalWithStart', MatchLifecycleWorkflow::TYPE, MatchLifecycleWorkflow::workflowId($id), MatchLifecycleWorkflow::SIGNAL_ANSWERED, $id],
        ], RecordingTemporalClient::calls());
    }

    /** Its activities read the answer: before the commit, they would find none and end it. */
    public function testTheAnswerIsSignalledOnceTheWholeTransactionIsCommitted(): void
    {
        $match = AreaMatchFactory::createOne();
        RecordingTemporalClient::reset();
        $manager = self::getContainer()->get('doctrine')->getManager();
        $connection = $manager->getConnection();

        $connection->beginTransaction();
        self::getContainer()->get(AreaMatchLifecycle::class)->apply($match, AreaMatchWorkflow::TRANSITION_ACCEPT);
        $manager->flush();
        $beforeTheCommit = RecordingTemporalClient::calls();
        $connection->commit();

        self::assertSame([], $beforeTheCommit);
        self::assertCount(1, RecordingTemporalClient::calls());
    }

    public function testTemporalOutOfReachFailsNoRequest(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED, 'proposer' => PersonFactory::createOne()]);
        RecordingTemporalClient::unavailable();

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_matches', ['json' => ['proposal' => (string) $proposal->getUuid(), 'introduction' => self::INTRODUCTION]])
            ->assertStatus(201);

        self::assertSame([], RecordingTemporalClient::calls());
    }
}
