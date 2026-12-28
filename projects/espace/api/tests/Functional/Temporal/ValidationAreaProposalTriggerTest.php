<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal;

use App\Factory\AreaProposalFactory;
use App\Factory\PersonFactory;
use App\Security\Role;
use App\Temporal\AreaProposal\ValidationAreaProposalWorkflow;
use App\Tests\Utils\RecordingTemporalClient;
use Lychen\Test\AbstractApiTestCase;

/**
 * The API hands a proposal's validation to Temporal: its submission starts
 * ValidationAreaProposalWorkflow, moderation's decision signals it.
 */
final class ValidationAreaProposalTriggerTest extends AbstractApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        RecordingTemporalClient::reset();
    }

    public function testASubmissionStartsTheValidationThatPublishingSignals(): void
    {
        $owner = PersonFactory::createOne();
        $id = (string) AreaProposalFactory::createOne(['proposer' => $owner])->getUuid();

        $this->browser()->actingAs($owner)->patch('/api/area_proposals/'.$id.'/submit')->assertStatus(200);
        $this->browser()->actingAs(self::moderator())->patch('/api/area_proposals/'.$id.'/publish')->assertStatus(200);

        $workflowId = ValidationAreaProposalWorkflow::workflowId($id);
        self::assertSame([
            ['start', ValidationAreaProposalWorkflow::TYPE, $workflowId, $id],
            ['signalWithStart', ValidationAreaProposalWorkflow::TYPE, $workflowId, ValidationAreaProposalWorkflow::SIGNAL_DECIDED, $id],
        ], RecordingTemporalClient::calls());
    }

    public function testARejectionSignalsTheValidation(): void
    {
        $id = (string) AreaProposalFactory::createOne(['place' => 'verification'])->getUuid();

        $this->browser()
            ->actingAs(self::moderator())
            ->patch('/api/area_proposals/'.$id.'/reject', ['json' => ['rejectionReason' => 'Précisez la surface.']])
            ->assertStatus(200);

        self::assertSame([
            ['signalWithStart', ValidationAreaProposalWorkflow::TYPE, ValidationAreaProposalWorkflow::workflowId($id), ValidationAreaProposalWorkflow::SIGNAL_DECIDED, $id],
        ], RecordingTemporalClient::calls());
    }

    public function testTemporalOutOfReachFailsNoTransition(): void
    {
        $owner = PersonFactory::createOne();
        $id = (string) AreaProposalFactory::createOne(['proposer' => $owner])->getUuid();
        RecordingTemporalClient::unavailable();

        $this->browser()
            ->actingAs($owner)
            ->patch('/api/area_proposals/'.$id.'/submit')
            ->assertStatus(200)
            ->assertJsonMatches('place', 'verification');

        self::assertSame([], RecordingTemporalClient::calls());
    }

    public function testNoOtherTransitionCallsTemporal(): void
    {
        $owner = PersonFactory::createOne();
        $id = (string) AreaProposalFactory::createOne(['place' => 'published', 'proposer' => $owner])->getUuid();

        $this->browser()->actingAs($owner)->patch('/api/area_proposals/'.$id.'/archive')->assertStatus(200);

        self::assertSame([], RecordingTemporalClient::calls());
    }

    private static function moderator(): \App\Entity\Person
    {
        return PersonFactory::createOne(['roles' => [Role::MODERATOR]]);
    }
}
