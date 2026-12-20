<?php

declare(strict_types=1);

namespace App\Temporal;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * The API's TemporalClient, over Temporal's HTTP API (`temporal.client`, at
 * TEMPORAL_HTTP_URL): the API's images have no grpc extension, which the SDK's own
 * client needs (see the Dockerfile). Its arguments go in the API's shorthand, a JSON
 * array that Temporal stores as json/plain payloads, the ones the PHP SDK reads.
 */
final readonly class HttpTemporalClient implements TemporalClient
{
    public function __construct(
        #[Autowire(service: 'temporal.client')]
        private HttpClientInterface $client,
        #[Autowire('%env(TEMPORAL_NAMESPACE)%')]
        private string $namespace,
        #[Autowire('%env(TEMPORAL_TASK_QUEUE)%')]
        private string $taskQueue,
    ) {
    }

    public function start(string $type, string $workflowId, string ...$ids): void
    {
        // USE_EXISTING: a workflow of that id that is running answers as if it had just
        // started, so a retry starts nothing more.
        $this->post($this->workflowPath($workflowId), [
            'workflowType' => ['name' => $type],
            'taskQueue' => ['name' => $this->taskQueue],
            'input' => array_values($ids),
            'workflowIdConflictPolicy' => 'WORKFLOW_ID_CONFLICT_POLICY_USE_EXISTING',
        ], $workflowId);
    }

    public function signal(string $workflowId, string $signal, string ...$ids): void
    {
        $this->post($this->workflowPath($workflowId).'/signal/'.rawurlencode($signal), [
            'input' => array_values($ids),
        ], $workflowId);
    }

    public function signalWithStart(string $type, string $workflowId, string $signal, string ...$ids): void
    {
        $this->post($this->workflowPath($workflowId).'/signal-with-start/'.rawurlencode($signal), [
            'workflowType' => ['name' => $type],
            'taskQueue' => ['name' => $this->taskQueue],
            'input' => array_values($ids),
            'workflowIdConflictPolicy' => 'WORKFLOW_ID_CONFLICT_POLICY_USE_EXISTING',
        ], $workflowId);
    }

    private function workflowPath(string $workflowId): string
    {
        // The HTTP API routes on the path: a `/`, even encoded, makes it a 404.
        if (str_contains($workflowId, '/')) {
            throw new \InvalidArgumentException(\sprintf('A workflow id has no "/": "%s".', $workflowId));
        }

        return 'api/v1/namespaces/'.rawurlencode($this->namespace).'/workflows/'.rawurlencode($workflowId);
    }

    /** @param array<string, mixed> $body */
    private function post(string $path, array $body, string $workflowId): void
    {
        try {
            $response = $this->client->request('POST', $path, ['json' => $body]);
            $status = $response->getStatusCode();
            if (404 === $status) {
                throw new WorkflowNotFound(\sprintf('No running workflow "%s".', $workflowId));
            }
            if ($status >= 300) {
                throw new TemporalUnavailable(\sprintf('Temporal answered %d to POST %s: %s', $status, $path, $response->getContent(false)));
            }
        } catch (ExceptionInterface $exception) {
            throw new TemporalUnavailable(\sprintf('Temporal did not answer POST %s: %s', $path, $exception->getMessage()), previous: $exception);
        }
    }
}
