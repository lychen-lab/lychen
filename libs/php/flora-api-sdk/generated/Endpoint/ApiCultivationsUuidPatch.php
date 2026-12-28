<?php

namespace Lychen\FloraApiSdk\Generated\Endpoint;

class ApiCultivationsUuidPatch extends \Lychen\FloraApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\FloraApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $uuid;
    protected $accept;
    /**
     * Updates the Cultivation resource.
     * @param string $uuid Cultivation identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        $this->uuid = $uuid;
        $this->body = $requestBody;
        $this->accept = $accept;
    }
    use \Lychen\FloraApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{uuid}'], [rawurlencode($this->uuid)], '/api/cultivations/{uuid}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \stdClass) {
            return [['Content-Type' => ['application/merge-patch+json']], \Lychen\FloraApiSdk\Generated\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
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
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationPatchCultivationPatchOutput
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationPatchCultivationPatchOutput', 'json');
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (422 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\ConstraintViolationJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\FloraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        throw new \Lychen\FloraApiSdk\Generated\Exception\BadResponseException($status, $body, $response);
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