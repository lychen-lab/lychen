<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Harvest;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Workflow\WorkflowInterface;

/**
 * Creates a harvest. A prepared or retired log cannot be harvested (422, as any other invalid
 * input); the first harvest of an incubating log applies its `start_fruiting` transition. The
 * persist processor's flush saves the harvest, the log's new state and the `state_change` entry
 * MushroomLogWorkflowSubscriber persisted, together. It receives the entity, mapped from the
 * input.
 *
 * @implements ProcessorInterface<Harvest, Harvest>
 */
final readonly class HarvestPostProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<Harvest, Harvest> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        #[Autowire(service: 'state_machine.mushroom_log_lifecycle')]
        private WorkflowInterface $workflow,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Harvest
    {
        $log = $data->getMushroomLog();
        if (\in_array($log->getState(), [MushroomLogWorkflow::PLACE_PREPARED, MushroomLogWorkflow::PLACE_RETIRED], true)) {
            throw new UnprocessableEntityHttpException('A prepared or retired mushroom log cannot be harvested.');
        }

        if ($this->workflow->can($log, MushroomLogWorkflow::TRANSITION_START_FRUITING)) {
            $this->workflow->apply($log, MushroomLogWorkflow::TRANSITION_START_FRUITING);
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
