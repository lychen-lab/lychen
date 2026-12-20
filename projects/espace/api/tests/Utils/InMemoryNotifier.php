<?php

declare(strict_types=1);

namespace App\Tests\Utils;

use App\Entity\Person;
use App\Notification\Notifier;
use Symfony\Contracts\Service\ResetInterface;

/** The notifications of the tests, kept in memory: what an activity sent, once per transaction. */
final class InMemoryNotifier implements Notifier, ResetInterface
{
    /** @var array<string, array{recipient: ?string, workflow: string, payload: array<string, mixed>}> */
    private array $sent = [];

    public function notify(Person $recipient, string $workflow, array $payload, string $transactionId): void
    {
        $this->sent[$transactionId] ??= ['recipient' => $recipient->getAuthId(), 'workflow' => $workflow, 'payload' => $payload];
    }

    /** @return array<string, array{recipient: ?string, workflow: string, payload: array<string, mixed>}> */
    public function sent(): array
    {
        return $this->sent;
    }

    public function reset(): void
    {
        $this->sent = [];
    }
}
