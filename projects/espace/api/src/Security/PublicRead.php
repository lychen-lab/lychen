<?php

namespace App\Security;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;

/**
 * What anyone may read without signing in, under /api/public/ (security.php opens it to
 * anonymous reads, nelmio_cors.php to the public site): each address may send so many requests
 * a minute (the `public_read` limiter, rate_limiter.php), and a request that has a response's
 * ETag already gets a 304 without its body.
 */
final readonly class PublicRead implements EventSubscriberInterface
{
    public const string ROUTE_PREFIX = '/public';
    public const string PATH_PREFIX = '/api'.self::ROUTE_PREFIX.'/';

    /** Short, as a listing may be published or withdrawn any time: then revalidated with its ETag. */
    public const array CACHE_HEADERS = ['public' => true, 'max_age' => 60, 'shared_max_age' => 60];

    public function __construct(
        #[Autowire(service: 'limiter.public_read')]
        private RateLimiterFactoryInterface $limiter,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            // Before routing and the firewall: a refused request costs nothing more.
            KernelEvents::REQUEST => ['limit', 64],
            KernelEvents::RESPONSE => 'answerNotModified',
        ];
    }

    public function limit(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if (!$event->isMainRequest() || !self::isPublic($request)) {
            return;
        }

        $limit = $this->limiter->create($request->getClientIp() ?? 'unknown')->consume();
        if (!$limit->isAccepted()) {
            throw new TooManyRequestsHttpException(max(1, $limit->getRetryAfter()->getTimestamp() - time()), 'Too many requests: retry later.');
        }
    }

    public function answerNotModified(ResponseEvent $event): void
    {
        $request = $event->getRequest();
        if ($event->isMainRequest() && self::isPublic($request)) {
            $event->getResponse()->isNotModified($request);
        }
    }

    /** Decoded, as the router and the firewall read it: `/api/public%2Farea_proposals` is public too. */
    private static function isPublic(Request $request): bool
    {
        return str_starts_with(rawurldecode($request->getPathInfo()), self::PATH_PREFIX);
    }
}
