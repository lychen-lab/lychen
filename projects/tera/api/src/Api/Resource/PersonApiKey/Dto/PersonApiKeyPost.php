<?php

namespace App\Api\Resource\PersonApiKey\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Entity\PersonApiKey;
use App\Security\Constant\PersonPermission;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/person_api_keys.
 */
#[Map(target: PersonApiKey::class)]
final class PersonApiKeyPost
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    /**
     * @var list<string>
     */
    #[Assert\Choice(choices: PersonPermission::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => PersonPermission::ALL]])]
    public array $permissions = [];
}
