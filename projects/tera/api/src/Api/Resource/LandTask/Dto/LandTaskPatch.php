<?php

namespace App\Api\Resource\LandTask\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Entity\LandTask;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/land_tasks/{uuid} (merge-patch: absent properties are left as they are;
 * `landArea: null` takes the task out of its area).
 */
#[Map(target: LandTask::class)]
final class LandTaskPatch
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
    public ?array $content;

    public ?\DateTime $startDate;

    public ?\DateTime $dueDate;

    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public ?Uuid $landArea;
}
