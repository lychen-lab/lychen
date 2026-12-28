<?php

namespace App\Api\Resource\AreaProposalPhoto\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Where a ready photo goes among the proposal's ready ones, from 0 (the cover); past the last,
 * it becomes the last.
 */
final class AreaProposalPhotoMove
{
    #[Assert\NotNull]
    #[Assert\PositiveOrZero]
    public int $position;
}
