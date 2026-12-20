<?php

namespace Lychen\EspaceApiSdk\Generated\Endpoint;

class ApiAreaMatchesplaceCountsGet extends \Lychen\EspaceApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\EspaceApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Counts the user's AreaMatches by workflow place, under the role filter of the collection.
     * @param array{
     *    "role"?: string, //owner: the contacts the user received, on their proposals; requester: those they asked for
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(array $queryParameters = [], array $accept = [])
    {
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    use \Lychen\EspaceApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/api/area_matches/place_counts';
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
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['role']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('role', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['role' => ['style' => 'form', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesplaceCountsGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchCountsJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\AreaMatchCountsJsonld', 'json');
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        throw new \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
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
        return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchCountsJsonld::class;
    }
}