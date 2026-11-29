<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Inoculation;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Workflow\WorkflowInterface;

/**
 * Deletes an inoculation and applies its log's `cancel_inoculation` transition, back to
 * prepared. A log that is no longer incubating (fruiting, retired) keeps its inoculation: 422,
 * as for the creation. The remove processor's flush saves the deletion, the log's new state and
 * the `state_change` entry together. The operation is `map: false`, so it receives the entity.
 *
 * @implements ProcessorInterface<Inoculation, void>
 */
final readonly class InoculationDeleteProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<Inoculation, void> $removeProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.remove_processor')]
        private ProcessorInterface $removeProcessor,
        #[Autowire(service: 'state_machine.mushroom_log_lifecycle')]
        private WorkflowInterface $workflow,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): void
    {
        $log = $data->getMushroomLog();
        if (!$this->workflow->can($log, MushroomLogWorkflow::TRANSITION_CANCEL_INOCULATION)) {
            throw new UnprocessableEntityHttpException('Only the inoculation of an incubating mushroom log can be deleted.');
        }

        $this->workflow->apply($log, MushroomLogWorkflow::TRANSITION_CANCEL_INOCULATION);
        $log->setInoculation(null);

        $this->removeProcessor->process($data, $operation, $uriVariables, $context);
    }
}
