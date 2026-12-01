<?php

namespace Lychen\TeraApiSdk\Generated\Endpoint;

class ApiLandHarvestEntriesGetCollection extends \Lychen\TeraApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\TeraApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Retrieves the collection of LandHarvestEntry resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[order[weight]]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[order[harvestedAt]]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[order[createdAt]]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[order[updatedAt]]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(array $queryParameters, array $accept = [])
    {
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    use \Lychen\TeraApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/api/land_harvest_entries';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => ['application/ld+json', 'application/problem+json', 'application/json']];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['page', 'itemsPerPage', 'pagination', 'land', 'order[createdAt]', 'order[harvestedAt]', 'order[updatedAt]', 'order[weight]', 'order[order[weight]]', 'order[order[harvestedAt]]', 'order[order[createdAt]]', 'order[order[updatedAt]]']);
        $optionsResolver->setRequired(['land']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('itemsPerPage', ['int']);
        $optionsResolver->addAllowedTypes('pagination', ['bool']);
        $optionsResolver->addAllowedTypes('land', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[weight]]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[harvestedAt]]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[createdAt]]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[updatedAt]]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[harvestedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[weight]', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['page' => ['style' => 'form', 'explode' => true], 'itemsPerPage' => ['style' => 'form', 'explode' => true], 'pagination' => ['style' => 'form', 'explode' => true], 'land' => ['style' => 'form', 'explode' => false], 'order[createdAt]' => ['style' => 'form', 'explode' => false], 'order[harvestedAt]' => ['style' => 'form', 'explode' => false], 'order[updatedAt]' => ['style' => 'form', 'explode' => false], 'order[weight]' => ['style' => 'form', 'explode' => false], 'order[order[weight]]' => ['style' => 'form', 'explode' => false], 'order[order[harvestedAt]]' => ['style' => 'form', 'explode' => false], 'order[order[createdAt]]' => ['style' => 'form', 'explode' => false], 'order[order[updatedAt]]' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandHarvestEntriesGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\ApiLandHarvestEntriesGetResponse200', 'json');
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesGetCollectionForbiddenException($serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesGetCollectionForbiddenException($serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesGetCollectionForbiddenException($serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        throw new \Lychen\TeraApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return ['apiKey'];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return \Lychen\TeraApiSdk\Generated\Model\ApiLandHarvestEntriesGetResponse200::class;
    }
}