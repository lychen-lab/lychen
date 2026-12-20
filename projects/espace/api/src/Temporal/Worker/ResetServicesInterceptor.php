<?php

declare(strict_types=1);

namespace App\Temporal\Worker;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Service\ResetInterface;
use Temporal\Interceptor\ActivityInbound\ActivityInput;
use Temporal\Interceptor\ActivityInboundInterceptor;

/**
 * Resets the container's services after each activity, as FrankenPHP's worker mode
 * does after each request: the worker lives for many activities, and the next one
 * reads PostgreSQL afresh, never Doctrine's entities from the last.
 */
final readonly class ResetServicesInterceptor implements ActivityInboundInterceptor
{
    public function __construct(
        #[Autowire(service: 'services_resetter')]
        private ResetInterface $resetter,
    ) {
    }

    public function handleActivityInbound(ActivityInput $input, callable $next): mixed
    {
        try {
            return $next($input);
        } finally {
            $this->resetter->reset();
        }
    }
}
