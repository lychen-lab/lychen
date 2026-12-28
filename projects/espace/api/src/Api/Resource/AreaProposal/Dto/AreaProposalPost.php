<?php

namespace App\Api\Resource\AreaProposal\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Api\Transform\ActivityCodesToActivities;
use App\Entity\AreaProposal;
use App\Entity\Enum\AreaType;
use App\Entity\Enum\Compensation;
use App\Entity\Enum\SoilType;
use App\Entity\Enum\SunExposure;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[Map(target: AreaProposal::class)]
final class AreaProposalPost
{
    public Uuid $uuid;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $title;

    #[Assert\NotBlank]
    public string $description;

    #[Assert\NotNull]
    #[Assert\Positive]
    public int $surfaceTotal;

    #[Assert\NotNull]
    #[Assert\Positive]
    public int $surfaceToShare;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $city;

    #[Assert\NotNull]
    public int $altitude;

    #[Assert\Regex(pattern: '/^\d{5}$/', message: 'A postal code is 5 digits.')]
    public ?string $postalCode = null;

    public ?AreaType $areaType = null;

    public ?bool $waterAccess = null;

    public ?bool $toolsAvailable = null;

    public ?bool $storageAvailable = null;

    public ?bool $accessibleForReducedMobility = null;

    public ?SunExposure $sunExposure = null;

    public ?SoilType $soilType = null;

    /**
     * @var list<string>
     */
    #[Assert\Count(max: 20)]
    #[Assert\All([new Assert\NotBlank(), new Assert\Length(max: 255)])]
    public array $rules = [];

    public ?Compensation $compensation = null;

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'], denormalizationContext: [DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public ?\DateTimeImmutable $availableFrom = null;

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'], denormalizationContext: [DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    #[Assert\GreaterThanOrEqual(propertyPath: 'availableFrom')]
    public ?\DateTimeImmutable $availableUntil = null;

    /**
     * @var list<string>
     */
    #[Map(transform: ActivityCodesToActivities::class)]
    public array $activities = [];
}
