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
     * Retrieves the collection of Harvest resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "mushroomLog"?: string, //Filter by mushroom log uuid
     *    "mushroomLog[]"?: array, //Filter by mushroom log uuid
     *    "harvestedAt[after]"?: string, //Filter by harvest day
     *    "harvestedAt[before]"?: string, //Filter by harvest day
     *    "harvestedAt[strictly_after]"?: string, //Filter by harvest day
     *    "harvestedAt[strictly_before]"?: string, //Filter by harvest day
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiHarvestsGetResponse200
     */
    public function apiHarvestsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiHarvestsGetCollection($queryParameters));
    }
    /**
     * Creates a Harvest resource.
     * @param \Lychen\MykoApiSdk\Generated\Model\HarvestHarvestPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiHarvestsPostBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiHarvestsPostUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\HarvestJsonld
     */
    public function apiHarvestsPost(\Lychen\MykoApiSdk\Generated\Model\HarvestHarvestPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiHarvestsPost($requestBody, $accept));
    }
    /**
     * Removes the Harvest resource.
     * @param string $uuid Harvest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiHarvestsUuidDeleteNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiHarvestsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiHarvestsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Harvest resource.
     * @param string $uuid Harvest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiHarvestsUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\HarvestJsonld
     */
    public function apiHarvestsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiHarvestsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Harvest resource.
     * @param string $uuid Harvest identifier
     * @param \Lychen\MykoApiSdk\Generated\Model\HarvestHarvestPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiHarvestsUuidPatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiHarvestsUuidPatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiHarvestsUuidPatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\HarvestJsonld
     */
    public function apiHarvestsUuidPatch(string $uuid, \Lychen\MykoApiSdk\Generated\Model\HarvestHarvestPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiHarvestsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of HarvestStat resources.
     * @param array{
     *    "pagination"?: bool, //Enable or disable pagination
     *    "groupBy": string, //What the harvests are totalled by
     *    "from"?: string, //First harvest day, inclusive (YYYY-MM-DD)
     *    "to"?: string, //Last harvest day, inclusive (YYYY-MM-DD)
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiHarvestStatsGetResponse200
     */
    public function apiHarvestStatsGetCollection(array $queryParameters)
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiHarvestStatsGetCollection($queryParameters));
    }
    /**
     * Retrieves the collection of Inoculation resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "mushroomLog"?: string, //Filter by mushroom log uuid
     *    "mushroomLog[]"?: array, //Filter by mushroom log uuid
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiInoculationsGetResponse200
     */
    public function apiInoculationsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiInoculationsGetCollection($queryParameters));
    }
    /**
     * Creates a Inoculation resource.
     * @param \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiInoculationsPostBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiInoculationsPostUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\InoculationJsonld
     */
    public function apiInoculationsPost(\Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiInoculationsPost($requestBody, $accept));
    }
    /**
     * Removes the Inoculation resource.
     * @param string $uuid Inoculation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiInoculationsUuidDeleteNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiInoculationsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiInoculationsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a Inoculation resource.
     * @param string $uuid Inoculation identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiInoculationsUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\InoculationJsonld
     */
    public function apiInoculationsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiInoculationsUuidGet($uuid, $accept));
    }
    /**
     * Updates the Inoculation resource.
     * @param string $uuid Inoculation identifier
     * @param \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiInoculationsUuidPatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiInoculationsUuidPatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiInoculationsUuidPatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\InoculationJsonld
     */
    public function apiInoculationsUuidPatch(string $uuid, \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiInoculationsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of JournalEntry resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "mushroomLog"?: string, //Filter by mushroom log uuid
     *    "mushroomLog[]"?: array, //Filter by mushroom log uuid
     *    "kind"?: string, //Filter by kind
     *    "kind[]"?: array, //Filter by kind
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiJournalEntriesGetResponse200
     */
    public function apiJournalEntriesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiJournalEntriesGetCollection($queryParameters));
    }
    /**
     * Creates a JournalEntry resource.
     * @param \Lychen\MykoApiSdk\Generated\Model\JournalEntryJournalEntryPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesPostBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesPostUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\JournalEntryJsonld
     */
    public function apiJournalEntriesPost(\Lychen\MykoApiSdk\Generated\Model\JournalEntryJournalEntryPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiJournalEntriesPost($requestBody, $accept));
    }
    /**
     * Removes the JournalEntry resource.
     * @param string $uuid JournalEntry identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidDeleteNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiJournalEntriesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiJournalEntriesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a JournalEntry resource.
     * @param string $uuid JournalEntry identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\JournalEntryJsonld
     */
    public function apiJournalEntriesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiJournalEntriesUuidGet($uuid, $accept));
    }
    /**
     * Updates the JournalEntry resource.
     * @param string $uuid JournalEntry identifier
     * @param \Lychen\MykoApiSdk\Generated\Model\JournalEntryJournalEntryPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidPatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidPatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiJournalEntriesUuidPatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\JournalEntryJsonld
     */
    public function apiJournalEntriesUuidPatch(string $uuid, \Lychen\MykoApiSdk\Generated\Model\JournalEntryJournalEntryPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiJournalEntriesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of MushroomLog resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "zone"?: string, //Filter by zone uuid
     *    "zone[]"?: array, //Filter by zone uuid
     *    "woodSpecies"?: string, //Filter by wood species uuid
     *    "woodSpecies[]"?: array, //Filter by wood species uuid
     *    "inoculation.strain"?: string, //Filter by the strain uuid of the inoculation
     *    "inoculation.strain[]"?: array, //Filter by the strain uuid of the inoculation
     *    "inoculation.strain.fungusSpecies"?: string, //Filter by the fungus species uuid of the inoculation's strain
     *    "inoculation.strain.fungusSpecies[]"?: array, //Filter by the fungus species uuid of the inoculation's strain
     *    "state"?: string, //Filter by state
     *    "state[]"?: array, //Filter by state
     *    "label"?: string, //Search in the label
     *    "label[]"?: array, //Search in the label
     * } $queryParameters
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\ApiMushroomLogsGetResponse200
     */
    public function apiMushroomLogsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiMushroomLogsGetCollection($queryParameters));
    }
    /**
     * Creates a MushroomLog resource.
     * @param \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsPostUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld
     */
    public function apiMushroomLogsPost(\Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiMushroomLogsPost($requestBody, $accept));
    }
    /**
     * Removes the MushroomLog resource.
     * @param string $uuid MushroomLog identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidDeleteNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiMushroomLogsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiMushroomLogsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a MushroomLog resource.
     * @param string $uuid MushroomLog identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidGetNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld
     */
    public function apiMushroomLogsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiMushroomLogsUuidGet($uuid, $accept));
    }
    /**
     * Updates the MushroomLog resource.
     * @param string $uuid MushroomLog identifier
     * @param \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidPatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidPatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidPatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld
     */
    public function apiMushroomLogsUuidPatch(string $uuid, \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiMushroomLogsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Updates the MushroomLog resource.
     * @param string $uuid MushroomLog identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidretirePatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidretirePatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidretirePatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld
     */
    public function apiMushroomLogsUuidretirePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiMushroomLogsUuidretirePatch($uuid, $accept));
    }
    /**
     * Updates the MushroomLog resource.
     * @param string $uuid MushroomLog identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidstartFruitingPatchBadRequestException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidstartFruitingPatchUnprocessableEntityException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\ApiMushroomLogsUuidstartFruitingPatchNotFoundException
     * @throws \Lychen\MykoApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld
     */
    public function apiMushroomLogsUuidstartFruitingPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\MykoApiSdk\Generated\Endpoint\ApiMushroomLogsUuidstartFruitingPatch($uuid, $accept));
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