<?php

namespace Lychen\UtilZitadelBundle\Services;

use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class User
{
    public function __construct(private HttpClientInterface $client, private string $domain, private string $pat)
    {
    }

    /**
     * Whether there is a Zitadel to call: its domain and the machine user's PAT are both set.
     */
    public function isConfigured(): bool
    {
        return '' !== trim($this->domain) && '' !== trim($this->pat);
    }

    /**
     * @param array<string, mixed> $attributes
     *
     * @return array{userId: string}
     *
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function createHumanUser(array $attributes): array
    {
        return $this->request('POST', '/v2/users/human', $attributes);
    }

    /**
     * The user with this email, or null when there is none.
     *
     * @return array{userId: string, human?: array{profile?: array{givenName?: string, familyName?: string}}}|null
     *
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function findByEmail(string $email): ?array
    {
        $response = $this->request('POST', '/v2/users', [
            'queries' => [[
                'emailQuery' => [
                    'emailAddress' => $email,
                    'method' => 'TEXT_QUERY_METHOD_EQUALS',
                ],
            ]],
        ]);

        return $response['result'][0] ?? null;
    }

    /**
     * @param array<string, mixed> $attributes
     *
     * @return array<string, mixed>
     */
    public function addUserGrants(string $userId, string $projectId, array $attributes): array
    {
        return $this->request('POST', '/management/v1/users/'.$userId.'/grants', [...$attributes, 'projectId' => $projectId]);
    }

    /**
     * The user's grant on the project, or null when it has none.
     *
     * @return array{id: string, roleKeys?: list<string>}|null
     */
    public function findUserGrant(string $userId, string $projectId): ?array
    {
        $response = $this->request('POST', '/management/v1/users/grants/_search', [
            'queries' => [
                ['userIdQuery' => ['userId' => $userId]],
                ['projectIdQuery' => ['projectId' => $projectId]],
            ],
        ]);

        return $response['result'][0] ?? null;
    }

    /**
     * Replaces the roles of one of the user's grants.
     *
     * @param list<string> $roleKeys
     *
     * @return array<string, mixed>
     */
    public function updateUserGrant(string $userId, string $grantId, array $roleKeys): array
    {
        return $this->request('PUT', '/management/v1/users/'.$userId.'/grants/'.$grantId, ['roleKeys' => $roleKeys]);
    }

    /**
     * @param array<string, mixed> $json
     *
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, array $json): array
    {
        $response = $this->client->request($method, $this->domain.$path, [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$this->pat,
            ],
            'json' => $json,
        ]);

        return $response->toArray();
    }
}
