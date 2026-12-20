<?php

namespace Lychen\TeraApiSdk\Generated\Endpoint;

class ApiLandProposalsUuidPatch extends \Lychen\TeraApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\TeraApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $uuid;
    protected $accept;
    /**
     * Updates the LandProposal resource.
     * @param string $uuid LandProposal identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPatchJsonMergePatch $requestBody, array $accept = [])
    {
        $this->uuid = $uuid;
        $this->body = $requestBody;
        $this->accept = $accept;
    }
    use \Lychen\TeraApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{uuid}'], [rawurlencode($this->uuid)], '/api/land_proposals/{uuid}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPatchJsonMergePatch) {
            return [['Content-Type' => ['application/merge-patch+json']], \Lychen\TeraApiSdk\Generated\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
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
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld', 'json');
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (422 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ConstraintViolationJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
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