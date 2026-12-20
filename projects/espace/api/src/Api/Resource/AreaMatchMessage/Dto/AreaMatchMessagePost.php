<?php

namespace App\Api\Resource\AreaMatchMessage\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class AreaMatchMessagePost
{
    #[Assert\NotBlank(normalizer: 'trim')]
    #[Assert\Length(max: 2000, normalizer: 'trim')]
    public string $content = '';
}
