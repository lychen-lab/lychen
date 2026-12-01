<?php

namespace Lychen\TeraApiSdk\Generated\Endpoint;

class LandProposalCollectionPublic extends \Lychen\TeraApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\TeraApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Retrieves the collection of LandProposal resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "preferredInteractionMode"?: string, //Filter by preferred interaction mode
     *    "preferredInteractionMode[]"?: array,
     *    "sharingConditions"?: string, //Filter by sharing conditions
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[order[publishedAt]]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[order[archivedAt]]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[order[expirationDate]]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[order[createdAt]]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[order[updatedAt]]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[archivedAt]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[expirationDate]"?: string,
     *    "order[publishedAt]"?: string,
     *    "order[updatedAt]"?: string,
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(array $queryParameters = [], array $accept = [])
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
        return '/api/land_proposals/public';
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
        $optionsResolver->setDefined(['page', 'itemsPerPage', 'pagination', 'preferredInteractionMode', 'sharingConditions', 'order[archivedAt]', 'order[createdAt]', 'order[expirationDate]', 'order[publishedAt]', 'order[updatedAt]', 'order[order[publishedAt]]', 'order[order[archivedAt]]', 'order[order[expirationDate]]', 'order[order[createdAt]]', 'order[order[updatedAt]]']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('itemsPerPage', ['int']);
        $optionsResolver->addAllowedTypes('pagination', ['bool']);
        $optionsResolver->addAllowedTypes('preferredInteractionMode', ['string']);
        $optionsResolver->addAllowedTypes('preferredInteractionMode', ['array']);
        $optionsResolver->addAllowedTypes('sharingConditions', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[publishedAt]]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[archivedAt]]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[expirationDate]]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[createdAt]]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[order[updatedAt]]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[archivedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[createdAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[expirationDate]', ['string']);
        $optionsResolver->addAllowedTypes('order[publishedAt]', ['string']);
        $optionsResolver->addAllowedTypes('order[updatedAt]', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['page' => ['style' => 'form', 'explode' => true], 'itemsPerPage' => ['style' => 'form', 'explode' => true], 'pagination' => ['style' => 'form', 'explode' => true], 'preferredInteractionMode' => ['style' => 'deepObject', 'explode' => true], 'sharingConditions' => ['style' => 'form', 'explode' => true], 'order[archivedAt]' => ['style' => 'form', 'explode' => false], 'order[createdAt]' => ['style' => 'form', 'explode' => false], 'order[expirationDate]' => ['style' => 'form', 'explode' => false], 'order[publishedAt]' => ['style' => 'form', 'explode' => false], 'order[updatedAt]' => ['style' => 'form', 'explode' => false], 'order[order[publishedAt]]' => ['style' => 'form', 'explode' => false], 'order[order[archivedAt]]' => ['style' => 'form', 'explode' => false], 'order[order[expirationDate]]' => ['style' => 'form', 'explode' => false], 'order[order[createdAt]]' => ['style' => 'form', 'explode' => false], 'order[order[updatedAt]]' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandProposalCollectionPublicForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandProposalsPublicGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\ApiLandProposalsPublicGetResponse200', 'json');
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandProposalCollectionPublicForbiddenException($serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandProposalCollectionPublicForbiddenException($serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandProposalCollectionPublicForbiddenException($serializer->deserialize($body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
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
        return \Lychen\TeraApiSdk\Generated\Model\ApiLandProposalsPublicGetResponse200::class;
    }
}