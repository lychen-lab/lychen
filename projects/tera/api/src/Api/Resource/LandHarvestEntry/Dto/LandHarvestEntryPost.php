<?php

namespace App\Api\Resource\LandHarvestEntry\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Constant\HarvestQuality;
use App\Entity\LandHarvestEntry;
use App\Security\Interface\LandUuidAwareInterface;
use App\Validator\PlantExists;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_harvest_entries. `harvestedAt` defaults to now.
 */
#[Map(target: LandHarvestEntry::class)]
final class LandHarvestEntryPost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotNull]
    #[Assert\GreaterThan(0)]
    public int $weight;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $notes = null;

    #[Assert\LessThanOrEqual('today')]
    public \DateTimeImmutable $harvestedAt;

    #[Assert\Choice(choices: HarvestQuality::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => HarvestQuality::ALL, 'example' => HarvestQuality::GOOD])]
    public string $quality = HarvestQuality::STANDARD;

    /**
     * The uuid of the plant in Flora's catalogue.
     */
    #[Assert\NotNull]
    #[PlantExists]
    public Uuid $plantId;

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
