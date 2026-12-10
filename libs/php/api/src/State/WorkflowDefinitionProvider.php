<?php

namespace Lychen\Api\State;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Lychen\Api\Output\WorkflowDefinition;
use Lychen\Api\Output\WorkflowTransition;
use Symfony\Component\Workflow\Registry;
use Symfony\Component\Workflow\Transition;

/**
 * Exposes the places and transitions of the workflow of the entity behind an API resource.
 * They belong to the entity's class: no item is read. Each transition is given once, with
 * every place it leaves and leads to.
 *
 *     // After the plain #[Get], which IRIs are generated from.
 *     #[Get(
 *         uriTemplate: '/seed_lots/workflow',
 *         routePriority: 1,
 *         output: WorkflowDefinition::class,
 *         map: false,
 *         provider: WorkflowDefinitionProvider::class,
 *     )]
 *
 * - routePriority: 1: the route is matched before /seed_lots/{uuid}, declared first.
 *   (`priority` only orders the operations of the resource, not the routes.)
 * - map: false: the definition is not a mapped representation of the entity.
 * - options: `workflow` names the workflow, for an entity that supports several, as for
 *   WorkflowTransitionProcessor.
 *
 * @implements ProviderInterface<WorkflowDefinition>
 */
final readonly class WorkflowDefinitionProvider implements ProviderInterface
{
    public function __construct(private ?Registry $workflows)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): WorkflowDefinition
    {
        if (null === $this->workflows) {
            throw new \LogicException(\sprintf('%s needs Symfony workflows: configure at least one under framework.workflows.', self::class));
        }

        $stateOptions = $operation->getStateOptions();
        $entityClass = $stateOptions instanceof Options ? $stateOptions->getEntityClass() : null;
        if (null === $entityClass || !class_exists($entityClass)) {
            throw new \LogicException(\sprintf('The "%s" operation must name its entity: stateOptions: new Options(entityClass: ...) on its resource.', $operation->getName()));
        }

        // The registry finds a workflow by the class of a subject: an empty entity is enough.
        $subject = (new \ReflectionClass($entityClass))->newInstanceWithoutConstructor();
        $workflowName = $operation instanceof HttpOperation ? $operation->getOptions()['workflow'] ?? null : null;
        $definition = $this->workflows->get($subject, \is_string($workflowName) ? $workflowName : null)->getDefinition();

        // Symfony splits a state machine's transition into one per pair of from and to places.
        $transitions = [];
        foreach ($definition->getTransitions() as $transition) {
            $transitions[$transition->getName()][] = $transition;
        }

        return new WorkflowDefinition(
            places: array_values($definition->getPlaces()),
            transitions: array_values(array_map(self::merge(...), $transitions)),
        );
    }

    /**
     * @param non-empty-list<Transition> $transitions of the same name
     */
    private static function merge(array $transitions): WorkflowTransition
    {
        $froms = array_map(static fn (Transition $transition): array => $transition->getFroms(), $transitions);
        $tos = array_map(static fn (Transition $transition): array => $transition->getTos(), $transitions);

        return new WorkflowTransition(
            name: $transitions[0]->getName(),
            from: array_values(array_unique(array_merge(...$froms))),
            to: array_values(array_unique(array_merge(...$tos))),
        );
    }
}
