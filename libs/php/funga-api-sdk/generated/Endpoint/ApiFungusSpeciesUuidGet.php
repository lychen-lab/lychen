<?php

namespace Lychen\FungaApiSdk\Generated\Endpoint;

class ApiFungusSpeciesUuidGet extends \Lychen\FungaApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\FungaApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $uuid;
    protected $accept;
    /**
     * Retrieves a FungusSpecies resource.
     * @param string $uuid FungusSpecies identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(string $uuid, array $accept = [])
    {
        $this->uuid = $uuid;
        $this->accept = $accept;
    }
    use \Lychen\FungaApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{uuid}'], [rawurlencode($this->uuid)], '/api/fungus_species/{uuid}');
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
     * @throws \Lychen\FungaApiSdk\Generated\Exception\ApiFungusSpeciesUuidGetNotFoundException
     * @throws \Lychen\FungaApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld', 'json');
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\FungaApiSdk\Generated\Exception\ApiFungusSpeciesUuidGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\FungaApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\FungaApiSdk\Generated\Exception\ApiFungusSpeciesUuidGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\FungaApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\FungaApiSdk\Generated\Exception\ApiFungusSpeciesUuidGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\FungaApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        throw new \Lychen\FungaApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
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
        return \Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class;
    }
}