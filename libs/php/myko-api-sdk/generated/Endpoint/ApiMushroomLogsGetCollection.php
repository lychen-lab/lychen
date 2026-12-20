<?php

namespace Lychen\MykoApiSdk\Generated\Endpoint;

class ApiMushroomLogsGetCollection extends \Lychen\MykoApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\MykoApiSdk\Generated\Runtime\Client\Endpoint
{
    /**
     * Retrieves the collection of MushroomLog resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "zone"?: string|array, //Filter by zone uuid
     *    "woodSpecies"?: string|array, //Filter by wood species uuid
     *    "inoculation.strain"?: string|array, //Filter by the strain uuid of the inoculation
     *    "inoculation.strain.fungusSpecies"?: string|array, //Filter by the fungus species uuid of the inoculation's strain
     *    "state"?: string|array, //Filter by state
     *    "label"?: string|array, //Search in the label
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    use \Lychen\MykoApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/api/mushroom_logs';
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
        $optionsResolver->setDefined(['page', 'itemsPerPage', 'pagination', 'zone', 'woodSpecies', 'inoculation.strain', 'inoculation.strain.fungusSpecies', 'state', 'label']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('itemsPerPage', ['int']);
        $optionsResolver->addAllowedTypes('pagination', ['bool']);
        $optionsResolver->addAllowedTypes('zone', ['string', 'array']);
        $optionsResolver->addAllowedTypes('woodSpecies', ['string', 'array']);
        $optionsResolver->addAllowedTypes('inoculation.strain', ['string', 'array']);
        $optionsResolver->addAllowedTypes('inoculation.strain.fungusSpecies', ['string', 'array']);
        $optionsResolver->addAllowedTypes('state', ['string', 'array']);
        $optionsResolver->addAllowedTypes('label', ['string', 'array']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['page' => ['style' => 'form', 'explode' => true], 'itemsPerPage' => ['style' => 'form', 'explode' => true], 'pagination' => ['style' => 'form', 'explode' => true], 'zone' => ['style' => 'deepObject', 'explode' => true], 'woodSpecies' => ['style' => 'deepObject', 'explode' => true], 'inoculation.strain' => ['style' => 'deepObject', 'explode' => true], 'inoculation.strain.fungusSpecies' => ['style' => 'deepObject', 'explode' => true], 'state' => ['style' => 'deepObject', 'explode' => true], 'label' => ['style' => 'deepObject', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiMushroomLogsGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\ApiMushroomLogsGetResponse200', 'json');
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
        return \Lychen\MykoApiSdk\Generated\Model\ApiMushroomLogsGetResponse200::class;
    }
}