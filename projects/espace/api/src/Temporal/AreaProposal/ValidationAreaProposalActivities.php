<?php

declare(strict_types=1);

namespace App\Temporal\AreaProposal;

use App\Entity\AreaProposal;
use App\Geocoding\Geocoder;
use App\Notification\Notifier;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;
use Temporal\Activity\ActivityInterface;
use Temporal\Activity\ActivityMethod;

/**
 * ValidationAreaProposalWorkflow's activities. Each reads the proposal afresh from
 * PostgreSQL and checks before it writes or notifies, so that Temporal may run it again.
 */
#[ActivityInterface(prefix: 'ValidationAreaProposal.')]
final readonly class ValidationAreaProposalActivities
{
    /** Novu's workflows, which hold the templates: the proposal is published, or sent back. */
    public const string NOTIFICATION_PUBLISHED = 'area-proposal-published';
    public const string NOTIFICATION_REJECTED = 'area-proposal-rejected';

    public function __construct(
        private EntityManagerInterface $entityManager,
        private Geocoder $geocoder,
        private Notifier $notifier,
    ) {
    }

    /**
     * The automatic check: whether the proposal still waits for moderation, and its
     * location, geocoded once more when the geocoder failed as its owner wrote it, so
     * that moderation sees, and a search by distance finds, where it is.
     */
    #[ActivityMethod]
    public function check(string $proposalId): bool
    {
        $proposal = $this->find($proposalId);
        if (AreaProposalWorkflow::PLACE_VERIFICATION !== $proposal?->getPlace()) {
            return false;
        }

        $postalCode = $proposal->getPostalCode();
        if (null !== $postalCode && null === $proposal->getLatitude()) {
            $coordinates = $this->geocoder->geocode($postalCode, $proposal->getCity());
            if (null !== $coordinates) {
                $proposal->setCoordinates($coordinates->latitude, $coordinates->longitude);
                $this->entityManager->flush();
            }
        }

        return true;
    }

    /**
     * Tells the owner what moderation decided: published, or sent back with its reason.
     * Nothing for any other place (archived, or submitted again). $notificationId is the
     * same for a retry, so that it is sent once.
     *
     * @return bool whether there was something to tell
     */
    #[ActivityMethod]
    public function notifyOwner(string $proposalId, string $notificationId): bool
    {
        $proposal = $this->find($proposalId);
        $owner = $proposal?->getProposer();
        if (null === $proposal || null === $owner) {
            return false;
        }

        $place = $proposal->getPlace();
        $reason = $proposal->getRejectionReason();
        $payload = ['proposalId' => $proposalId, 'title' => $proposal->getTitle()];
        if (AreaProposalWorkflow::PLACE_PUBLISHED === $place) {
            $this->notifier->notify($owner, self::NOTIFICATION_PUBLISHED, $payload, $notificationId);

            return true;
        }
        if (AreaProposalWorkflow::PLACE_DRAFT === $place && null !== $reason) {
            $this->notifier->notify($owner, self::NOTIFICATION_REJECTED, $payload + ['rejectionReason' => $reason], $notificationId);

            return true;
        }

        return false;
    }

    private function find(string $proposalId): ?AreaProposal
    {
        return $this->entityManager->getRepository(AreaProposal::class)->findOneBy(['uuid' => Uuid::fromString($proposalId)]);
    }
}
