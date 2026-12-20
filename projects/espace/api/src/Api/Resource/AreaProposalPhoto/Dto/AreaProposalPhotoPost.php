<?php

namespace App\Api\Resource\AreaProposalPhoto\Dto;

use App\Storage\PhotoRules;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The photo its owner is about to upload: what the upload URL will only accept.
 */
final class AreaProposalPhotoPost
{
    #[Assert\NotBlank]
    #[Assert\Choice(choices: PhotoRules::CONTENT_TYPE_VALUES)]
    public string $contentType;

    /**
     * In bytes.
     */
    #[Assert\NotNull]
    #[Assert\Range(min: 1, max: PhotoRules::MAX_SIZE)]
    public int $size;
}
