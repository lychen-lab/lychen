<?php

namespace App\Api\State;

use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\AreaListingInterface;
use App\Entity\GeolocatedInterface;
use App\Geocoding\Geocoder;
use App\Workflow\AreaLifecycle;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Doctrine\ORM\EntityManagerInterface;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

/**
 * Before a listing is submitted to moderation, a last attempt at the coordinates its postal code
 * has not given yet: the geocoder may have failed when it was saved, and its content no longer
 * changes afterwards. Still not found, it is submitted without.
 *
 * It decorates the processor of every transition, rather than being the submissions' own: the
 * `@id` of the answer depends on that class (WorkflowTransitionContextBuilder). The geocoder is
 * asked, and its answer saved, before the transition, whose transaction must not wait for an
 * HTTP answer, and which reads the listing again.
 *
 * @implements ProcessorInterface<object, object>
 */
#[AsDecorator(WorkflowTransitionProcessor::class)]
final readonly class GeolocateBeforeSubmitProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<object, object> $transitionProcessor
     */
    public function __construct(
        private ProcessorInterface $transitionProcessor,
        private Geocoder $geocoder,
        private AreaLifecycle $lifecycle,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): object
    {
        $transition = $operation instanceof HttpOperation ? $operation->getOptions()['transition'] ?? null : null;
        // Both workflows name this transition alike.
        if (AreaProposalWorkflow::TRANSITION_SUBMIT === $transition
            && $data instanceof AreaListingInterface && $data instanceof GeolocatedInterface
            && $this->lifecycle->isEditable($data)) {
            $this->locate($data);
        }

        return $this->transitionProcessor->process($data, $operation, $uriVariables, $context);
    }

    private function locate(GeolocatedInterface $listing): void
    {
        $postalCode = $listing->getPostalCode();
        if (null === $postalCode || null !== $listing->getLatitude()) {
            return;
        }

        $coordinates = $this->geocoder->geocode($postalCode, $listing->getCity());
        if (null !== $coordinates) {
            $listing->setCoordinates($coordinates->latitude, $coordinates->longitude);
            $this->entityManager->flush();
        }
    }
}
