<?php

namespace App\Api\Resource\LandRole\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Entity\LandRole;
use App\Security\Constant\LandMemberPermission;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/land_roles/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: LandRole::class)]
final class LandRolePatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $name;

    /**
     * @var list<string>|null
     */
    #[Assert\Choice(choices: LandMemberPermission::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandMemberPermission::ALL]])]
    public ?array $permissions;
}
