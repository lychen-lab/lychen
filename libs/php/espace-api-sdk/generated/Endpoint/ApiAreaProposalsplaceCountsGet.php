<?php

namespace Lychen\EspaceApiSdk\Generated\Endpoint;

class ApiAreaProposalsplaceCountsGet extends \Lychen\EspaceApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\EspaceApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Counts the AreaProposals the user may see by workflow place, under the filters of the collection.
     * @param array{
     *    "mine"?: bool, //true: only the current user's own, whatever their place; false: all but theirs
     *    "activity"?: string|array, //Filter by activity code
     *    "city"?: string|array, //Filter by city (partial, case-insensitive)
     *    "areaType"?: string|array, //Filter by kind of space
     *    "surfaceToShare[gt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[gte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[ne]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[between]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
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
        return '/api/area_proposals/place_counts';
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
        $optionsResolver->setDefined(['mine', 'activity', 'city', 'areaType', 'surfaceToShare[gt]', 'surfaceToShare[gte]', 'surfaceToShare[lt]', 'surfaceToShare[lte]', 'surfaceToShare[ne]', 'surfaceToShare[between]', 'near', 'radius']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('mine', ['bool']);
        $optionsResolver->addAllowedTypes('activity', ['string', 'array']);
        $optionsResolver->addAllowedTypes('city', ['string', 'array']);
        $optionsResolver->addAllowedTypes('areaType', ['string', 'array']);
        $optionsResolver->addAllowedTypes('surfaceToShare[gt]', ['string']);
        $optionsResolver->addAllowedTypes('surfaceToShare[gte]', ['string']);
        $optionsResolver->addAllowedTypes('surfaceToShare[lt]', ['string']);
        $optionsResolver->addAllowedTypes('surfaceToShare[lte]', ['string']);
        $optionsResolver->addAllowedTypes('surfaceToShare[ne]', ['string']);
        $optionsResolver->addAllowedTypes('surfaceToShare[between]', ['string']);
        $optionsResolver->addAllowedTypes('near', ['string']);
        $optionsResolver->addAllowedTypes('radius', ['int']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['mine' => ['style' => 'form', 'explode' => true], 'activity' => ['style' => 'deepObject', 'explode' => true], 'city' => ['style' => 'deepObject', 'explode' => true], 'areaType' => ['style' => 'deepObject', 'explode' => true], 'surfaceToShare[gt]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[gte]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[lt]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[lte]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[ne]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[between]' => ['style' => 'form', 'explode' => false], 'near' => ['style' => 'form', 'explode' => true], 'radius' => ['style' => 'form', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsplaceCountsGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalCountsJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\AreaProposalCountsJsonld', 'json');
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsplaceCountsGetNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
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
        return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalCountsJsonld::class;
    }
}