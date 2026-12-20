<?php

namespace Lychen\EspaceApiSdk\Generated;

class Client extends \Lychen\EspaceApiSdk\Generated\Runtime\Client\Client
{
    /**
     * Retrieves the collection of AreaActivity resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     * } $queryParameters
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaActivitiesGetResponse200
     */
    public function apiAreaActivitiesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaActivitiesGetCollection($queryParameters));
    }
    /**
     * Creates a AreaActivity resource.
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaActivitiesPostBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaActivitiesPostUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaActivityJsonld
     */
    public function apiAreaActivitiesPost(\Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaActivitiesPost($requestBody, $accept));
    }
    /**
     * Removes the AreaActivity resource.
     * @param string $uuid AreaActivity identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaActivitiesUuidDeleteNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiAreaActivitiesUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaActivitiesUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a AreaActivity resource.
     * @param string $uuid AreaActivity identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaActivitiesUuidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaActivityJsonld
     */
    public function apiAreaActivitiesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaActivitiesUuidGet($uuid, $accept));
    }
    /**
     * Updates the AreaActivity resource.
     * @param string $uuid AreaActivity identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaActivitiesUuidPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaActivitiesUuidPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaActivitiesUuidPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaActivityJsonld
     */
    public function apiAreaActivitiesUuidPatch(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaActivitiesUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Retrieves the collection of AreaMatch resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "role"?: string, //owner: the contacts the user received, on their proposals; requester: those they asked for
     *    "place"?: string|array, //Filter by workflow place
     *    "order[createdAt]"?: string, //AreaMatch order[createdAt]
     * } $queryParameters
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaMatchesGetResponse200
     */
    public function apiAreaMatchesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesGetCollection($queryParameters));
    }
    /**
     * Asks a published AreaProposal's owner for a contact, with the first words they read (10 a day at most).
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesPostBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesPostUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    public function apiAreaMatchesPost(\Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesPost($requestBody, $accept));
    }
    /**
     * Counts the user's AreaMatches by workflow place, under the role filter of the collection.
     * @param array{
     *    "role"?: string, //owner: the contacts the user received, on their proposals; requester: those they asked for
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesplaceCountsGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchCountsJsonld
     */
    public function apiAreaMatchesplaceCountsGet(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesplaceCountsGet($queryParameters, $accept));
    }
    /**
     * Retrieves a AreaMatch resource.
     * @param string $uuid AreaMatch identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    public function apiAreaMatchesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesUuidGet($uuid, $accept));
    }
    /**
     * Accepts the contact: both parties may then write (the proposal's owner only).
     * @param string $uuid AreaMatch identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidacceptPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    public function apiAreaMatchesUuidacceptPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesUuidacceptPatch($uuid, $accept));
    }
    /**
     * Confirms the agreement of an accepted contact, which closes the request it answers (the requester only).
     * @param string $uuid AreaMatch identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidagreePatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidagreePatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidagreePatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    public function apiAreaMatchesUuidagreePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesUuidagreePatch($uuid, $accept));
    }
    /**
     * Withdraws the contact, requested or accepted (the requester only).
     * @param string $uuid AreaMatch identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidcancelPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidcancelPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidcancelPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    public function apiAreaMatchesUuidcancelPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesUuidcancelPatch($uuid, $accept));
    }
    /**
     * Declines the contact (the proposal's owner only).
     * @param string $uuid AreaMatch identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuiddeclinePatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuiddeclinePatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuiddeclinePatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    public function apiAreaMatchesUuiddeclinePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesUuiddeclinePatch($uuid, $accept));
    }
    /**
     * Writes to the other party of an accepted contact (2,000 characters at most).
     * @param string $uuid AreaMatch identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessagePost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidmessagesPostUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld
     */
    public function apiAreaMatchesUuidmessagesPost(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessagePost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesUuidmessagesPost($uuid, $requestBody, $accept));
    }
    /**
     * Marks the other party's messages of the contact as read by the user.
     * @param string $uuid AreaMatch identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidreadPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidreadPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchesUuidreadPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld
     */
    public function apiAreaMatchesUuidreadPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchesUuidreadPatch($uuid, $accept));
    }
    /**
     * Retrieves the collection of AreaMatchMessage resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "match"?: string|array, //The contact whose messages to list
     *    "order[createdAt]"?: string, //desc: the newest first, for a conversation that loads its older messages page after page
     * } $queryParameters
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaMatchMessagesGetResponse200
     */
    public function apiAreaMatchMessagesGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchMessagesGetCollection($queryParameters));
    }
    /**
     * Retrieves a AreaMatchMessage resource.
     * @param string $uuid AreaMatchMessage identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaMatchMessagesUuidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaMatchMessageJsonld
     */
    public function apiAreaMatchMessagesUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaMatchMessagesUuidGet($uuid, $accept));
    }
    /**
     * Retrieves the collection of AreaProposal resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "place"?: string|array, //Filter by workflow place
     *    "mine"?: bool, //true: only the current user's own, whatever their place; false: all but theirs
     *    "activity"?: string|array, //Filter by activity code
     *    "city"?: string|array, //Filter by city (partial, case-insensitive)
     *    "areaType"?: string|array, //Filter by kind of space
     *    "surfaceToShare[gt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[gte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[ne]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[between]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "near"?: string, //latitude,longitude: only the listings within radius km of this point, each with its distance
     *    "radius"?: int, //The radius of near, in km
     *    "order[createdAt]"?: string, //AreaProposal order[createdAt]
     * } $queryParameters
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaProposalsGetResponse200
     */
    public function apiAreaProposalsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsGetCollection($queryParameters));
    }
    /**
     * Creates a AreaProposal resource.
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsPostBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsPostUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld
     */
    public function apiAreaProposalsPost(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsPost($requestBody, $accept));
    }
    /**
     * Counts the AreaProposals the user may see by workflow place, under the filters of the collection.
     * @param array{
     *    "mine"?: bool, //true: only the current user's own, whatever their place; false: all but theirs
     *    "activity"?: string|array, //Filter by activity code
     *    "city"?: string|array, //Filter by city (partial, case-insensitive)
     *    "areaType"?: string|array, //Filter by kind of space
     *    "surfaceToShare[gt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[gte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[ne]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[between]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "near"?: string, //latitude,longitude: only the listings within radius km of this point, each with its distance
     *    "radius"?: int, //The radius of near, in km
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsplaceCountsGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalCountsJsonld
     */
    public function apiAreaProposalsplaceCountsGet(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsplaceCountsGet($queryParameters, $accept));
    }
    /**
     * Removes the AreaProposal resource.
     * @param string $uuid AreaProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidDeleteNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiAreaProposalsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a AreaProposal resource.
     * @param string $uuid AreaProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld
     */
    public function apiAreaProposalsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidGet($uuid, $accept));
    }
    /**
     * Updates the AreaProposal resource.
     * @param string $uuid AreaProposal identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld
     */
    public function apiAreaProposalsUuidPatch(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Archives the AreaProposal (owner only).
     * @param string $uuid AreaProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidarchivePatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidarchivePatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidarchivePatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld
     */
    public function apiAreaProposalsUuidarchivePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidarchivePatch($uuid, $accept));
    }
    /**
     * Adds a photo to the draft AreaProposal: answers with the URL to upload it to (owner only).
     * @param string $uuid AreaProposal identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidphotosPostBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidphotosPostUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld
     */
    public function apiAreaProposalsUuidphotosPost(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidphotosPost($uuid, $requestBody, $accept));
    }
    /**
     * Publishes the AreaProposal waiting for verification (moderators only).
     * @param string $uuid AreaProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidpublishPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidpublishPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidpublishPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld
     */
    public function apiAreaProposalsUuidpublishPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidpublishPatch($uuid, $accept));
    }
    /**
     * Sends the AreaProposal back to its owner as a draft, with the reason (moderators only).
     * @param string $uuid AreaProposal identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalRejectJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidrejectPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidrejectPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidrejectPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld
     */
    public function apiAreaProposalsUuidrejectPatch(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalRejectJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidrejectPatch($uuid, $requestBody, $accept));
    }
    /**
     * Submits the draft AreaProposal to moderation (owner only).
     * @param string $uuid AreaProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidsubmitPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidsubmitPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidsubmitPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld
     */
    public function apiAreaProposalsUuidsubmitPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidsubmitPatch($uuid, $accept));
    }
    /**
     * Retrieves the Mermaid diagram of the AreaProposal workflow, current place outlined.
     * @param string $uuid AreaProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalsUuidworkflowMermaidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalWorkflowDiagramJsonld
     */
    public function apiAreaProposalsUuidworkflowMermaidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalsUuidworkflowMermaidGet($uuid, $accept));
    }
    /**
     * Removes the AreaProposalPhoto resource.
     * @param string $uuid AreaProposalPhoto identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidDeleteNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiAreaProposalPhotosUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalPhotosUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a AreaProposalPhoto resource.
     * @param string $uuid AreaProposalPhoto identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalPhotoJsonld
     */
    public function apiAreaProposalPhotosUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalPhotosUuidGet($uuid, $accept));
    }
    /**
     * Moves a ready photo among the proposal's ones (owner only, draft only).
     * @param string $uuid AreaProposalPhoto identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaProposalPhotoAreaProposalPhotoMoveJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalPhotoJsonld
     */
    public function apiAreaProposalPhotosUuidPatch(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaProposalPhotoAreaProposalPhotoMoveJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalPhotosUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Checks the file uploaded to the photo's uploadUrl and shows it (owner only, draft only).
     * @param string $uuid AreaProposalPhoto identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidconfirmPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidconfirmPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaProposalPhotosUuidconfirmPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaProposalPhotoJsonld
     */
    public function apiAreaProposalPhotosUuidconfirmPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaProposalPhotosUuidconfirmPatch($uuid, $accept));
    }
    /**
     * Retrieves the collection of AreaRequest resources.
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "place"?: string|array, //Filter by workflow place
     *    "mine"?: bool, //true: only the current user's own, whatever their place; false: all but theirs
     *    "activity"?: string|array, //Filter by activity code
     *    "city"?: string|array, //Filter by city (partial, case-insensitive)
     *    "near"?: string, //latitude,longitude: only the listings within radius km of this point, each with its distance
     *    "radius"?: int, //The radius of near, in km
     *    "order[createdAt]"?: string, //AreaRequest order[createdAt]
     * } $queryParameters
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\ApiAreaRequestsGetResponse200
     */
    public function apiAreaRequestsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsGetCollection($queryParameters));
    }
    /**
     * Creates a AreaRequest resource.
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsPostBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsPostUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld
     */
    public function apiAreaRequestsPost(\Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsPost($requestBody, $accept));
    }
    /**
     * Counts the AreaRequests the user may see by workflow place, under the filters of the collection.
     * @param array{
     *    "mine"?: bool, //true: only the current user's own, whatever their place; false: all but theirs
     *    "activity"?: string|array, //Filter by activity code
     *    "city"?: string|array, //Filter by city (partial, case-insensitive)
     *    "near"?: string, //latitude,longitude: only the listings within radius km of this point, each with its distance
     *    "radius"?: int, //The radius of near, in km
     * } $queryParameters
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsplaceCountsGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestCountsJsonld
     */
    public function apiAreaRequestsplaceCountsGet(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsplaceCountsGet($queryParameters, $accept));
    }
    /**
     * Removes the AreaRequest resource.
     * @param string $uuid AreaRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidDeleteNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return null
     */
    public function apiAreaRequestsUuidDelete(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidDelete($uuid, $accept));
    }
    /**
     * Retrieves a AreaRequest resource.
     * @param string $uuid AreaRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld
     */
    public function apiAreaRequestsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidGet($uuid, $accept));
    }
    /**
     * Updates the AreaRequest resource.
     * @param string $uuid AreaRequest identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPatchJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld
     */
    public function apiAreaRequestsUuidPatch(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPatchJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidPatch($uuid, $requestBody, $accept));
    }
    /**
     * Activates the AreaRequest waiting for validation (moderators only).
     * @param string $uuid AreaRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidapprovePatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidapprovePatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidapprovePatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld
     */
    public function apiAreaRequestsUuidapprovePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidapprovePatch($uuid, $accept));
    }
    /**
     * Archives the AreaRequest (owner only).
     * @param string $uuid AreaRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidarchivePatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidarchivePatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidarchivePatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld
     */
    public function apiAreaRequestsUuidarchivePatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidarchivePatch($uuid, $accept));
    }
    /**
     * Sends the AreaRequest back to its owner as a draft, with the reason (moderators only).
     * @param string $uuid AreaRequest identifier
     * @param \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestRejectJsonMergePatch $requestBody
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidrejectPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidrejectPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidrejectPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld
     */
    public function apiAreaRequestsUuidrejectPatch(string $uuid, \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestRejectJsonMergePatch $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidrejectPatch($uuid, $requestBody, $accept));
    }
    /**
     * Submits the draft AreaRequest to moderation (owner only).
     * @param string $uuid AreaRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidsubmitPatchBadRequestException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidsubmitPatchUnprocessableEntityException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidsubmitPatchNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld
     */
    public function apiAreaRequestsUuidsubmitPatch(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidsubmitPatch($uuid, $accept));
    }
    /**
     * Retrieves the Mermaid diagram of the AreaRequest workflow, current place outlined.
     * @param string $uuid AreaRequest identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiAreaRequestsUuidworkflowMermaidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\AreaRequestWorkflowDiagramJsonld
     */
    public function apiAreaRequestsUuidworkflowMermaidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiAreaRequestsUuidworkflowMermaidGet($uuid, $accept));
    }
    /**
     * Retrieves a MercureSubscription resource.
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiMercureSubscriptionGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\MercureSubscriptionJsonld
     */
    public function apiMercureSubscriptionGet(array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiMercureSubscriptionGet($accept));
    }
    /**
     * Retrieves the published AreaProposals, as anyone may read them (no authentication).
     * @param array{
     *    "page"?: int, //The collection page number
     *    "itemsPerPage"?: int, //The number of items per page
     *    "pagination"?: bool, //Enable or disable pagination
     *    "activity"?: string|array, //Filter by activity code
     *    "city"?: string|array, //Filter by city (partial, case-insensitive)
     *    "areaType"?: string|array, //Filter by kind of space
     *    "surfaceToShare[gt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[gte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lt]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[lte]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[ne]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "surfaceToShare[between]"?: string, //Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)
     *    "near"?: string, //latitude,longitude: only the listings within radius km of this point, each with its distance
     *    "radius"?: int, //The radius of near, in km
     *    "order[createdAt]"?: string, //PublicAreaProposal order[createdAt]
     * } $queryParameters
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\ApiPublicAreaProposalsGetResponse200
     */
    public function apiPublicareaProposalsGetCollection(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiPublicareaProposalsGetCollection($queryParameters));
    }
    /**
     * Retrieves a published AreaProposal, as anyone may read it (no authentication).
     * @param string $uuid PublicAreaProposal identifier
     * @param array $accept Accept content header application/ld+json|application/problem+json|application/json
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\ApiPublicareaProposalsUuidGetNotFoundException
     * @throws \Lychen\EspaceApiSdk\Generated\Exception\BadResponseException
     *
     * @return \Lychen\EspaceApiSdk\Generated\Model\PublicAreaProposalJsonld
     */
    public function apiPublicareaProposalsUuidGet(string $uuid, array $accept = [])
    {
        return $this->executeEndpoint(new \Lychen\EspaceApiSdk\Generated\Endpoint\ApiPublicareaProposalsUuidGet($uuid, $accept));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Lychen\EspaceApiSdk\Generated\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Lychen\EspaceApiSdk\Generated\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}