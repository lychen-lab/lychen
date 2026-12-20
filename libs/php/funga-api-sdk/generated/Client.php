<?php

namespace Lychen\FungaApiSdk\Generated;

class Client extends \Lychen\FungaApiSdk\Generated\Runtime\Client\Client
{
    /**
     * Retrieves the collection of FungusSpecies resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FungaApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FungaApiSdk\Generated\Model\ApiFungusSpeciesGetResponse200
     */
    public function apiFungusSpeciesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FungaApiSdk\Generated\Endpoint\ApiFungusSpeciesGetCollection($queryParameters));
    }
    /**
     * Retrieves a FungusSpecies resource.
     * @param string $uuid FungusSpecies identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FungaApiSdk\Generated\Exception\ApiFungusSpeciesUuidGetNotFoundException
     * @throws \Lychen\FungaApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld
     */
    public function apiFungusSpeciesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FungaApiSdk\Generated\Endpoint\ApiFungusSpeciesUuidGet($uuid, $accept));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [])
    {
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        $plugins = [];
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Lychen\FungaApiSdk\Generated\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Lychen\FungaApiSdk\Generated\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}