<?php

namespace App\Tests\Functional;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\Get;
use App\Entity\SeedLot;
use Lychen\Api\Output\WorkflowTransition;
use Lychen\Api\State\WorkflowDefinitionProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Workflow\Definition;
use Symfony\Component\Workflow\Registry;
use Symfony\Component\Workflow\StateMachine;
use Symfony\Component\Workflow\SupportStrategy\InstanceOfSupportStrategy;
use Symfony\Component\Workflow\Transition;

/**
 * What SeedLotWorkflow has no case of: a transition with several places, which Symfony splits
 * into one Transition per pair of from and to places.
 */
class WorkflowDefinitionProviderTest extends TestCase
{
    public function testATransitionIsGivenOnceWithEveryPlaceItLeavesAndLeadsTo(): void
    {
        $workflows = new Registry();
        $workflows->addWorkflow(
            new StateMachine(new Definition(['draft', 'review', 'published', 'refused', 'archived'], [
                new Transition('decide', 'review', 'published'),
                new Transition('archive', 'published', 'archived'),
                new Transition('submit', 'draft', 'review'),
                new Transition('decide', 'review', 'refused'),
                new Transition('archive', 'refused', 'archived'),
            ])),
            new InstanceOfSupportStrategy(SeedLot::class),
        );

        $definition = (new WorkflowDefinitionProvider($workflows))->provide(
            new Get(stateOptions: new Options(entityClass: SeedLot::class)),
        );

        self::assertEquals([
            new WorkflowTransition('decide', from: ['review'], to: ['published', 'refused']),
            new WorkflowTransition('archive', from: ['published', 'refused'], to: ['archived']),
            new WorkflowTransition('submit', from: ['draft'], to: ['review']),
        ], $definition->transitions);
    }
}
