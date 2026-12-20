<?php

declare(strict_types=1);

namespace App\Tests\Unit\Notification;

use App\Entity\Person;
use App\Notification\NovuNotifier;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class NovuNotifierTest extends TestCase
{
    public function testItTriggersTheWorkflowForThePersonsZitadelId(): void
    {
        $response = new MockResponse('{"data":{"acknowledged":true}}', ['http_code' => 201]);
        $notifier = new NovuNotifier(new MockHttpClient($response, 'https://novu.example/'), 'secret', new NullLogger());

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
        $notifier = new NovuNotifier(new MockHttpClient(new MockResponse('{}', ['http_code' => 409])), 'secret', new NullLogger());

        $notifier->notify($this->person(), 'area-proposal-approved', [], 'area-proposal/0193/approved');

        self::addToAssertionCount(1);
    }

    public function testAnErrorFailsTheActivityThatRetriesIt(): void
    {
        $notifier = new NovuNotifier(new MockHttpClient(new MockResponse('{}', ['http_code' => 500])), 'secret', new NullLogger());

        $this->expectException(\RuntimeException::class);
        $notifier->notify($this->person(), 'area-proposal-approved', [], 'area-proposal/0193/approved');
    }

    public function testWithoutAKeyNothingIsSent(): void
    {
        $client = new MockHttpClient(static fn (): never => throw new \LogicException('No request expected.'));

        (new NovuNotifier($client, '', new NullLogger()))->notify($this->person(), 'area-proposal-approved', [], 'area-proposal/0193/approved');

        self::assertSame(0, $client->getRequestsCount());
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
