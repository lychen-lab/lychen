<?php

namespace App\Api\Resource\LandHarvestEntry\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Constant\HarvestQuality;
use App\Entity\LandHarvestEntry;
use App\Validator\PlantExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/land_harvest_entries/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: LandHarvestEntry::class)]
final class LandHarvestEntryPatch
{
    #[Assert\GreaterThan(0)]
    public int $weight;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $notes;

    #[Assert\LessThanOrEqual('today')]
    public \DateTimeImmutable $harvestedAt;

    #[Assert\Choice(choices: HarvestQuality::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => HarvestQuality::ALL, 'example' => HarvestQuality::GOOD])]
    public string $quality;

    #[PlantExists]
    public Uuid $plantId;
}
