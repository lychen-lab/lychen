<?php

namespace Lychen\MykoApiSdk\Generated\Endpoint;

class ApiJournalEntriesUuidGet extends \Lychen\MykoApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\MykoApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $uuid;
    protected $accept;
    /**
     * Retrieves a JournalEntry resource.
     * @param string $uuid JournalEntry identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(string $uuid, array $accept = [])
    {
        $this->uuid = $uuid;
        $this->accept = $accept;
    }
    use \Lychen\MykoApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{uuid}'], [rawurlencode($this->uuid)], '/api/journal_entries/{uuid}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/ld+json, application/problem+json, application/json'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\JournalEntryJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\JournalEntryJsonld', 'json');
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        throw new \Lychen\MykoApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['apiKey']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return \Lychen\MykoApiSdk\Generated\Model\JournalEntryJsonld::class;
    }
}