<?php

namespace App\Api\Resource\LandRequest\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Constant\GardeningLevel;
use App\Constant\LandInteractionMode;
use App\Constant\LandSharingCondition;
use App\Entity\LandRequest;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/land_requests/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: LandRequest::class)]
final class LandRequestPatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $title;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $message;

    public ?int $minimumSurfaceWanted;

    #[Assert\Choice(choices: GardeningLevel::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public string $gardeningLevel;

    public bool $hasTools;

    #[Assert\Choice(choices: LandInteractionMode::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandInteractionMode::ALL])]
    public string $preferredInteractionMode;

    public bool $supportsLocalFoodSecurity;

    /**
     * @var list<string>|null
     */
    #[Assert\Choice(choices: LandSharingCondition::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandSharingCondition::ALL]])]
    public ?array $sharingConditions;
}
