<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaRequestJsonld implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|HydraItemBaseSchemaContextOneOf1
     */
    public $context;
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var string|null
     */
    public ?string $title;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $archivedAt;
    /**
     * Why moderation sent the listing back. Only ever set on a draft, which nobody but
     * its owner can read (AreaVisibilityExtension), and cleared when it is submitted again.
     *
     * @var string|null
     */
    public ?string $rejectionReason;
    /**
     * @var int|null
     */
    public ?int $minimalSurfaceRequested;
    /**
     * @var string|null
     */
    public ?string $city;
    /**
     * @var string|null
     */
    public ?string $postalCode;
    /**
     * Rounded to about a kilometre (PublicLocation): never the precise coordinates.
     *
     * @var float|null
     */
    public ?float $latitude;
    /**
     * @var float|null
     */
    public ?float $longitude;
    /**
     * In km, from the point of `?near=`: null without one.
     *
     * @var float|null
     */
    public ?float $distance;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $availableFrom;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $availableUntil;
    /**
     * @var list<string>
     */
    public array $areaTypes;
    /**
     * @var int|null
     */
    public ?int $searchRadius;
    /**
     * @var string|null
     */
    public ?string $requesterFirstName;
    /**
     * @var string|null
     */
    public ?string $requesterLastName;
    /**
     * @var string|null
     */
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $place;
    /**
     * @var list<string>
     */
    public array $activities;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'title' => 'title', 'description' => 'description', 'archivedAt' => 'archivedAt', 'rejectionReason' => 'rejectionReason', 'minimalSurfaceRequested' => 'minimalSurfaceRequested', 'city' => 'city', 'postalCode' => 'postalCode', 'latitude' => 'latitude', 'longitude' => 'longitude', 'distance' => 'distance', 'availableFrom' => 'availableFrom', 'availableUntil' => 'availableUntil', 'areaTypes' => 'areaTypes', 'searchRadius' => 'searchRadius', 'requesterFirstName' => 'requesterFirstName', 'requesterLastName' => 'requesterLastName', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'place' => 'place', 'activities' => 'activities'];
    }
}