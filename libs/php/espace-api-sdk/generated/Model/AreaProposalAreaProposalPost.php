<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaProposalAreaProposalPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $uuid;
    /**
     * @var string
     */
    public string $title;
    /**
     * @var string
     */
    public string $description;
    /**
     * @var int
     */
    public int $surfaceTotal;
    /**
     * @var int
     */
    public int $surfaceToShare;
    /**
     * @var string
     */
    public string $city;
    /**
     * @var int
     */
    public int $altitude;
    /**
     * @var string|null
     */
    public ?string $postalCode;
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
    public array $activities;
    public function definedProperties(): array
    {
        return ['uuid' => 'uuid', 'title' => 'title', 'description' => 'description', 'surfaceTotal' => 'surfaceTotal', 'surfaceToShare' => 'surfaceToShare', 'city' => 'city', 'altitude' => 'altitude', 'postalCode' => 'postalCode', 'areaType' => 'areaType', 'waterAccess' => 'waterAccess', 'toolsAvailable' => 'toolsAvailable', 'storageAvailable' => 'storageAvailable', 'accessibleForReducedMobility' => 'accessibleForReducedMobility', 'sunExposure' => 'sunExposure', 'soilType' => 'soilType', 'rules' => 'rules', 'compensation' => 'compensation', 'availableFrom' => 'availableFrom', 'availableUntil' => 'availableUntil', 'activities' => 'activities'];
    }
}