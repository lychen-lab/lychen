<?php

namespace App\Api\Resource\LandTask\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Entity\LandTask;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_tasks.
 */
#[Map(target: LandTask::class)]
final class LandTaskPost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $title;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $content = null;

    public ?\DateTime $startDate = null;

    public ?\DateTime $dueDate = null;

    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public ?Uuid $landArea = null;

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
