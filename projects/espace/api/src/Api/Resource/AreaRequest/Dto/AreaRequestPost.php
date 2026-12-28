<?php

namespace App\Api\Resource\AreaRequest\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Api\Transform\ActivityCodesToActivities;
use App\Entity\AreaRequest;
use App\Entity\Enum\AreaType;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[Map(target: AreaRequest::class)]
final class AreaRequestPost
{
    public Uuid $uuid;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $title;

    #[Assert\NotBlank]
    public string $description;

    #[Assert\NotNull]
    #[Assert\Positive]
    public int $minimalSurfaceRequested;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $city;

    #[Assert\Regex(pattern: '/^\d{5}$/', message: 'A postal code is 5 digits.')]
    public ?string $postalCode = null;

    /**
     * The kinds of space the requester would take: none, any kind.
     *
     * @var list<string>
     */
    #[Assert\All([new Assert\Choice(choices: AreaType::VALUES)])]
    public array $areaTypes = [];

    /**
     * How far from the postal code the requester would go, in km.
     */
    #[Assert\Range(min: 1, max: 200)]
    public ?int $searchRadius = null;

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
