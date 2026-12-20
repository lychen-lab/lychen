<?php

namespace Lychen\EspaceApiSdk\Generated\Endpoint;

class ApiAreaRequestsplaceCountsGet extends \Lychen\EspaceApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\EspaceApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Counts the AreaRequests the user may see by workflow place, under the filters of the collection.
     * @param array{
     *    "mine"?: bool, //true: only the current user's own, whatever their place; false: all but theirs
     *    "activity"?: string|array, //Filter by activity code
     *    "city"?: string|array, //Filter by city (partial, case-insensitive)
     *    "near"?: string, //latitude,longitude: only the listings within radius km of this point, each with its distance
     *    "radius"?: int, //The radius of near, in km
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
        return '/api/area_requests/place_counts';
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
        $optionsResolver->setDefined(['mine', 'activity', 'city', 'near', 'radius']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('mine', ['bool']);
        $optionsResolver->addAllowedTypes('activity', ['string', 'array']);
        $optionsResolver->addAllowedTypes('city', ['string', 'array']);
        $optionsResolver->addAllowedTypes('near', ['string']);
        $optionsResolver->addAllowedTypes('radius', ['int']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['mine' => ['style' => 'form', 'explode' => true], 'activity' => ['style' => 'deepObject', 'explode' => true], 'city' => ['style' => 'deepObject', 'explode' => true], 'near' => ['style' => 'form', 'explode' => true], 'radius' => ['style' => 'form', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsplaceCountsGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestCountsJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\AreaRequestCountsJsonld', 'json');
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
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
        return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestCountsJsonld::class;
    }
}