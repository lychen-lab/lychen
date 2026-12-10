<?php

namespace Lychen\Api\State;

use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Lychen\Api\Output\WorkflowDiagram;
use Symfony\Component\Workflow\Debug\TraceableWorkflow;
use Symfony\Component\Workflow\Dumper\MermaidDumper;
use Symfony\Component\Workflow\Registry;
use Symfony\Component\Workflow\StateMachine;

/**
 * Serves the `/workflow_mermaid` operation of a resource: the Mermaid diagram of the
 * workflow its entity goes through, with the current places outlined.
 *
 *     #[Get(
 *         uriTemplate: '/seed_lots/{uuid}/workflow_mermaid',
 *         output: WorkflowDiagram::class,
 *         provider: WorkflowDiagramProvider::class,
 *         map: false,
 *     )]
 *
 * - The entity is loaded like the resource's own Get does (Doctrine's item provider), so
 *   the API's query extensions apply: what the user may not read answers 404.
 * - The diagram is Symfony's MermaidDumper, the one behind the profiler's Workflow panel
 *   and `workflow:dump`, given the entity's marking.
 * - map: false: the diagram is not a mapped representation of the entity.
 * - options: `workflow` names the workflow, for an entity that supports several.
 * - Declare it after the resource's plain Get, which IRIs are generated from.
 *
 * @implements ProviderInterface<WorkflowDiagram>
 */
final readonly class WorkflowDiagramProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<object> $itemProvider
     */
    public function __construct(
        private ProviderInterface $itemProvider,
        private ?Registry $workflows,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?WorkflowDiagram
    {
        if (null === $this->workflows) {
            throw new \LogicException(\sprintf('%s needs Symfony workflows: configure at least one under framework.workflows.', self::class));
        }

        $subject = $this->itemProvider->provide($operation, $uriVariables, $context);
        if (!\is_object($subject)) {
            return null;
        }

        $options = $operation instanceof HttpOperation ? $operation->getOptions() ?? [] : [];
        $workflowName = $options['workflow'] ?? null;
        $workflow = $this->workflows->get($subject, \is_string($workflowName) ? $workflowName : null);

        // Same choice as `workflow:dump`: a state machine labels its arrows with the
        // transitions, a workflow draws them as nodes. In debug, the registry hands out
        // the profiler's TraceableWorkflow, which hides the actual type.
        $definedWorkflow = $workflow instanceof TraceableWorkflow ? $workflow->getInner() : $workflow;
        $dumper = new MermaidDumper($definedWorkflow instanceof StateMachine
            ? MermaidDumper::TRANSITION_TYPE_STATEMACHINE
            : MermaidDumper::TRANSITION_TYPE_WORKFLOW);

        return new WorkflowDiagram(
            name: $workflow->getName(),
            mermaid: $dumper->dump($workflow->getDefinition(), $workflow->getMarking($subject)),
        );
    }
}
