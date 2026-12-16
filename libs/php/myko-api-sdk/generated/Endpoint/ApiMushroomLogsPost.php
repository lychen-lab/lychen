<?php

namespace Lychen\MykoApiSdk\Generated\Endpoint;

class ApiMushroomLogsPost extends \Lychen\MykoApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\MykoApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Creates a MushroomLog resource.
     * @param \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     */
    public function __construct(\Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost $requestBody, array $accept = [])
    {
        $this->body = $requestBody;
        $this->accept = $accept;
    }
    use \Lychen\MykoApiSdk\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/api/mushroom_logs';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost) {
            return [['Content-Type' => ['application/ld+json']], \Lychen\MykoApiSdk\Generated\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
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
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/ld+json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld', 'json');
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostBadRequestException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (422 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\ConstraintViolationJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Lychen\MykoApiSdk\Generated\Model\ConstraintViolation', 'json'), $response);
            }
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
        return null;
    }
}