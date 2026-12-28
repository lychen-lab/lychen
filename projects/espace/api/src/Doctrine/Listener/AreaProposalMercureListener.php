<?php

namespace App\Doctrine\Listener;

use App\Api\Resource\AreaProposal\AreaProposal as AreaProposalResource;
use App\Entity\AreaProposal;
use App\Mercure\ResourceUpdatePublisher;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Pushes every change to an area proposal to the Mercure hub, once it is committed.
 *
 * Hooked on Doctrine rather than on the API processors so that any write is published:
 * the API's, but also those of fixtures, commands and — once they exist — the Temporal
 * activities that move a proposal through its workflow.
 *
 * The hub delivers a proposal's updates to every signed-in user, whereas the API only lets
 * everyone read the published ones (AreaVisibilityExtension). A published proposal goes whole;
 * of any other, only the `@id` does, and those who may read it ask the API for it.
 */
#[AsEntityListener(event: Events::postPersist, method: 'onWrite', entity: AreaProposal::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'onWrite', entity: AreaProposal::class)]
#[AsEntityListener(event: Events::postRemove, method: 'onRemove', entity: AreaProposal::class)]
#[AsDoctrineListener(event: Events::postFlush)]
final class AreaProposalMercureListener implements ResetInterface
{
    /** @var array<string, AreaProposal> written during the flush in progress, by UUID */
    private array $written = [];

    /** @var array<string, Uuid> removed during the flush in progress, by UUID */
    private array $removed = [];

    public function __construct(
        private readonly ResourceUpdatePublisher $publisher,
        private readonly ObjectMapperInterface $objectMapper,
    ) {
    }

    public function onWrite(AreaProposal $areaProposal): void
    {
        $this->written[(string) $areaProposal->getUuid()] = $areaProposal;
    }

    public function onRemove(AreaProposal $areaProposal): void
    {
        $uuid = $areaProposal->getUuid();
        unset($this->written[(string) $uuid]);
        $this->removed[(string) $uuid] = $uuid;
    }

    /**
     * The post* events above fire in the middle of the flush: the resource is mapped once the
     * flush is over, when all it writes can be read. That is not always after the commit, as the
     * flush may be nested in a wider transaction: the publisher waits for it.
     */
    public function postFlush(): void
    {
        [$written, $removed] = [$this->written, $this->removed];
        $this->reset();

        foreach ($written as $uuid => $areaProposal) {
            if (AreaProposalWorkflow::PLACE_PUBLISHED !== $areaProposal->getPlace()) {
                $this->publisher->publishIri(AreaProposalResource::class, ['uuid' => $uuid]);

                continue;
            }

            $resource = $this->objectMapper->map($areaProposal, AreaProposalResource::class);
            // For the proposer alone, whatever the place: they read it with a GET.
            $resource->rejectionReason = null;
            // Whose it is depends on who reads it: here, the user who made the change.
            $resource->mine = null;

            $this->publisher->publish($resource);
        }

        foreach ($removed as $uuid) {
            $this->publisher->publishIri(AreaProposalResource::class, ['uuid' => (string) $uuid]);
        }
    }

    public function reset(): void
    {
        $this->written = [];
        $this->removed = [];
    }
}
