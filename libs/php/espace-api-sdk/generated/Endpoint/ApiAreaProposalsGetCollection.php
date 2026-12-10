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
     *    "place"?: string, //Filter by workflow place
     *    "place[]"?: array, //Filter by workflow place
     *    "mine"?: bool, //true: only the current user's own, whatever their place
     *    "activity"?: string, //Filter by activity code
     *    "activity[]"?: array, //Filter by activity code
     *    "city"?: string, //Filter by city (partial, case-insensitive)
     *    "city[]"?: array, //Filter by city (partial, case-insensitive)
     *    "order[createdAt]"?: string, //AreaProposal order[createdAt]
     *    "order[createdAt][]"?: array, //AreaProposal order[createdAt]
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
        $optionsResolver->setDefined(['page', 'itemsPerPage', 'pagination', 'place', 'mine', 'activity', 'city', 'order[createdAt]']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('itemsPerPage', ['int']);
        $optionsResolver->addAllowedTypes('pagination', ['bool']);
        $optionsResolver->addAllowedTypes('place', ['string']);
        $optionsResolver->addAllowedTypes('place', ['array']);
        $optionsResolver->addAllowedTypes('mine', ['bool']);
        $optionsResolver->addAllowedTypes('activity', ['string']);
        $optionsResolver->addAllowedTypes('activity', ['array']);
        $optionsResolver->addAllowedTypes('city', ['string']);
        $optionsResolver->addAllowedTypes('city', ['array']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['array']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['page' => ['style' => 'form', 'explode' => true], 'itemsPerPage' => ['style' => 'form', 'explode' => true], 'pagination' => ['style' => 'form', 'explode' => true], 'place' => ['style' => 'deepObject', 'explode' => true], 'mine' => ['style' => 'form', 'explode' => true], 'activity' => ['style' => 'deepObject', 'explode' => true], 'city' => ['style' => 'deepObject', 'explode' => true], 'order[createdAt]' => ['style' => 'deepObject', 'explode' => true]];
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
            return $serializer->deserialize($body, 'Lychen\EspaceApiSdk\Generated\Model\ApiAreaProposalsGetResponse200', 'json');
        }
        throw new \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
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
        return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaProposalsGetResponse200::class;
    }
}