<?php

namespace App\Api\Resource\AreaProposalPhoto;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use App\Api\Resource\AreaProposalPhoto\Dto\AreaProposalPhotoMove;
use App\Api\State\Photo\ConfirmPhotoProcessor;
use App\Api\State\Photo\MovePhotoProcessor;
use App\Api\State\Photo\RemovePhotoProcessor;
use App\Api\Trait\UninitializedUuidIdentifierProperty;
use App\Api\Transform\PhotoDownloadUrl;
use App\Api\Transform\PhotoUploadUrl;
use App\Entity\AreaProposalPhoto as AreaProposalPhotoEntity;
use App\Entity\Enum\PhotoStatus;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * A photo of a proposal, as its owner manages it: they add one with
 * `POST /api/area_proposals/{uuid}/photos`, which answers with its `uploadUrl`, PUT the file
 * there, straight to the storage, then confirm it here. Only its owner reaches it, and only
 * while the proposal is a draft (AreaProposalPhotoOwnerExtension, PhotoDraftGuard). Everyone
 * else sees the ready photos in the proposal's `photos`.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: AreaProposalPhotoEntity::class),
)]
#[Get]
#[Patch(
    uriTemplate: '/area_proposal_photos/{uuid}/confirm',
    openapi: new OpenApiOperation(summary: 'Checks the file uploaded to the photo\'s uploadUrl and shows it (owner only, draft only).'),
    input: false,
    map: false,
    processor: ConfirmPhotoProcessor::class,
)]
#[Patch(
    openapi: new OpenApiOperation(summary: 'Moves a ready photo among the proposal\'s ones (owner only, draft only).'),
    input: AreaProposalPhotoMove::class,
    map: false,
    processor: MovePhotoProcessor::class,
)]
#[Delete(map: false, processor: RemovePhotoProcessor::class)]
#[Map(source: AreaProposalPhotoEntity::class)]
final class AreaProposalPhoto
{
    use UninitializedUuidIdentifierProperty;

    public ?PhotoStatus $status = null;
    public ?string $contentType = null;
    public ?int $size = null;
    public ?int $position = null;

    /**
     * Where to PUT the file, with its contentType as Content-Type, while the photo is pending:
     * for 15 minutes. Confirming the photo checks that the file is the one announced.
     */
    #[Map(source: 'objectKey', transform: PhotoUploadUrl::class)]
    public ?string $uploadUrl = null;

    /**
     * Where to see it once ready: for an hour.
     */
    #[Map(source: 'objectKey', transform: PhotoDownloadUrl::class)]
    public ?string $url = null;
}
