<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal;

use App\Entity\AreaMatch;
use App\Factory\AreaMatchFactory;
use App\Factory\AreaProposalFactory;
use App\Factory\PersonFactory;
use App\Temporal\AreaMatch\MatchLifecycleActivities;
use App\Tests\Utils\InMemoryNotifier;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Test\AbstractApiTestCase;

/**
 * MatchLifecycleWorkflow's activities as services, on PostgreSQL (the workflow's own test
 * mocks them): each run twice, as Temporal may, changes and notifies once.
 */
final class MatchLifecycleActivitiesTest extends AbstractApiTestCase
{
    public function testTheOwnerIsToldOfANewRequest(): void
    {
        $owner = PersonFactory::createOne(['givenName' => 'Camille']);
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED, 'proposer' => $owner, 'title' => 'Verger partagé']);
        $requester = PersonFactory::createOne(['givenName' => 'Sacha']);
        $match = AreaMatchFactory::createOne(['proposal' => $proposal, 'requester' => $requester, 'introduction' => 'Bonjour, je cherche un verger.']);
        $id = (string) $match->getUuid();

        self::assertTrue($this->activities()->notifyOwner($id, 'run-1-requested'));
        self::assertTrue($this->activities()->notifyOwner($id, 'run-1-requested'));

        self::assertSame(['run-1-requested' => [
            'recipient' => $owner->getAuthId(),
            'workflow' => MatchLifecycleActivities::NOTIFICATION_REQUESTED,
            'payload' => [
                'matchId' => $id,
                'proposalId' => (string) $proposal->getUuid(),
                'proposalTitle' => 'Verger partagé',
                'requesterFirstName' => 'Sacha',
                'introduction' => 'Bonjour, je cherche un verger.',
            ],
        ]], $this->notifier()->sent());
    }

    public function testAWithdrawnRequestIsNotTold(): void
    {
        $match = AreaMatchFactory::createOne(['place' => AreaMatchWorkflow::PLACE_CANCELLED]);

        self::assertFalse($this->activities()->notifyOwner((string) $match->getUuid(), 'run-1-requested'));
        self::assertFalse($this->activities()->notifyOwner('0193b6f0-0000-7000-8000-000000000001', 'run-gone'));
        self::assertSame([], $this->notifier()->sent());
    }

    public function testAnUnansweredRequestExpiresOncePastItsDeadline(): void
    {
        $match = AreaMatchFactory::createOne(['respondBy' => new \DateTimeImmutable('-1 hour')]);
        $id = (string) $match->getUuid();

        self::assertTrue($this->activities()->expire($id));
        self::assertFalse($this->activities()->expire($id));

        $match = $this->reload($id);
        self::assertSame(AreaMatchWorkflow::PLACE_EXPIRED, $match->getPlace());
        self::assertNotNull($match->getEndedAt());
    }

    public function testAnAnsweredRequestDoesNotExpire(): void
    {
        $match = AreaMatchFactory::new()->accepted()->create(['respondBy' => new \DateTimeImmutable('-1 hour')]);

        self::assertFalse($this->activities()->expire((string) $match->getUuid()));
        self::assertSame(AreaMatchWorkflow::PLACE_ACCEPTED, $this->reload((string) $match->getUuid())->getPlace());
    }

    public function testARequestBeforeItsDeadlineFailsTheActivityForTemporalToRetry(): void
    {
        $match = AreaMatchFactory::createOne();

        $this->expectException(\RuntimeException::class);
        $this->activities()->expire((string) $match->getUuid());
    }

    public function testTheRequesterIsToldOfTheAcceptanceOnly(): void
    {
        $requester = PersonFactory::createOne();
        $accepted = AreaMatchFactory::new()->accepted()->create(['requester' => $requester]);
        $declined = AreaMatchFactory::createOne(['place' => AreaMatchWorkflow::PLACE_DECLINED, 'requester' => $requester]);
        $id = (string) $accepted->getUuid();

        self::assertTrue($this->activities()->notifyRequesterOfAcceptance($id, 'run-1-accepted'));
        self::assertTrue($this->activities()->notifyRequesterOfAcceptance($id, 'run-1-accepted'));
        self::assertFalse($this->activities()->notifyRequesterOfAcceptance((string) $declined->getUuid(), 'run-2-accepted'));

        $sent = $this->notifier()->sent();
        self::assertSame(['run-1-accepted'], array_keys($sent));
        self::assertSame($requester->getAuthId(), $sent['run-1-accepted']['recipient']);
        self::assertSame(MatchLifecycleActivities::NOTIFICATION_ACCEPTED, $sent['run-1-accepted']['workflow']);
        self::assertSame($accepted->getOwner()?->getGivenName(), $sent['run-1-accepted']['payload']['ownerFirstName']);
    }

    private function activities(): MatchLifecycleActivities
    {
        return self::getContainer()->get(MatchLifecycleActivities::class);
    }

    private function notifier(): InMemoryNotifier
    {
        return self::getContainer()->get(InMemoryNotifier::class);
    }

    private function reload(string $id): AreaMatch
    {
        $entityManager = self::getContainer()->get('doctrine.orm.entity_manager');
        $entityManager->clear();
        $match = $entityManager->getRepository(AreaMatch::class)->findOneBy(['uuid' => $id]);
        self::assertInstanceOf(AreaMatch::class, $match);

        return $match;
    }
}
