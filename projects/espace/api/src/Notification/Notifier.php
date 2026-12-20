<?php

declare(strict_types=1);

namespace App\Notification;

use App\Entity\Person;

/**
 * Sends a person a notification, through one of the notification service's
 * workflows (Novu's, which hold its templates). Called from Temporal activities only
 * (docs/espace/architecture.md, Temporal conventions), never from the API.
 */
interface Notifier
{
    /**
     * @param string               $workflow      the notification workflow's identifier
     * @param array<string, mixed> $payload       what its templates show
     * @param string               $transactionId the same for a retry of the same
     *                                            notification, so that it is sent once
     */
    public function notify(Person $recipient, string $workflow, array $payload, string $transactionId): void;
}
