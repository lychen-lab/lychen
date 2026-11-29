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
 * Creates an inoculation and applies its log's `inoculate` transition: a log that is not
 * prepared is a 422, as any other invalid input (not the 409 of an exposed transition). The
 * persist processor's flush saves the inoculation, the log's new state and the `state_change`
 * entry MushroomLogWorkflowSubscriber persisted, together. It receives the entity, mapped from
 * the input.
 *
 * @implements ProcessorInterface<Inoculation, Inoculation>
 */
final readonly class InoculationPostProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<Inoculation, Inoculation> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        #[Autowire(service: 'state_machine.mushroom_log_lifecycle')]
        private WorkflowInterface $workflow,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Inoculation
    {
        $log = $data->getMushroomLog();
        if (!$this->workflow->can($log, MushroomLogWorkflow::TRANSITION_INOCULATE)) {
            throw new UnprocessableEntityHttpException('Only a prepared mushroom log can be inoculated.');
        }

        $this->workflow->apply($log, MushroomLogWorkflow::TRANSITION_INOCULATE);

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
