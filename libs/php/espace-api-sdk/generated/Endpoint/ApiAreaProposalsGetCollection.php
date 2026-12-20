<?php

namespace Lychen\EspaceApiSdk\Generated\Endpoint;

class ApiAreaProposalsGetCollection extends \Lychen\EspaceApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\EspaceApiSdk\Generated\Runtime\Client\Endpoint
{
    /**
     * Retrieves the collection of AreaProposal resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "place"?: string|array, //Filter by workflow place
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
     *    "order[createdAt]"?: string, //AreaProposal order[createdAt]
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    use \Lychen\EspaceApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/api/area_proposals';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/ld+json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['page', 'itemsPerPage', 'pagination', 'place', 'mine', 'activity', 'city', 'areaType', 'surfaceToShare[gt]', 'surfaceToShare[gte]', 'surfaceToShare[lt]', 'surfaceToShare[lte]', 'surfaceToShare[ne]', 'surfaceToShare[between]', 'near', 'radius', 'order[createdAt]']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('itemsPerPage', ['int']);
        $optionsResolver->addAllowedTypes('pagination', ['bool']);
        $optionsResolver->addAllowedTypes('place', ['string', 'array']);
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
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['page' => ['style' => 'form', 'explode' => true], 'itemsPerPage' => ['style' => 'form', 'explode' => true], 'pagination' => ['style' => 'form', 'explode' => true], 'place' => ['style' => 'deepObject', 'explode' => true], 'mine' => ['style' => 'form', 'explode' => true], 'activity' => ['style' => 'deepObject', 'explode' => true], 'city' => ['style' => 'deepObject', 'explode' => true], 'areaType' => ['style' => 'deepObject', 'explode' => true], 'surfaceToShare[gt]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[gte]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[lt]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[lte]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[ne]' => ['style' => 'form', 'explode' => false], 'surfaceToShare[between]' => ['style' => 'form', 'explode' => false], 'near' => ['style' => 'form', 'explode' => true], 'radius' => ['style' => 'form', 'explode' => true], 'order[createdAt]' => ['style' => 'form', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaProposalsGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ApiAreaProposalsGetResponse200', 'json');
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
        return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaProposalsGetResponse200::class;
    }
}