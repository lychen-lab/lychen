<?php

namespace App\Api\Resource\AreaMatch\Dto;

use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A contact request: to a published proposal of someone else, with the requester's first words,
 * and optionally the request of theirs it answers.
 */
final class AreaMatchPost
{
    #[Assert\NotNull]
    public ?Uuid $proposal = null;

    /** One of the requester's own requests, still open. */
    public ?Uuid $request = null;

    #[Assert\NotBlank(normalizer: 'trim')]
    #[Assert\Length(min: 20, max: 1000, normalizer: 'trim')]
    public string $introduction = '';
}
