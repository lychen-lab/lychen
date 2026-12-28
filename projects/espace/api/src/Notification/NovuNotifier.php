<?php

declare(strict_types=1);

namespace App\Notification;

use App\Entity\Person;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Notifies through Novu (`novu.client`, at NOVU_API_URL, with NOVU_API_KEY): a
 * trigger of the workflow, to the subscriber that is the person's Zitadel id, whom
 * Novu creates or updates from the names and email sent along. Without a key (a
 * local stack, TODO: the shared DEV instance's), it only logs the notification;
 * production, where nobody would read that, fails until it has one.
 *
 * Its exceptions fail an activity: Temporal keeps their message in its history, so they
 * never carry the payload, nor the errors of Novu that quote it.
 */
final readonly class NovuNotifier implements Notifier
{
    public function __construct(
        #[Autowire(service: 'novu.client')]
        private HttpClientInterface $client,
        #[Autowire('%env(NOVU_API_KEY)%')]
        private string $apiKey,
        private LoggerInterface $logger,
        #[Autowire('%kernel.environment%')]
        private string $environment,
    ) {
    }

    public function notify(Person $recipient, string $workflow, array $payload, string $transactionId): void
    {
        $subscriberId = $recipient->getAuthId();
        if (null === $subscriberId) {
            throw new \LogicException('A person without a Zitadel id cannot be notified.');
        }

        if ('' === $this->apiKey) {
            if ('prod' === $this->environment) {
                throw new \RuntimeException(\sprintf('NOVU_API_KEY is not set: the notification "%s" cannot be sent.', $workflow));
            }

            $this->logger->info('Novu is not configured: notification "{workflow}" to {subscriber} not sent.', [
                'workflow' => $workflow,
                'subscriber' => $subscriberId,
                'transactionId' => $transactionId,
            ]);

            return;
        }

        $response = $this->client->request('POST', 'v1/events/trigger', [
            'headers' => ['Authorization' => 'ApiKey '.$this->apiKey],
            'json' => [
                'name' => $workflow,
                'to' => array_filter([
                    'subscriberId' => $subscriberId,
                    'email' => $recipient->getEmail(),
                    'firstName' => $recipient->getGivenName(),
                    'lastName' => $recipient->getFamilyName(),
                ], static fn (?string $value): bool => null !== $value),
                'payload' => $payload,
                'transactionId' => $transactionId,
            ],
        ]);

        // Novu ignores a transactionId it already has (a retry of a notification it took):
        // a 409 for it counts as sent too.
        $status = $response->getStatusCode();
        if (409 === $status) {
            return;
        }

        $answer = json_decode($response->getContent(false), true);
        if ($status >= 300) {
            $message = \is_array($answer) && \is_string($answer['message'] ?? null) ? $answer['message'] : 'no message';
            throw new \RuntimeException(\sprintf('Novu answered %d to the trigger of "%s": %s', $status, $workflow, $message));
        }

        // It also acknowledges a trigger it does nothing with: a workflow that is off, or has no step.
        $outcome = \is_array($answer) && \is_string($answer['data']['status'] ?? null) ? $answer['data']['status'] : 'unknown';
        if ('processed' !== $outcome) {
            throw new \RuntimeException(\sprintf('Novu took the trigger of "%s" but did not process it: %s.', $workflow, $outcome));
        }
    }
}
