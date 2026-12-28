<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PublicAreaProposalJsonld implements AdditionalPropertiesInterface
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
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $title;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var int|null
     */
    public ?int $surfaceToShare;
    /**
     * @var string|null
     */
    public ?string $city;
    /**
     * @var string|null
     */
    public ?string $postalCode;
    /**
     * @var list<string>
     */
    public array $activities;
    /**
     * Rounded to two decimals, about a kilometre.
     *
     * @var float|null
     */
    public ?float $latitude;
    /**
     * Rounded to two decimals, about a kilometre.
     *
     * @var float|null
     */
    public ?float $longitude;
    /**
     * In km, from the `near` point of a search; null without one.
     *
     * @var float|null
     */
    public ?float $distance;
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
     * @var string|null
     */
    public ?string $compensation;
    /**
     * @var list<string>
     */
    public array $rules;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $availableFrom;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $availableUntil;
    /**
     * Its first photo, with a URL that shows it for an hour at least; null without any. Without
     * the generated @id, which would differ at each request, and so would the ETag.
     *
     * @var PhotoJsonldNoid|null
     */
    public ?PhotoJsonldNoid $photo;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'title' => 'title', 'description' => 'description', 'surfaceToShare' => 'surfaceToShare', 'city' => 'city', 'postalCode' => 'postalCode', 'activities' => 'activities', 'latitude' => 'latitude', 'longitude' => 'longitude', 'distance' => 'distance', 'areaType' => 'areaType', 'waterAccess' => 'waterAccess', 'toolsAvailable' => 'toolsAvailable', 'storageAvailable' => 'storageAvailable', 'accessibleForReducedMobility' => 'accessibleForReducedMobility', 'sunExposure' => 'sunExposure', 'soilType' => 'soilType', 'compensation' => 'compensation', 'rules' => 'rules', 'availableFrom' => 'availableFrom', 'availableUntil' => 'availableUntil', 'photo' => 'photo'];
    }
}