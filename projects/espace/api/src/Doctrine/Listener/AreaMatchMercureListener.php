<?php

namespace App\Doctrine\Listener;

use App\Api\Resource\AreaMatch\AreaMatch as AreaMatchResource;
use App\Api\Resource\AreaMatchMessage\AreaMatchMessage as AreaMatchMessageResource;
use App\Entity\AreaMatch;
use App\Entity\AreaMatchMessage;
use App\Mercure\AreaMatchTopics;
use App\Mercure\ResourceUpdatePublisher;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Publishes a contact's changes and its new messages, privately, to its two parties only: on the
 * contact's IRI (a message also on `<contact IRI>/messages`) and on each party's own topic
 * (AreaMatchTopics), which their subscriber token grants them. The update leaves out what depends
 * on who reads it (myRole, unreadMessages, mine): a subscriber refetches for those.
 */
#[AsEntityListener(event: Events::postPersist, method: 'onMatch', entity: AreaMatch::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'onMatchUpdate', entity: AreaMatch::class)]
#[AsEntityListener(event: Events::postPersist, method: 'onMessage', entity: AreaMatchMessage::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'onMessage', entity: AreaMatchMessage::class)]
#[AsDoctrineListener(event: Events::postFlush)]
final class AreaMatchMercureListener implements ResetInterface
{
    /** @var array<string, AreaMatch> */
    private array $matches = [];

    /** @var array<string, AreaMatchMessage> */
    private array $messages = [];

    public function __construct(
        private readonly ResourceUpdatePublisher $publisher,
        private readonly ObjectMapperInterface $objectMapper,
    ) {
    }

    public function onMatch(AreaMatch $match): void
    {
        $this->matches[(string) $match->getUuid()] = $match;
    }

    /** A message that only dates the contact goes out itself. */
    public function onMatchUpdate(AreaMatch $match, PostUpdateEventArgs $event): void
    {
        $changes = $event->getObjectManager()->getUnitOfWork()->getEntityChangeSet($match);
        if (['lastActivityAt'] !== array_keys($changes)) {
            $this->onMatch($match);
        }
    }

    public function onMessage(AreaMatchMessage $message): void
    {
        $this->messages[(string) $message->getUuid()] = $message;
    }

    /** Once the flush is over, as AreaProposalMercureListener. */
    public function postFlush(): void
    {
        [$matches, $messages] = [$this->matches, $this->messages];
        $this->reset();

        foreach ($matches as $match) {
            $resource = $this->objectMapper->map($match, AreaMatchResource::class);
            $resource->myRole = null;
            $resource->unreadMessages = null;
            $this->publisher->publish($resource, $this->partyTopics($match));
        }

        foreach ($messages as $message) {
            $resource = $this->objectMapper->map($message, AreaMatchMessageResource::class);
            $resource->mine = null;
            $this->publisher->publish($resource, [
                \sprintf('/api/area_matches/%s/messages', $message->getMatch()->getUuid()),
                ...$this->partyTopics($message->getMatch()),
            ]);
        }
    }

    /**
     * @return list<string>
     */
    private function partyTopics(AreaMatch $match): array
    {
        $topics = [AreaMatchTopics::forPerson($match->getRequester())];
        if (null !== $owner = $match->getOwner()) {
            $topics[] = AreaMatchTopics::forPerson($owner);
        }

        return $topics;
    }

    public function reset(): void
    {
        $this->matches = [];
        $this->messages = [];
    }
}
