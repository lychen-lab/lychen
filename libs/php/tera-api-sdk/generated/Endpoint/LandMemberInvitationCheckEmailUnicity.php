<?php

namespace Lychen\TeraApiSdk\Generated\Endpoint;

class LandMemberInvitationCheckEmailUnicity extends \Lychen\TeraApiSdk\Generated\Runtime\Client\BaseEndpoint implements \Lychen\TeraApiSdk\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Check if an email is unique for a given land
     * @param array{
     *    "email": string, //The email to check
     *    "land": string, //The uuid of the land to check against
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/ld+json|application/problem+json
     */
    public function __construct(array $queryParameters, array $accept = [])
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
        return '/api/land_member_invitations/check_email_unicity';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/ld+json, application/problem+json'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['email', 'land']);
        $optionsResolver->setRequired(['email', 'land']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('email', ['string']);
        $optionsResolver->addAllowedTypes('land', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['email' => ['style' => 'form', 'explode' => true], 'land' => ['style' => 'form', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200', 'json');
        }
        if (400 === $status) {
            throw new \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityBadRequestException($response);
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityForbiddenException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/ld+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\ErrorJsonld', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityNotFoundException($this->deserializeResponse($serializer, $body, 'Lychen\TeraApiSdk\Generated\Model\Error', 'json'), $response);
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
        return \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200::class;
    }
}