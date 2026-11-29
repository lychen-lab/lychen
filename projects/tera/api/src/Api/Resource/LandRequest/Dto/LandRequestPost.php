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
 * Body of POST /api/land_requests: a draft of the current person (LandRequestLinkPersonListener).
 */
#[Map(target: LandRequest::class)]
final class LandRequestPost
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $title;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $message = null;

    public ?int $minimumSurfaceWanted = null;

    #[Assert\Choice(choices: GardeningLevel::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public string $gardeningLevel = GardeningLevel::BEGINNER;

    public bool $hasTools = false;

    #[Assert\Choice(choices: LandInteractionMode::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandInteractionMode::ALL])]
    public string $preferredInteractionMode = LandInteractionMode::NO_PREFERENCE;

    public bool $supportsLocalFoodSecurity = false;

    /**
     * @var list<string>|null
     */
    #[Assert\Choice(choices: LandSharingCondition::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandSharingCondition::ALL]])]
    public ?array $sharingConditions = null;
}
