<?php

namespace Lychen\TeraApiSdk\Generated\Endpoint;

class ApiLandCultivationPlansUuidDelete extends \Lychen\TeraApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\TeraApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $uuid;
    protected $accept;
    /**
     * Removes the LandCultivationPlan resource.
     * @param string $uuid LandCultivationPlan identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(string $uuid, array $accept = [])
    {
        $this->uuid = $uuid;
        $this->accept = $accept;
    }
    use \Lychen\TeraApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{uuid}'], [rawurlencode($this->uuid)], '/api/land_cultivation_plans/{uuid}');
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
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (204 === $status) {
            return null;
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        throw new \Lychen\TeraApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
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
        return null;
    }
}