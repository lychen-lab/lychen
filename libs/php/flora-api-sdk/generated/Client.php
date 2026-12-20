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
     * @param string $ulid ConsumptionMethod identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiConsumptionMethodsUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a ConsumptionMethod resource.
     * @param string $ulid ConsumptionMethod identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodGet
     */
    public function apiConsumptionMethodsUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsUlidGet($ulid, $accept));
    }
    /**
     * Updates the ConsumptionMethod resource.
     * @param string $ulid ConsumptionMethod identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiConsumptionMethodsUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodPatchConsumptionMethodPatchOutput
     */
    public function apiConsumptionMethodsUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiConsumptionMethodsUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid Cultivation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiCultivationsUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a Cultivation resource.
     * @param string $ulid Cultivation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationGet
     */
    public function apiCultivationsUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsUlidGet($ulid, $accept));
    }
    /**
     * Updates the Cultivation resource.
     * @param string $ulid Cultivation identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiCultivationsUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationPatchCultivationPatchOutput
     */
    public function apiCultivationsUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiCultivationsUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid Exposure identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiExposuresUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a Exposure resource.
     * @param string $ulid Exposure identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposureGet
     */
    public function apiExposuresUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresUlidGet($ulid, $accept));
    }
    /**
     * Updates the Exposure resource.
     * @param string $ulid Exposure identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiExposuresUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposurePatchExposurePatchOutput
     */
    public function apiExposuresUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiExposuresUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid Family identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiFamiliesUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a Family resource.
     * @param string $ulid Family identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyGet
     */
    public function apiFamiliesUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesUlidGet($ulid, $accept));
    }
    /**
     * Updates the Family resource.
     * @param string $ulid Family identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiFamiliesUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyPatchFamilyPatchOutput
     */
    public function apiFamiliesUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiFamiliesUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid LunarType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiLunarTypesUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a LunarType resource.
     * @param string $ulid LunarType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypeGet
     */
    public function apiLunarTypesUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesUlidGet($ulid, $accept));
    }
    /**
     * Updates the LunarType resource.
     * @param string $ulid LunarType identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiLunarTypesUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypePatchLunarTypePatchOutput
     */
    public function apiLunarTypesUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiLunarTypesUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid Maturity identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiMaturitiesUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a Maturity resource.
     * @param string $ulid Maturity identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityGet
     */
    public function apiMaturitiesUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesUlidGet($ulid, $accept));
    }
    /**
     * Updates the Maturity resource.
     * @param string $ulid Maturity identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiMaturitiesUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityPatchMaturityPatchOutput
     */
    public function apiMaturitiesUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiMaturitiesUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid Part identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiPartsUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a Part resource.
     * @param string $ulid Part identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartGet
     */
    public function apiPartsUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsUlidGet($ulid, $accept));
    }
    /**
     * Updates the Part resource.
     * @param string $ulid Part identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPartsUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartPatchPartPatchOutput
     */
    public function apiPartsUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPartsUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid Plant identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiPlantsUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a Plant resource.
     * @param string $ulid Plant identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantGet
     */
    public function apiPlantsUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsUlidGet($ulid, $accept));
    }
    /**
     * Updates the Plant resource.
     * @param string $ulid Plant identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantsUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantPatchPlantPatchOutput
     */
    public function apiPlantsUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantsUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid PlantPart identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiPlantPartsUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a PlantPart resource.
     * @param string $ulid PlantPart identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartGet
     */
    public function apiPlantPartsUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsUlidGet($ulid, $accept));
    }
    /**
     * Updates the PlantPart resource.
     * @param string $ulid PlantPart identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiPlantPartsUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartPatchPlantPartPatchOutput
     */
    public function apiPlantPartsUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiPlantPartsUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid SoilType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSoilTypesUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a SoilType resource.
     * @param string $ulid SoilType identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypeGet
     */
    public function apiSoilTypesUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesUlidGet($ulid, $accept));
    }
    /**
     * Updates the SoilType resource.
     * @param string $ulid SoilType identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSoilTypesUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypePatchSoilTypePatchOutput
     */
    public function apiSoilTypesUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSoilTypesUlidPatch($ulid, $requestBody, $accept));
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
     * @param string $ulid Species identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUlidDeleteNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiSpeciesUlidDelete(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesUlidDelete($ulid, $accept));
    }
    /**
     * Retrieves a Species resource.
     * @param string $ulid Species identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUlidGetNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesGet
     */
    public function apiSpeciesUlidGet(string $ulid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesUlidGet($ulid, $accept));
    }
    /**
     * Updates the Species resource.
     * @param string $ulid Species identifier
     * @param \stdClass $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUlidPatchBadRequestException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUlidPatchUnprocessableEntityException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\ApiSpeciesUlidPatchNotFoundException
     * @throws \Lychen\FloraApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesPatchSpeciesPatchOutput
     */
    public function apiSpeciesUlidPatch(string $ulid, \stdClass $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\FloraApiSdk\Generated\Endpoint\ApiSpeciesUlidPatch($ulid, $requestBody, $accept));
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