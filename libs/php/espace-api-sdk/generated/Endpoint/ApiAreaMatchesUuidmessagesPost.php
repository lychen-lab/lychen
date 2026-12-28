<?php

namespace Lychen\EspaceApiSdk\Generated\Endpoint;

class ApiAreaMatchesUuidmessagesPost extends \Lychen\EspaceApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\EspaceApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $uuid;
    protected $accept;
    /**
     * Writes to the other party of an accepted contact (2,000 characters at most).
     * @param string $uuid AreaMatch identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessagePost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessagePost $requestBody, array $accept = [])
    {
        $this->uuid = $uuid;
        $this->body = $requestBody;
        $this->accept = $accept;
    }
    use \Lychen\EspaceApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{uuid}'], [rawurlencode($this->uuid)], '/api/area_matches/{uuid}/messages');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessagePost) {
            return [['Content-Type' => ['application/ld+json']], \Lychen\EspaceApiSdk\Generated\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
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
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld', 'json');
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (422 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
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
        return null;
    }
}