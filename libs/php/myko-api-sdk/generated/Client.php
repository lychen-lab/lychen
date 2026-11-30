<?php

namespace Lychen\MykoApiSdk\Generated;

class Client extends \Lychen\MykoApiSdk\Generated\Runtime\Client\Client
{
    /**
     * Retrieves the collection of FungusSpecies resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiFungusSpeciesGetResponse200
     */
    public function apiFungusSpeciesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiFungusSpeciesGetCollection($queryParameters));
    }
    /**
     * Retrieves a FungusSpecies resource.
     * @param string $uuid FungusSpecies identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiFungusSpeciesUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\FungusSpeciesJsonld
     */
    public function apiFungusSpeciesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiFungusSpeciesUuidGet($uuid, $accept));
    }
    /**
     * Retrieves the collection of Strain resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "fungusSpecies"?: string, //Filter by fungus species uuid
     *    "fungusSpecies[]"?: array, //Filter by fungus species uuid
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiStrainsGetResponse200
     */
    public function apiStrainsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiStrainsGetCollection($queryParameters));
    }
    /**
     * Creates a Strain resource.
     * @param \Lychen\MykoApiSdk\Generated\Model\StrainStrainPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiStrainsPostBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiStrainsPostUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\StrainJsonld
     */
    public function apiStrainsPost(\Lychen\MykoApiSdk\Generated\Model\StrainStrainPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiStrainsPost($requestBody, $accept));
    }
    /**
     * Removes the Strain resource.
     * @param string $uuid Strain identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiStrainsUuidDeleteNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiStrainsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiStrainsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Strain resource.
     * @param string $uuid Strain identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiStrainsUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\StrainJsonld
     */
    public function apiStrainsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiStrainsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Strain resource.
     * @param string $uuid Strain identifier
     * @param \Lychen\MykoApiSdk\Generated\Model\StrainStrainPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiStrainsUuidPatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiStrainsUuidPatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiStrainsUuidPatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\StrainJsonld
     */
    public function apiStrainsUuidPatch(string $uuid, \Lychen\MykoApiSdk\Generated\Model\StrainStrainPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiStrainsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of WoodSpecies resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiWoodSpeciesGetResponse200
     */
    public function apiWoodSpeciesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiWoodSpeciesGetCollection($queryParameters));
    }
    /**
     * Retrieves a WoodSpecies resource.
     * @param string $uuid WoodSpecies identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiWoodSpeciesUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\WoodSpeciesJsonld
     */
    public function apiWoodSpeciesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiWoodSpeciesUuidGet($uuid, $accept));
    }
    /**
     * Retrieves the collection of Zone resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiZonesGetResponse200
     */
    public function apiZonesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiZonesGetCollection($queryParameters));
    }
    /**
     * Creates a Zone resource.
     * @param \Lychen\MykoApiSdk\Generated\Model\ZoneZonePost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiZonesPostBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiZonesPostUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ZoneJsonld
     */
    public function apiZonesPost(\Lychen\MykoApiSdk\Generated\Model\ZoneZonePost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiZonesPost($requestBody, $accept));
    }
    /**
     * Removes the Zone resource.
     * @param string $uuid Zone identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiZonesUuidDeleteNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiZonesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiZonesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Zone resource.
     * @param string $uuid Zone identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiZonesUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ZoneJsonld
     */
    public function apiZonesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiZonesUuidGet($uuid, $accept));
    }
    /**
     * Updates the Zone resource.
     * @param string $uuid Zone identifier
     * @param \Lychen\MykoApiSdk\Generated\Model\ZoneZonePatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiZonesUuidPatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiZonesUuidPatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiZonesUuidPatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ZoneJsonld
     */
    public function apiZonesUuidPatch(string $uuid, \Lychen\MykoApiSdk\Generated\Model\ZoneZonePatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiZonesUuidPatch($uuid, $requestBody, $accept));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Lychen\MykoApiSdk\Generated\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Lychen\MykoApiSdk\Generated\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}