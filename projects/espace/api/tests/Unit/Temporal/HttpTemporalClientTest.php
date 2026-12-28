<?php

declare(strict_types=1);

namespace App\Tests\Unit\Temporal;

use App\Temporal\HttpTemporalClient;
use App\Temporal\TemporalUnavailable;
use App\Temporal\WorkflowNotFound;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class HttpTemporalClientTest extends TestCase
{
    public function testItStartsAWorkflowWithItsIdsOnTheTaskQueue(): void
    {
        $response = new MockResponse('{"runId":"r","started":true}');
        $this->client($response)->start('ValidationAreaProposalWorkflow', 'area-proposal-0193', '0193');

        self::assertSame('POST', $response->getRequestMethod());
        self::assertSame('http://temporal:7243/api/v1/namespaces/espace-ns/workflows/area-proposal-0193', $response->getRequestUrl());
        self::assertSame([
            'workflowType' => ['name' => 'ValidationAreaProposalWorkflow'],
            'taskQueue' => ['name' => 'espace'],
            'input' => ['0193'],
            'workflowIdConflictPolicy' => 'WORKFLOW_ID_CONFLICT_POLICY_USE_EXISTING',
        ], json_decode($response->getRequestOptions()['body'], true));
    }

    public function testItSignalsAWorkflowWithItsIds(): void
    {
        $response = new MockResponse('{}');
        $this->client($response)->signal('matching-01', 'areaProposalApproved', '0193');

        self::assertSame('http://temporal:7243/api/v1/namespaces/espace-ns/workflows/matching-01/signal/areaProposalApproved', $response->getRequestUrl());
        self::assertSame(['input' => ['0193']], json_decode($response->getRequestOptions()['body'], true));
    }

    public function testItSignalsAWorkflowStartingItIfNoneRuns(): void
    {
        $response = new MockResponse('{}');
        $this->client($response)->signalWithStart('ValidationAreaProposalWorkflow', 'area-proposal-validation-0193', 'decided', '0193');

        self::assertSame('http://temporal:7243/api/v1/namespaces/espace-ns/workflows/area-proposal-validation-0193/signal-with-start/decided', $response->getRequestUrl());
        self::assertSame([
            'workflowType' => ['name' => 'ValidationAreaProposalWorkflow'],
            'taskQueue' => ['name' => 'espace'],
            'input' => ['0193'],
            'workflowIdConflictPolicy' => 'WORKFLOW_ID_CONFLICT_POLICY_USE_EXISTING',
        ], json_decode($response->getRequestOptions()['body'], true));
    }

    public function testASignalToNoRunningWorkflowSaysSo(): void
    {
        $this->expectException(WorkflowNotFound::class);

        $this->client(new MockResponse('{"code":5}', ['http_code' => 404]))->signal('matching-01', 'areaProposalApproved', '0193');
    }

    public function testAWorkflowIdHasNoSlash(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->client(new MockResponse('{}'))->start('MatchingWorkflow', 'matching/01', '01');
    }

    public function testAnotherAnswerOrNoneMeansTemporalIsUnavailable(): void
    {
        // A start needs no workflow: a 404 is a namespace, or a route, that does not exist.
        foreach ([new MockResponse('{"code":5}', ['http_code' => 404]), new MockResponse('{"code":14}', ['http_code' => 503]), new MockResponse('', ['error' => 'Connection refused'])] as $response) {
            try {
                $this->client($response)->start('MatchingWorkflow', 'matching-01', '01');
                self::fail('TemporalUnavailable expected.');
            } catch (TemporalUnavailable) {
                self::addToAssertionCount(1);
            }
        }
    }

    public function testASignalWithStartNeedsNoRunningWorkflowEither(): void
    {
        $this->expectException(TemporalUnavailable::class);

        $this->client(new MockResponse('{"code":5}', ['http_code' => 404]))->signalWithStart('MatchingWorkflow', 'matching-01', 'decided', '01');
    }

    private function client(MockResponse $response): HttpTemporalClient
    {
        return new HttpTemporalClient(new MockHttpClient($response, 'http://temporal:7243/'), 'espace-ns', 'espace');
    }
}
