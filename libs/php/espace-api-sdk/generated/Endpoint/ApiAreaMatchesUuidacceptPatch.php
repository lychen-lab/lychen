<?php

namespace Lychen\EspaceApiSdk\Generated\Endpoint;

class ApiAreaMatchesUuidacceptPatch extends \Lychen\EspaceApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\EspaceApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $uuid;
    protected $accept;
    /**
     * Accepts the contact: both parties may then write (the proposal's owner only).
     * @param string $uuid AreaMatch identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(string $uuid, array $accept = [])
    {
        $this->uuid = $uuid;
        $this->accept = $accept;
    }
    use \Lychen\EspaceApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{uuid}'], [rawurlencode($this->uuid)], '/api/area_matches/{uuid}/accept');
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
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld', 'json');
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (422 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\EspaceApiSdk\Generated\Model\Error', 'json'), $response);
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