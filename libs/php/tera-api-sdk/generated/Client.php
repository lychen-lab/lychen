<?php

namespace Lychen\TeraApiSdk\Generated;

class Client extends \Lychen\TeraApiSdk\Generated\Runtime\Client\Client
{
    /**
     * Retrieves the collection of Address resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiAddressesGetResponse200
     */
    public function apiAddressesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiAddressesGetCollection($queryParameters));
    }
    /**
     * Creates a Address resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\AddressAddressPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiAddressesPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiAddressesPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\AddressJsonld
     */
    public function apiAddressesPost(\Lychen\TeraApiSdk\Generated\Model\AddressAddressPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiAddressesPost($requestBody, $accept));
    }
    /**
     * Removes the Address resource.
     * @param string $uuid Address identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiAddressesUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiAddressesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiAddressesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Address resource.
     * @param string $uuid Address identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiAddressesUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\AddressJsonld
     */
    public function apiAddressesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiAddressesUuidGet($uuid, $accept));
    }
    /**
     * Updates the Address resource.
     * @param string $uuid Address identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\AddressAddressPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiAddressesUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiAddressesUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiAddressesUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\AddressJsonld
     */
    public function apiAddressesUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\AddressAddressPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiAddressesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Land resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandsGetResponse200
     */
    public function apiLandsGetCollection(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandsGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a Land resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandLandPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsPostForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandJsonld
     */
    public function apiLandsPost(\Lychen\TeraApiSdk\Generated\Model\LandLandPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandsPost($requestBody, $accept));
    }
    /**
     * Removes the Land resource.
     * @param string $uuid Land identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Land resource.
     * @param string $uuid Land identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandJsonld
     */
    public function apiLandsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Land resource.
     * @param string $uuid Land identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandLandPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandJsonld
     */
    public function apiLandsUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandLandPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandApiKey resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandApiKeysGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandApiKeysGetResponse200
     */
    public function apiLandApiKeysGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandApiKeysGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandApiKey resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandApiKeyLandApiKeyPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandApiKeysPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandApiKeysPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandApiKeyJsonld
     */
    public function apiLandApiKeysPost(\Lychen\TeraApiSdk\Generated\Model\LandApiKeyLandApiKeyPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandApiKeysPost($requestBody, $accept));
    }
    /**
     * Removes the LandApiKey resource.
     * @param string $uuid LandApiKey identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandApiKeysUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandApiKeysUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandApiKeysUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandApiKeysUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandApiKey resource.
     * @param string $uuid LandApiKey identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandApiKeysUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandApiKeysUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandApiKeyJsonld
     */
    public function apiLandApiKeysUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandApiKeysUuidGet($uuid, $accept));
    }
    /**
     * Retrieves the collection of LandArea resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandAreasGetResponse200
     */
    public function apiLandAreasGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreasGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandArea resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandAreaLandAreaPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld
     */
    public function apiLandAreasPost(\Lychen\TeraApiSdk\Generated\Model\LandAreaLandAreaPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreasPost($requestBody, $accept));
    }
    /**
     * Removes the LandArea resource.
     * @param string $uuid LandArea identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandAreasUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreasUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandArea resource.
     * @param string $uuid LandArea identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld
     */
    public function apiLandAreasUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreasUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandArea resource.
     * @param string $uuid LandArea identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandAreaLandAreaPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreasUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld
     */
    public function apiLandAreasUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandAreaLandAreaPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreasUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves a LandAreaParameter resource.
     * @param string $uuid LandAreaParameter identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaParametersUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaParametersUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld
     */
    public function apiLandAreaParametersUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreaParametersUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandAreaParameter resource.
     * @param string $uuid LandAreaParameter identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaParametersUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaParametersUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaParametersUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaParametersUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld
     */
    public function apiLandAreaParametersUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreaParametersUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves a LandAreaSetting resource.
     * @param string $uuid LandAreaSetting identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaSettingsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaSettingsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld
     */
    public function apiLandAreaSettingsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreaSettingsUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandAreaSetting resource.
     * @param string $uuid LandAreaSetting identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingLandAreaSettingPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaSettingsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaSettingsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaSettingsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandAreaSettingsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld
     */
    public function apiLandAreaSettingsUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingLandAreaSettingPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandAreaSettingsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandCultivationPlan resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandCultivationPlansGetResponse200
     */
    public function apiLandCultivationPlansGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandCultivationPlansGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandCultivationPlan resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanLandCultivationPlanPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld
     */
    public function apiLandCultivationPlansPost(\Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanLandCultivationPlanPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandCultivationPlansPost($requestBody, $accept));
    }
    /**
     * Removes the LandCultivationPlan resource.
     * @param string $uuid LandCultivationPlan identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandCultivationPlansUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandCultivationPlansUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandCultivationPlan resource.
     * @param string $uuid LandCultivationPlan identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld
     */
    public function apiLandCultivationPlansUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandCultivationPlansUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandCultivationPlan resource.
     * @param string $uuid LandCultivationPlan identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanLandCultivationPlanPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandCultivationPlansUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld
     */
    public function apiLandCultivationPlansUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanLandCultivationPlanPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandCultivationPlansUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandGreenhouse resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandGreenhousesGetResponse200
     */
    public function apiLandGreenhousesGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhousesGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandGreenhouse resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseLandGreenhousePost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld
     */
    public function apiLandGreenhousesPost(\Lychen\TeraApiSdk\Generated\Model\LandGreenhouseLandGreenhousePost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhousesPost($requestBody, $accept));
    }
    /**
     * Removes the LandGreenhouse resource.
     * @param string $uuid LandGreenhouse identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandGreenhousesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhousesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandGreenhouse resource.
     * @param string $uuid LandGreenhouse identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld
     */
    public function apiLandGreenhousesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhousesUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandGreenhouse resource.
     * @param string $uuid LandGreenhouse identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseLandGreenhousePatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhousesUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld
     */
    public function apiLandGreenhousesUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseLandGreenhousePatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhousesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves a LandGreenhouseParameter resource.
     * @param string $uuid LandGreenhouseParameter identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseParametersUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseParametersUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseParameterJsonld
     */
    public function apiLandGreenhouseParametersUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhouseParametersUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandGreenhouseParameter resource.
     * @param string $uuid LandGreenhouseParameter identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseParametersUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseParametersUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseParametersUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseParametersUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseParameterJsonld
     */
    public function apiLandGreenhouseParametersUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhouseParametersUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves a LandGreenhouseSetting resource.
     * @param string $uuid LandGreenhouseSetting identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseSettingsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseSettingsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseSettingJsonld
     */
    public function apiLandGreenhouseSettingsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhouseSettingsUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandGreenhouseSetting resource.
     * @param string $uuid LandGreenhouseSetting identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseSettingsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseSettingsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseSettingsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandGreenhouseSettingsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseSettingJsonld
     */
    public function apiLandGreenhouseSettingsUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandGreenhouseSettingsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandHarvestEntry resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[order[weight]]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[order[harvestedAt]]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[order[createdAt]]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[order[updatedAt]]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     *    "order[createdAt]"?: string,
     *    "order[harvestedAt]"?: string,
     *    "order[updatedAt]"?: string,
     *    "order[weight]"?: string,
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandHarvestEntriesGetResponse200
     */
    public function apiLandHarvestEntriesGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandHarvestEntriesGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandHarvestEntry resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld
     */
    public function apiLandHarvestEntriesPost(\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandHarvestEntriesPost($requestBody, $accept));
    }
    /**
     * Removes the LandHarvestEntry resource.
     * @param string $uuid LandHarvestEntry identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandHarvestEntriesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandHarvestEntriesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandHarvestEntry resource.
     * @param string $uuid LandHarvestEntry identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld
     */
    public function apiLandHarvestEntriesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandHarvestEntriesUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandHarvestEntry resource.
     * @param string $uuid LandHarvestEntry identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandHarvestEntriesUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld
     */
    public function apiLandHarvestEntriesUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandHarvestEntriesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandMember resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandMembersGetResponse200
     */
    public function apiLandMembersGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMembersGetCollection($queryParameters, $accept));
    }
    /**
     * Retrieves a LandMember resource.
     * @param array{
     *    "land": string, //Filter by land using its IRI.
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberMeForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberMeNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld
     */
    public function landMemberMe(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\LandMemberMe($queryParameters, $accept));
    }
    /**
     * Removes the LandMember resource.
     * @param string $uuid LandMember identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandMembersUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMembersUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandMember resource.
     * @param string $uuid LandMember identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld
     */
    public function apiLandMembersUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMembersUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandMember resource.
     * @param string $uuid LandMember identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandMemberLandMemberPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMembersUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld
     */
    public function apiLandMembersUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandMemberLandMemberPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMembersUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandMemberInvitation resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsGetResponse200
     */
    public function apiLandMemberInvitationsGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberInvitationsGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandMemberInvitation resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationLandMemberInvitationPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld
     */
    public function apiLandMemberInvitationsPost(\Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationLandMemberInvitationPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberInvitationsPost($requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandMemberInvitation resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "email": string, //Filter by email
     *    "state"?: string, //Filter by state
     *    "state[]"?: array,
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsbyEmailGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200
     */
    public function apiLandMemberInvitationsbyEmailGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberInvitationsbyEmailGetCollection($queryParameters, $accept));
    }
    /**
     * Check if an email is unique for a given land
     * @param array{
     *    "email": string, //The email to check
     *    "land": string, //The uuid of the land to check against
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/ld+json|application/problem+json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationCheckEmailUnicityNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200
     */
    public function landMemberInvitationCheckEmailUnicity(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\LandMemberInvitationCheckEmailUnicity($queryParameters, $accept));
    }
    /**
     * Removes the LandMemberInvitation resource.
     * @param string $uuid LandMemberInvitation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandMemberInvitationsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberInvitationsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandMemberInvitation resource.
     * @param string $uuid LandMemberInvitation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld
     */
    public function apiLandMemberInvitationsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberInvitationsUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandMemberInvitation resource.
     * @param string $uuid LandMemberInvitation identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationLandMemberInvitationPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberInvitationsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld
     */
    public function apiLandMemberInvitationsUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationLandMemberInvitationPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberInvitationsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Updates the LandMemberInvitation resource.
     * @param string $uuid LandMemberInvitation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationAcceptBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationAcceptUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationAcceptForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationAcceptNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld
     */
    public function landMemberInvitationAccept(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\LandMemberInvitationAccept($uuid, $accept));
    }
    /**
     * Updates the LandMemberInvitation resource.
     * @param string $uuid LandMemberInvitation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationRefuseBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationRefuseUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationRefuseForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandMemberInvitationRefuseNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld
     */
    public function landMemberInvitationRefuse(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\LandMemberInvitationRefuse($uuid, $accept));
    }
    /**
     * Retrieves a LandMemberSetting resource.
     * @param string $uuid LandMemberSetting identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberSettingsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberSettingsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberSettingJsonld
     */
    public function apiLandMemberSettingsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberSettingsUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandMemberSetting resource.
     * @param string $uuid LandMemberSetting identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandMemberSettingLandMemberSettingPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberSettingsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberSettingsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberSettingsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandMemberSettingsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandMemberSettingJsonld
     */
    public function apiLandMemberSettingsUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandMemberSettingLandMemberSettingPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandMemberSettingsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandProposal resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     *    "state"?: string, //Filter by state
     *    "state[]"?: array,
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
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandProposalsGetResponse200
     */
    public function apiLandProposalsGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandProposalsGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandProposal resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld
     */
    public function apiLandProposalsPost(\Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandProposalsPost($requestBody, $accept));
    }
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
     * @throws \Lychen\TeraApiSdk\Generated\Exception\LandProposalCollectionPublicForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandProposalsPublicGetResponse200
     */
    public function landProposalCollectionPublic(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\LandProposalCollectionPublic($queryParameters, $accept));
    }
    /**
     * Removes the LandProposal resource.
     * @param string $uuid LandProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandProposalsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandProposalsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandProposal resource.
     * @param string $uuid LandProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld
     */
    public function apiLandProposalsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandProposalsUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandProposal resource.
     * @param string $uuid LandProposal identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld
     */
    public function apiLandProposalsUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandProposalsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Updates the LandProposal resource.
     * @param string $uuid LandProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidarchivePatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidarchivePatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidarchivePatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidarchivePatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld
     */
    public function apiLandProposalsUuidarchivePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandProposalsUuidarchivePatch($uuid, $accept));
    }
    /**
     * Updates the LandProposal resource.
     * @param string $uuid LandProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidpublishPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidpublishPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidpublishPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandProposalsUuidpublishPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld
     */
    public function apiLandProposalsUuidpublishPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandProposalsUuidpublishPatch($uuid, $accept));
    }
    /**
     * Retrieves the collection of LandRequest resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "state"?: string, //Filter by state
     *    "state[]"?: array,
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
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandRequestsGetResponse200
     */
    public function apiLandRequestsGetCollection(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestsGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandRequest resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsPostForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld
     */
    public function apiLandRequestsPost(\Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestsPost($requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandRequest resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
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
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestspublicGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandRequestsPublicGetResponse200
     */
    public function apiLandRequestspublicGetCollection(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestspublicGetCollection($queryParameters, $accept));
    }
    /**
     * Removes the LandRequest resource.
     * @param string $uuid LandRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandRequestsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandRequest resource.
     * @param string $uuid LandRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld
     */
    public function apiLandRequestsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestsUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandRequest resource.
     * @param string $uuid LandRequest identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld
     */
    public function apiLandRequestsUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Updates the LandRequest resource.
     * @param string $uuid LandRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidarchivePatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidarchivePatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidarchivePatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidarchivePatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld
     */
    public function apiLandRequestsUuidarchivePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestsUuidarchivePatch($uuid, $accept));
    }
    /**
     * Updates the LandRequest resource.
     * @param string $uuid LandRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidpublishPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidpublishPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidpublishPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRequestsUuidpublishPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld
     */
    public function apiLandRequestsUuidpublishPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRequestsUuidpublishPatch($uuid, $accept));
    }
    /**
     * Retrieves the collection of LandRole resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     *    "order[position]"?: string,
     *    "order[position]"?: string,
     *    "order[position]"?: string,
     *    "order[position]"?: string,
     *    "order[position]"?: string,
     *    "order[position]"?: string,
     *    "order[order[position]]"?: string,
     *    "order[position]"?: string,
     *    "order[position]"?: string,
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandRolesGetResponse200
     */
    public function apiLandRolesGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRolesGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandRole resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandRoleLandRolePost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRoleJsonld
     */
    public function apiLandRolesPost(\Lychen\TeraApiSdk\Generated\Model\LandRoleLandRolePost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRolesPost($requestBody, $accept));
    }
    /**
     * Removes the LandRole resource.
     * @param string $uuid LandRole identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandRolesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRolesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandRole resource.
     * @param string $uuid LandRole identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRoleJsonld
     */
    public function apiLandRolesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRolesUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandRole resource.
     * @param string $uuid LandRole identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandRoleLandRolePatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandRolesUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandRoleJsonld
     */
    public function apiLandRolesUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandRoleLandRolePatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandRolesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves a LandSetting resource.
     * @param string $uuid LandSetting identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandSettingsUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandSettingsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandSettingJsonld
     */
    public function apiLandSettingsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandSettingsUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandSetting resource.
     * @param string $uuid LandSetting identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandSettingLandSettingPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandSettingsUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandSettingsUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandSettingsUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandSettingsUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandSettingJsonld
     */
    public function apiLandSettingsUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandSettingLandSettingPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandSettingsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LandTask resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "land": string, //Filter by land using its IRI.
     *    "state"?: string, //Filter by state
     *    "state[]"?: array,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[order[dueDate]]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     *    "order[dueDate]"?: string,
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiLandTasksGetResponse200
     */
    public function apiLandTasksGetCollection(array $queryParameters, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandTasksGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a LandTask resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\LandTaskLandTaskPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld
     */
    public function apiLandTasksPost(\Lychen\TeraApiSdk\Generated\Model\LandTaskLandTaskPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandTasksPost($requestBody, $accept));
    }
    /**
     * Removes the LandTask resource.
     * @param string $uuid LandTask identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLandTasksUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandTasksUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LandTask resource.
     * @param string $uuid LandTask identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld
     */
    public function apiLandTasksUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandTasksUuidGet($uuid, $accept));
    }
    /**
     * Updates the LandTask resource.
     * @param string $uuid LandTask identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\LandTaskLandTaskPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld
     */
    public function apiLandTasksUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\LandTaskLandTaskPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandTasksUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Updates the LandTask resource.
     * @param string $uuid LandTask identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsDonePatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsDonePatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsDonePatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsDonePatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld
     */
    public function apiLandTasksUuidmarkAsDonePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandTasksUuidmarkAsDonePatch($uuid, $accept));
    }
    /**
     * Updates the LandTask resource.
     * @param string $uuid LandTask identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsInProgressPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsInProgressPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsInProgressPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiLandTasksUuidmarkAsInProgressPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld
     */
    public function apiLandTasksUuidmarkAsInProgressPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiLandTasksUuidmarkAsInProgressPatch($uuid, $accept));
    }
    /**
     * Retrieves the collection of PersonApiKey resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysGetCollectionForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiPersonApiKeysGetResponse200
     */
    public function apiPersonApiKeysGetCollection(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiPersonApiKeysGetCollection($queryParameters, $accept));
    }
    /**
     * Creates a PersonApiKey resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\PersonApiKeyPersonApiKeyPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysPostForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\PersonApiKeyJsonld
     */
    public function apiPersonApiKeysPost(\Lychen\TeraApiSdk\Generated\Model\PersonApiKeyPersonApiKeyPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiPersonApiKeysPost($requestBody, $accept));
    }
    /**
     * Removes the PersonApiKey resource.
     * @param string $uuid PersonApiKey identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiPersonApiKeysUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiPersonApiKeysUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a PersonApiKey resource.
     * @param string $uuid PersonApiKey identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPersonApiKeysUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\PersonApiKeyJsonld
     */
    public function apiPersonApiKeysUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiPersonApiKeysUuidGet($uuid, $accept));
    }
    /**
     * Retrieves a Plant resource.
     * @param string $uuid Plant identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiPlantsUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\PlantJsonld
     */
    public function apiPlantsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiPlantsUuidGet($uuid, $accept));
    }
    /**
     * Retrieves the collection of SeedStock resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiSeedStocksGetResponse200
     */
    public function apiSeedStocksGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStocksGetCollection($queryParameters));
    }
    /**
     * Creates a SeedStock resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\SeedStockSeedStockPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\SeedStockJsonld
     */
    public function apiSeedStocksPost(\Lychen\TeraApiSdk\Generated\Model\SeedStockSeedStockPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStocksPost($requestBody, $accept));
    }
    /**
     * Removes the SeedStock resource.
     * @param string $uuid SeedStock identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidDeleteForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSeedStocksUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStocksUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a SeedStock resource.
     * @param string $uuid SeedStock identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidGetForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\SeedStockJsonld
     */
    public function apiSeedStocksUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStocksUuidGet($uuid, $accept));
    }
    /**
     * Updates the SeedStock resource.
     * @param string $uuid SeedStock identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\SeedStockSeedStockPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidPatchForbiddenException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStocksUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\SeedStockJsonld
     */
    public function apiSeedStocksUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\SeedStockSeedStockPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStocksUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of SeedStockEntry resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\ApiSeedStockEntriesGetResponse200
     */
    public function apiSeedStockEntriesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStockEntriesGetCollection($queryParameters));
    }
    /**
     * Creates a SeedStockEntry resource.
     * @param \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStockEntriesPostBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStockEntriesPostUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld
     */
    public function apiSeedStockEntriesPost(\Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStockEntriesPost($requestBody, $accept));
    }
    /**
     * Removes the SeedStockEntry resource.
     * @param string $uuid SeedStockEntry identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStockEntriesUuidDeleteNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSeedStockEntriesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStockEntriesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a SeedStockEntry resource.
     * @param string $uuid SeedStockEntry identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStockEntriesUuidGetNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld
     */
    public function apiSeedStockEntriesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStockEntriesUuidGet($uuid, $accept));
    }
    /**
     * Updates the SeedStockEntry resource.
     * @param string $uuid SeedStockEntry identifier
     * @param \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStockEntriesUuidPatchBadRequestException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStockEntriesUuidPatchUnprocessableEntityException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\ApiSeedStockEntriesUuidPatchNotFoundException
     * @throws \Lychen\TeraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld
     */
    public function apiSeedStockEntriesUuidPatch(string $uuid, \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\TeraApiSdk\Generated\Endpoint\ApiSeedStockEntriesUuidPatch($uuid, $requestBody, $accept));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Lychen\TeraApiSdk\Generated\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Lychen\TeraApiSdk\Generated\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}