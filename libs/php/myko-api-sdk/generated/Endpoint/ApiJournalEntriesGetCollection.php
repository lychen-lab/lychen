<?php

namespace Lychen\MykoApiSdk\Generated\Endpoint;

class ApiJournalEntriesGetCollection extends \Lychen\MykoApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\MykoApiSdk\Generated\Runtime\Client\Endpoint
{
    /**
     * Retrieves the collection of JournalEntry resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "mushroomLog"?: string, //Filter by mushroom log uuid
     *    "mushroomLog[]"?: array, //Filter by mushroom log uuid
     *    "kind"?: string, //Filter by kind
     *    "kind[]"?: array, //Filter by kind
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
        return '/api/journal_entries';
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
        $optionsResolver->setDefined(['page', 'itemsPerPage', 'pagination', 'mushroomLog', 'kind']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('itemsPerPage', ['int']);
        $optionsResolver->addAllowedTypes('pagination', ['bool']);
        $optionsResolver->addAllowedTypes('mushroomLog', ['string']);
        $optionsResolver->addAllowedTypes('mushroomLog', ['array']);
        $optionsResolver->addAllowedTypes('kind', ['string']);
        $optionsResolver->addAllowedTypes('kind', ['array']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['page' => ['style' => 'form', 'explode' => true], 'itemsPerPage' => ['style' => 'form', 'explode' => true], 'pagination' => ['style' => 'form', 'explode' => true], 'mushroomLog' => ['style' => 'deepObject', 'explode' => true], 'kind' => ['style' => 'deepObject', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiJournalEntriesGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $serializer->deserialize($body, 'Lychen\MykoApiSdk\Generated\Model\ApiJournalEntriesGetResponse200', 'json');
        }
        throw new \Lychen\MykoApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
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
        return \Lychen\MykoApiSdk\Generated\Model\ApiJournalEntriesGetResponse200::class;
    }
}