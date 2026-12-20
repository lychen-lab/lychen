<?php

declare(strict_types=1);

namespace App\Temporal\Worker;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Contracts\Service\ServiceProviderInterface;
use Temporal\Interceptor\SimplePipelineProvider;
use Temporal\Worker\WorkerFactoryInterface;

/**
 * The Temporal worker that bin/worker.php runs under RoadRunner (.rr.yml): espace's
 * workflows and activities on its task queue. A class with Temporal's
 * #[WorkflowInterface] or #[ActivityInterface] is one of them (Kernel::build()): the
 * workflows by their class, which the SDK instantiates for each run, the activities
 * as the container's services.
 */
final readonly class TemporalWorker
{
    /**
     * @param ServiceProviderInterface<object> $workflows
     * @param iterable<object>                 $activities
     */
    public function __construct(
        private WorkerFactoryInterface $factory,
        #[AutowireLocator(\App\Kernel::TEMPORAL_WORKFLOW_TAG)]
        private ServiceProviderInterface $workflows,
        #[AutowireIterator(\App\Kernel::TEMPORAL_ACTIVITY_TAG)]
        private iterable $activities,
        private ResetServicesInterceptor $resetServices,
        #[Autowire('%env(TEMPORAL_TASK_QUEUE)%')]
        private string $taskQueue,
    ) {
    }

    public function run(): void
    {
        $worker = $this->factory->newWorker(
            $this->taskQueue,
            interceptorProvider: new SimplePipelineProvider([$this->resetServices]),
        );

        $worker->registerWorkflowTypes(...array_values($this->workflows->getProvidedServices()));
        foreach ($this->activities as $activity) {
            $worker->registerActivity($activity::class, static fn (): object => $activity);
        }

        $this->factory->run();
    }
}
