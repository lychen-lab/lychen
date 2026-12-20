<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal\Fixture;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Temporal\Activity\ActivityInterface;
use Temporal\Activity\ActivityMethod;

/** GreetingWorkflow's activity: a service of the container, which says in which environment it runs. */
#[ActivityInterface(prefix: 'Fixture.')]
final readonly class GreetingActivities
{
    public function __construct(
        #[Autowire('%kernel.environment%')]
        private string $environment,
    ) {
    }

    #[ActivityMethod]
    public function greet(string $id): string
    {
        return \sprintf('Hello %s from the %s worker', $id, $this->environment);
    }
}
