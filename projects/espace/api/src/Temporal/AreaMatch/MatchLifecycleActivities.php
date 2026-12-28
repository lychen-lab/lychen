<?php

declare(strict_types=1);

namespace App\Temporal\AreaMatch;

use App\Entity\AreaMatch;
use App\Notification\Notifier;
use App\Workflow\AreaMatch\AreaMatchLifecycle;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\Uid\Uuid;
use Temporal\Activity\ActivityInterface;
use Temporal\Activity\ActivityMethod;

/**
 * MatchLifecycleWorkflow's activities. Each reads the contact afresh from PostgreSQL and
 * checks its place before it writes or notifies, so that Temporal may run it again.
 */
#[ActivityInterface(prefix: 'MatchLifecycle.')]
final readonly class MatchLifecycleActivities
{
    /** Novu's workflows, which hold the templates: a new request, to the owner; its acceptance, to the requester. */
    public const string NOTIFICATION_REQUESTED = 'area-match-requested';
    public const string NOTIFICATION_ACCEPTED = 'area-match-accepted';

    public function __construct(
        private EntityManagerInterface $entityManager,
        private AreaMatchLifecycle $lifecycle,
        private Notifier $notifier,
        private ClockInterface $clock,
    ) {
    }

    /** Tells the proposal's owner of the request, while it waits for their answer. */
    #[ActivityMethod]
    public function notifyOwner(string $matchId, string $notificationId): bool
    {
        $match = $this->find($matchId);
        $owner = $match?->getOwner();
        if (AreaMatchWorkflow::PLACE_REQUESTED !== $match?->getPlace() || null === $owner) {
            return false;
        }

        $this->notifier->notify($owner, self::NOTIFICATION_REQUESTED, $this->payload($match) + [
            'requesterFirstName' => $match->getRequester()->getGivenName(),
            'introduction' => $match->getIntroduction(),
        ], $notificationId);

        return true;
    }

    /**
     * Expires the request if it is still unanswered: whether it did. Before its deadline
     * (Temporal's clock ahead of the API's), it fails, for Temporal to retry it later.
     */
    #[ActivityMethod]
    public function expire(string $matchId): bool
    {
        $match = $this->find($matchId);
        if (AreaMatchWorkflow::PLACE_REQUESTED !== $match?->getPlace()) {
            return false;
        }
        if ($match->getRespondBy() > $this->clock->now()) {
            throw new \RuntimeException(\sprintf('Contact %s is not past its deadline yet.', $matchId));
        }

        $expired = 1 === $this->lifecycle->expire([$match]);
        $this->entityManager->flush();

        return $expired;
    }

    /** Tells the requester that the owner accepted: nothing for any other answer. */
    #[ActivityMethod]
    public function notifyRequesterOfAcceptance(string $matchId, string $notificationId): bool
    {
        $match = $this->find($matchId);
        if (null === $match || !\in_array($match->getPlace(), AreaMatchWorkflow::CONVERSATION_PLACES, true)) {
            return false;
        }

        $this->notifier->notify($match->getRequester(), self::NOTIFICATION_ACCEPTED, $this->payload($match) + [
            'ownerFirstName' => $match->getOwner()?->getGivenName(),
        ], $notificationId);

        return true;
    }

    /** @return array<string, ?string> */
    private function payload(AreaMatch $match): array
    {
        return [
            'matchId' => (string) $match->getUuid(),
            'proposalId' => (string) $match->getProposal()->getUuid(),
            'proposalTitle' => $match->getProposal()->getTitle(),
        ];
    }

    private function find(string $matchId): ?AreaMatch
    {
        return $this->entityManager->getRepository(AreaMatch::class)->findOneBy(['uuid' => Uuid::fromString($matchId)]);
    }
}
