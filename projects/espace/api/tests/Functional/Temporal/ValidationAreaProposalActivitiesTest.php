<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal;

use App\Entity\AreaProposal;
use App\Factory\AreaProposalFactory;
use App\Factory\PersonFactory;
use App\Temporal\AreaProposal\ValidationAreaProposalActivities;
use App\Tests\Utils\InMemoryNotifier;
use Lychen\Test\AbstractApiTestCase;

/**
 * ValidationAreaProposalWorkflow's activities as services, on PostgreSQL (the workflow's
 * own test mocks them): each run twice, as Temporal may, changes and notifies once.
 */
final class ValidationAreaProposalActivitiesTest extends AbstractApiTestCase
{
    public function testTheCheckGeocodesAProposalTheGeocoderMissed(): void
    {
        // The factory writes no coordinates, as when the geocoder failed.
        $proposal = AreaProposalFactory::createOne(['place' => 'verification', 'postalCode' => '69001', 'city' => 'Lyon']);
        self::assertNull($proposal->getLatitude());

        self::assertTrue($this->activities()->check((string) $proposal->getUuid()));
        self::assertTrue($this->activities()->check((string) $proposal->getUuid()));

        $proposal = $this->reload($proposal);
        self::assertSame(45.767634, $proposal->getLatitude());
        self::assertSame(4.834312, $proposal->getLongitude());
    }

    public function testOnlyAProposalInVerificationWaitsForModeration(): void
    {
        foreach (['draft', 'published', 'archived'] as $place) {
            $proposal = AreaProposalFactory::createOne(['place' => $place]);

            self::assertFalse($this->activities()->check((string) $proposal->getUuid()), $place);
        }
    }

    public function testTheOwnerIsToldOnceTheirProposalIsPublished(): void
    {
        $owner = PersonFactory::createOne();
        $proposal = AreaProposalFactory::createOne(['place' => 'published', 'proposer' => $owner, 'title' => 'Verger partagé']);
        $id = (string) $proposal->getUuid();

        self::assertTrue($this->activities()->notifyOwner($id, 'run-1'));
        self::assertTrue($this->activities()->notifyOwner($id, 'run-1'));

        self::assertSame(['run-1' => [
            'recipient' => $owner->getAuthId(),
            'workflow' => ValidationAreaProposalActivities::NOTIFICATION_PUBLISHED,
            'payload' => ['proposalId' => $id, 'title' => 'Verger partagé'],
        ]], $this->notifier()->sent());
    }

    public function testTheOwnerIsToldWhyTheirProposalIsSentBack(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => 'draft', 'rejectionReason' => 'Précisez la surface.', 'title' => 'Potager']);

        self::assertTrue($this->activities()->notifyOwner((string) $proposal->getUuid(), 'run-1'));

        self::assertSame(ValidationAreaProposalActivities::NOTIFICATION_REJECTED, $this->notifier()->sent()['run-1']['workflow']);
        self::assertSame('Précisez la surface.', $this->notifier()->sent()['run-1']['payload']['rejectionReason']);
    }

    public function testThereIsNothingToTellWithoutADecision(): void
    {
        foreach (['verification', 'archived'] as $place) {
            $proposal = AreaProposalFactory::createOne(['place' => $place]);

            self::assertFalse($this->activities()->notifyOwner((string) $proposal->getUuid(), 'run-'.$place), $place);
        }
        self::assertFalse($this->activities()->notifyOwner('0193b6f0-0000-7000-8000-000000000001', 'run-gone'));

        self::assertSame([], $this->notifier()->sent());
    }

    private function activities(): ValidationAreaProposalActivities
    {
        return self::getContainer()->get(ValidationAreaProposalActivities::class);
    }

    private function notifier(): InMemoryNotifier
    {
        return self::getContainer()->get(InMemoryNotifier::class);
    }

    private function reload(AreaProposal $proposal): AreaProposal
    {
        $entityManager = self::getContainer()->get('doctrine.orm.entity_manager');
        $entityManager->clear();
        $reloaded = $entityManager->getRepository(AreaProposal::class)->findOneBy(['uuid' => $proposal->getUuid()]);
        self::assertInstanceOf(AreaProposal::class, $reloaded);

        return $reloaded;
    }
}
