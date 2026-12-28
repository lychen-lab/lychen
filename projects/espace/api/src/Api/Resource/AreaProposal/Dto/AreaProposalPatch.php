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
use Symfony\Component\ObjectMapper\Condition\IsNotNull;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Properties are deliberately left uninitialized: only the fields sent by the client
 * get initialized and the object mapper skips the others, which gives merge-patch
 * semantics. The non-nullable types reject explicit nulls. $activities is the
 * exception: the mapper reads properties carrying a #[Map] before checking they are
 * initialized, so it defaults to null and is skipped while null.
 */
#[Map(target: AreaProposal::class)]
final class AreaProposalPatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $title;

    #[Assert\NotBlank(allowNull: true)]
    public string $description;

    #[Assert\Positive]
    public int $surfaceTotal;

    #[Assert\Positive]
    public int $surfaceToShare;

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $city;

    public int $altitude;

    #[Assert\Regex(pattern: '/^\d{5}$/', message: 'A postal code is 5 digits.')]
    public ?string $postalCode;

    public ?AreaType $areaType;

    public ?bool $waterAccess;

    public ?bool $toolsAvailable;

    public ?bool $storageAvailable;

    public ?bool $accessibleForReducedMobility;

    public ?SunExposure $sunExposure;

    public ?SoilType $soilType;

    /**
     * @var list<string>
     */
    #[Assert\Count(max: 20)]
    #[Assert\All([new Assert\NotBlank(), new Assert\Length(max: 255)])]
    public array $rules;

    public ?Compensation $compensation;

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'], denormalizationContext: [DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public ?\DateTimeImmutable $availableFrom;

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'], denormalizationContext: [DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public ?\DateTimeImmutable $availableUntil;

    /**
     * @var list<string>|null
     */
    #[Map(if: new IsNotNull(), transform: ActivityCodesToActivities::class)]
    public ?array $activities = null;
}
