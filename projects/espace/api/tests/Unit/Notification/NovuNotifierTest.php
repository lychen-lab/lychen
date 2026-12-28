<?php

declare(strict_types=1);

namespace App\Tests\Unit\Notification;

use App\Entity\Person;
use App\Notification\NovuNotifier;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class NovuNotifierTest extends TestCase
{
    public function testItTriggersTheWorkflowForThePersonsZitadelId(): void
    {
        $response = new MockResponse('{"data":{"acknowledged":true,"status":"processed","transactionId":"t"}}', ['http_code' => 201]);
        $notifier = $this->notifier($response);

        $notifier->notify($this->person(), 'area-proposal-approved', ['proposalTitle' => 'Verger'], 'area-proposal/0193/approved');

        self::assertSame('https://novu.example/v1/events/trigger', $response->getRequestUrl());
        self::assertContains('Authorization: ApiKey secret', $response->getRequestOptions()['headers']);
        self::assertSame([
            'name' => 'area-proposal-approved',
            'to' => ['subscriberId' => 'zitadel-42', 'email' => 'alice@example.org', 'firstName' => 'Alice'],
            'payload' => ['proposalTitle' => 'Verger'],
            'transactionId' => 'area-proposal/0193/approved',
        ], json_decode($response->getRequestOptions()['body'], true));
    }

    public function testATransactionNovuAlreadyHasCountsAsSent(): void
    {
        $notifier = $this->notifier(new MockResponse('{}', ['http_code' => 409]));

        $notifier->notify($this->person(), 'area-proposal-approved', [], 'area-proposal/0193/approved');

        self::addToAssertionCount(1);
    }

    public function testAnErrorFailsTheActivityThatRetriesIt(): void
    {
        $notifier = $this->notifier(new MockResponse('{}', ['http_code' => 500]));

        $this->expectException(\RuntimeException::class);
        $notifier->notify($this->person(), 'area-proposal-approved', [], 'area-proposal/0193/approved');
    }

    /**
     * The message goes to Temporal's history, where no personal data belongs. Novu answers a
     * payload its workflow refuses with the payload itself.
     */
    public function testAnErrorSaysNothingOfThePayload(): void
    {
        $body = json_encode([
            'statusCode' => 400,
            'message' => 'Payload validation failed',
            'errors' => [['field' => 'x', 'message' => 'missing', 'value' => ['introduction' => 'Bonjour, moi c\'est Alice']]],
        ], \JSON_THROW_ON_ERROR);
        $notifier = $this->notifier(new MockResponse($body, ['http_code' => 400]));

        try {
            $notifier->notify($this->person(), 'area-match-requested', ['introduction' => 'Bonjour, moi c\'est Alice'], 't');
            self::fail('An exception was expected.');
        } catch (\RuntimeException $exception) {
            self::assertStringContainsString('400', $exception->getMessage());
            self::assertStringContainsString('area-match-requested', $exception->getMessage());
            self::assertStringContainsString('Payload validation failed', $exception->getMessage());
            self::assertStringNotContainsString('Alice', $exception->getMessage());
        }
    }

    /** Novu answers 201 as well when it sends nothing, for a workflow that is off or has no step. */
    #[TestWith(['{"data":{"acknowledged":true,"status":"trigger_not_active"}}', 'trigger_not_active'])]
    #[TestWith(['{"data":{"acknowledged":true,"status":"no_workflow_steps_defined"}}', 'no_workflow_steps_defined'])]
    #[TestWith(['<html></html>', 'unknown'])]
    public function testATriggerNovuDoesNotProcessIsNoNotification(string $body, string $status): void
    {
        $notifier = $this->notifier(new MockResponse($body, ['http_code' => 201]));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage($status);
        $notifier->notify($this->person(), 'area-proposal-approved', [], 't');
    }

    /** In production, a key forgotten is an error that Temporal retries, never a notification lost. */
    public function testProductionNeedsAKey(): void
    {
        $client = new MockHttpClient(static fn (): never => throw new \LogicException('No request expected.'));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('NOVU_API_KEY');
        new NovuNotifier($client, '', new NullLogger(), 'prod')->notify($this->person(), 'area-proposal-approved', [], 't');
    }

    public function testWithoutAKeyNothingIsSent(): void
    {
        $client = new MockHttpClient(static fn (): never => throw new \LogicException('No request expected.'));

        new NovuNotifier($client, '', new NullLogger(), 'dev')->notify($this->person(), 'area-proposal-approved', [], 'area-proposal/0193/approved');

        self::assertSame(0, $client->getRequestsCount());
    }

    private function notifier(MockResponse $response): NovuNotifier
    {
        return new NovuNotifier(new MockHttpClient($response, 'https://novu.example/'), 'secret', new NullLogger(), 'prod');
    }

    private function person(): Person
    {
        $person = new Person();
        $person->setAuthId('zitadel-42');
        $person->setEmail('alice@example.org');
        $person->setGivenName('Alice');

        return $person;
    }
}
