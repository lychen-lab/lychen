<?php

namespace Lychen\FloraApiSdk\Generated;

class Client extends \Lychen\FloraApiSdk\Generated\Runtime\Client\Client
{
    /**
     * Retrieves the collection of Characteristic resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiCharacteristicsGetResponse200
     */
    public function apiCharacteristicsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCharacteristicsGetCollection($queryParameters));
    }
    /**
     * Creates a Characteristic resource.
     * @param \Lychen\FloraApiSdk\Generated\Model\CharacteristicCharacteristicPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCharacteristicsPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCharacteristicsPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CharacteristicJsonld
     */
    public function apiCharacteristicsPost(\Lychen\FloraApiSdk\Generated\Model\CharacteristicCharacteristicPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCharacteristicsPost($requestBody, $accept));
    }
    /**
     * Removes the Characteristic resource.
     * @param string $uuid Characteristic identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCharacteristicsUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiCharacteristicsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCharacteristicsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Characteristic resource.
     * @param string $uuid Characteristic identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCharacteristicsUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CharacteristicJsonld
     */
    public function apiCharacteristicsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCharacteristicsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Characteristic resource.
     * @param string $uuid Characteristic identifier
     * @param \Lychen\FloraApiSdk\Generated\Model\CharacteristicCharacteristicPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCharacteristicsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCharacteristicsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCharacteristicsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CharacteristicJsonld
     */
    public function apiCharacteristicsUuidPatch(string $uuid, \Lychen\FloraApiSdk\Generated\Model\CharacteristicCharacteristicPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCharacteristicsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of ConsumptionMethod resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiConsumptionMethodsGetResponse200
     */
    public function apiConsumptionMethodsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsGetCollection($queryParameters));
    }
    /**
     * Creates a ConsumptionMethod resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodPostConsumptionMethodPostOutput
     */
    public function apiConsumptionMethodsPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsPost($requestBody, $accept));
    }
    /**
     * Removes the ConsumptionMethod resource.
     * @param string $uuid ConsumptionMethod identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiConsumptionMethodsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a ConsumptionMethod resource.
     * @param string $uuid ConsumptionMethod identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodGet
     */
    public function apiConsumptionMethodsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsUuidGet($uuid, $accept));
    }
    /**
     * Updates the ConsumptionMethod resource.
     * @param string $uuid ConsumptionMethod identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodPatchConsumptionMethodPatchOutput
     */
    public function apiConsumptionMethodsUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Cultivation resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiCultivationsGetResponse200
     */
    public function apiCultivationsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsGetCollection($queryParameters));
    }
    /**
     * Creates a Cultivation resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationPostCultivationPostOutput
     */
    public function apiCultivationsPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsPost($requestBody, $accept));
    }
    /**
     * Removes the Cultivation resource.
     * @param string $uuid Cultivation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiCultivationsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Cultivation resource.
     * @param string $uuid Cultivation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationGet
     */
    public function apiCultivationsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Cultivation resource.
     * @param string $uuid Cultivation identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationPatchCultivationPatchOutput
     */
    public function apiCultivationsUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Exposure resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiExposuresGetResponse200
     */
    public function apiExposuresGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresGetCollection($queryParameters));
    }
    /**
     * Creates a Exposure resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposurePostExposurePostOutput
     */
    public function apiExposuresPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresPost($requestBody, $accept));
    }
    /**
     * Removes the Exposure resource.
     * @param string $uuid Exposure identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiExposuresUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Exposure resource.
     * @param string $uuid Exposure identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposureGet
     */
    public function apiExposuresUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresUuidGet($uuid, $accept));
    }
    /**
     * Updates the Exposure resource.
     * @param string $uuid Exposure identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposurePatchExposurePatchOutput
     */
    public function apiExposuresUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Family resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiFamiliesGetResponse200
     */
    public function apiFamiliesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesGetCollection($queryParameters));
    }
    /**
     * Creates a Family resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyPostFamilyPostOutput
     */
    public function apiFamiliesPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesPost($requestBody, $accept));
    }
    /**
     * Removes the Family resource.
     * @param string $uuid Family identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiFamiliesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Family resource.
     * @param string $uuid Family identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyGet
     */
    public function apiFamiliesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesUuidGet($uuid, $accept));
    }
    /**
     * Updates the Family resource.
     * @param string $uuid Family identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyPatchFamilyPatchOutput
     */
    public function apiFamiliesUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of LunarType resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiLunarTypesGetResponse200
     */
    public function apiLunarTypesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesGetCollection($queryParameters));
    }
    /**
     * Creates a LunarType resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypePostLunarTypePostOutput
     */
    public function apiLunarTypesPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesPost($requestBody, $accept));
    }
    /**
     * Removes the LunarType resource.
     * @param string $uuid LunarType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLunarTypesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a LunarType resource.
     * @param string $uuid LunarType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypeGet
     */
    public function apiLunarTypesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesUuidGet($uuid, $accept));
    }
    /**
     * Updates the LunarType resource.
     * @param string $uuid LunarType identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypePatchLunarTypePatchOutput
     */
    public function apiLunarTypesUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Maturity resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiMaturitiesGetResponse200
     */
    public function apiMaturitiesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesGetCollection($queryParameters));
    }
    /**
     * Creates a Maturity resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityPostMaturityPostOutput
     */
    public function apiMaturitiesPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesPost($requestBody, $accept));
    }
    /**
     * Removes the Maturity resource.
     * @param string $uuid Maturity identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiMaturitiesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Maturity resource.
     * @param string $uuid Maturity identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityGet
     */
    public function apiMaturitiesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesUuidGet($uuid, $accept));
    }
    /**
     * Updates the Maturity resource.
     * @param string $uuid Maturity identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityPatchMaturityPatchOutput
     */
    public function apiMaturitiesUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Part resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiPartsGetResponse200
     */
    public function apiPartsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsGetCollection($queryParameters));
    }
    /**
     * Creates a Part resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartPostPartPostOutput
     */
    public function apiPartsPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsPost($requestBody, $accept));
    }
    /**
     * Removes the Part resource.
     * @param string $uuid Part identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiPartsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Part resource.
     * @param string $uuid Part identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartGet
     */
    public function apiPartsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Part resource.
     * @param string $uuid Part identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartPatchPartPatchOutput
     */
    public function apiPartsUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Plant resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiPlantsGetResponse200
     */
    public function apiPlantsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsGetCollection($queryParameters));
    }
    /**
     * Creates a Plant resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantPostPlantPostOutput
     */
    public function apiPlantsPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsPost($requestBody, $accept));
    }
    /**
     * Removes the Plant resource.
     * @param string $uuid Plant identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiPlantsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Plant resource.
     * @param string $uuid Plant identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantGet
     */
    public function apiPlantsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Plant resource.
     * @param string $uuid Plant identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantPatchPlantPatchOutput
     */
    public function apiPlantsUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of PlantPart resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiPlantPartsGetResponse200
     */
    public function apiPlantPartsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsGetCollection($queryParameters));
    }
    /**
     * Creates a PlantPart resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartPostPlantPartPostOutput
     */
    public function apiPlantPartsPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsPost($requestBody, $accept));
    }
    /**
     * Removes the PlantPart resource.
     * @param string $uuid PlantPart identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiPlantPartsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a PlantPart resource.
     * @param string $uuid PlantPart identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartGet
     */
    public function apiPlantPartsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsUuidGet($uuid, $accept));
    }
    /**
     * Updates the PlantPart resource.
     * @param string $uuid PlantPart identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartPatchPlantPartPatchOutput
     */
    public function apiPlantPartsUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of SeedLibrary resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiSeedLibrariesGetResponse200
     */
    public function apiSeedLibrariesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLibrariesGetCollection($queryParameters));
    }
    /**
     * Creates a SeedLibrary resource.
     * @param \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLibrariesPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLibrariesPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLibraryJsonld
     */
    public function apiSeedLibrariesPost(\Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLibrariesPost($requestBody, $accept));
    }
    /**
     * Removes the SeedLibrary resource.
     * @param string $uuid SeedLibrary identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLibrariesUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSeedLibrariesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLibrariesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a SeedLibrary resource.
     * @param string $uuid SeedLibrary identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLibrariesUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLibraryJsonld
     */
    public function apiSeedLibrariesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLibrariesUuidGet($uuid, $accept));
    }
    /**
     * Updates the SeedLibrary resource.
     * @param string $uuid SeedLibrary identifier
     * @param \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLibrariesUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLibrariesUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLibrariesUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLibraryJsonld
     */
    public function apiSeedLibrariesUuidPatch(string $uuid, \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLibrariesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of SeedLot resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiSeedLotsGetResponse200
     */
    public function apiSeedLotsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsGetCollection($queryParameters));
    }
    /**
     * Creates a SeedLot resource.
     * @param \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld
     */
    public function apiSeedLotsPost(\Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsPost($requestBody, $accept));
    }
    /**
     * Retrieves the places and transitions of the SeedLot workflow.
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsworkflowGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLotWorkflowDefinitionJsonld
     */
    public function apiSeedLotsworkflowGet(array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsworkflowGet($accept));
    }
    /**
     * Removes the SeedLot resource.
     * @param string $uuid SeedLot identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSeedLotsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a SeedLot resource.
     * @param string $uuid SeedLot identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld
     */
    public function apiSeedLotsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsUuidGet($uuid, $accept));
    }
    /**
     * Updates the SeedLot resource.
     * @param string $uuid SeedLot identifier
     * @param \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld
     */
    public function apiSeedLotsUuidPatch(string $uuid, \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Updates the SeedLot resource.
     * @param string $uuid SeedLot identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidgivePatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidgivePatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidgivePatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld
     */
    public function apiSeedLotsUuidgivePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsUuidgivePatch($uuid, $accept));
    }
    /**
     * Updates the SeedLot resource.
     * @param string $uuid SeedLot identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidreleasePatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidreleasePatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidreleasePatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld
     */
    public function apiSeedLotsUuidreleasePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsUuidreleasePatch($uuid, $accept));
    }
    /**
     * Updates the SeedLot resource.
     * @param string $uuid SeedLot identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidreservePatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidreservePatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSeedLotsUuidreservePatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld
     */
    public function apiSeedLotsUuidreservePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSeedLotsUuidreservePatch($uuid, $accept));
    }
    /**
     * Retrieves the collection of SoilType resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiSoilTypesGetResponse200
     */
    public function apiSoilTypesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesGetCollection($queryParameters));
    }
    /**
     * Creates a SoilType resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypePostSoilTypePostOutput
     */
    public function apiSoilTypesPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesPost($requestBody, $accept));
    }
    /**
     * Removes the SoilType resource.
     * @param string $uuid SoilType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSoilTypesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a SoilType resource.
     * @param string $uuid SoilType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypeGet
     */
    public function apiSoilTypesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesUuidGet($uuid, $accept));
    }
    /**
     * Updates the SoilType resource.
     * @param string $uuid SoilType identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypePatchSoilTypePatchOutput
     */
    public function apiSoilTypesUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of Species resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ApiSpeciesGetResponse200
     */
    public function apiSpeciesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesGetCollection($queryParameters));
    }
    /**
     * Creates a Species resource.
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesPostBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesPostUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesPostSpeciesPostOutput
     */
    public function apiSpeciesPost(\stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesPost($requestBody, $accept));
    }
    /**
     * Removes the Species resource.
     * @param string $uuid Species identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUuidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSpeciesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Species resource.
     * @param string $uuid Species identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUuidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesGet
     */
    public function apiSpeciesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesUuidGet($uuid, $accept));
    }
    /**
     * Updates the Species resource.
     * @param string $uuid Species identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUuidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUuidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUuidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesPatchSpeciesPatchOutput
     */
    public function apiSpeciesUuidPatch(string $uuid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesUuidPatch($uuid, $requestBody, $accept));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Lychen\FloraApiSdk\Generated\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Lychen\FloraApiSdk\Generated\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}