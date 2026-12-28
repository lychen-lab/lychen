<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaProposalJsonld implements AdditionalPropertiesInterface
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
    public ?int $surfaceTotal;
    /**
     * @var int|null
     */
    public ?int $surfaceToShare;
    /**
     * @var string|null
     */
    public ?string $city;
    /**
     * @var int|null
     */
    public ?int $altitude;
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
     * @var string|null
     */
    public ?string $areaType;
    /**
     * @var bool|null
     */
    public ?bool $waterAccess;
    /**
     * @var bool|null
     */
    public ?bool $toolsAvailable;
    /**
     * @var bool|null
     */
    public ?bool $storageAvailable;
    /**
     * @var bool|null
     */
    public ?bool $accessibleForReducedMobility;
    /**
     * @var string|null
     */
    public ?string $sunExposure;
    /**
     * @var string|null
     */
    public ?string $soilType;
    /**
     * @var list<string>
     */
    public array $rules;
    /**
     * @var string|null
     */
    public ?string $compensation;
    /**
     * Its ready photos in their order, the first one its cover, each with a URL that shows it
     * for an hour.
     *
     * @var list<PhotoJsonld>
     */
    public array $photos;
    /**
     * @var string|null
     */
    public ?string $proposerFirstName;
    /**
     * @var string|null
     */
    public ?string $proposerLastName;
    /**
     * Whether the user proposed it; never in a Mercure update.
     *
     * @var bool|null
     */
    public ?bool $mine;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'title' => 'title', 'description' => 'description', 'archivedAt' => 'archivedAt', 'rejectionReason' => 'rejectionReason', 'surfaceTotal' => 'surfaceTotal', 'surfaceToShare' => 'surfaceToShare', 'city' => 'city', 'altitude' => 'altitude', 'postalCode' => 'postalCode', 'latitude' => 'latitude', 'longitude' => 'longitude', 'distance' => 'distance', 'availableFrom' => 'availableFrom', 'availableUntil' => 'availableUntil', 'areaType' => 'areaType', 'waterAccess' => 'waterAccess', 'toolsAvailable' => 'toolsAvailable', 'storageAvailable' => 'storageAvailable', 'accessibleForReducedMobility' => 'accessibleForReducedMobility', 'sunExposure' => 'sunExposure', 'soilType' => 'soilType', 'rules' => 'rules', 'compensation' => 'compensation', 'photos' => 'photos', 'proposerFirstName' => 'proposerFirstName', 'proposerLastName' => 'proposerLastName', 'mine' => 'mine', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'place' => 'place', 'activities' => 'activities'];
    }
}