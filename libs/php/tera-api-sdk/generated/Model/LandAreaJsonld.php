<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandAreaJsonld implements AdditionalPropertiesInterface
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
     * @var string
     */
    public string $state;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * @var string|null
     */
    public ?string $land;
    /**
     * @var string|null
     */
    public ?string $landAreaSetting;
    /**
     * @var string|null
     */
    public ?string $landAreaParameter;
    /**
     * @var string|null
     */
    public ?string $landGreenhouse;
    /**
     * @var list<string>
     */
    public array $landTasks;
    /**
     * @var list<string>
     */
    public array $landCultivationPlans;
    /**
     * @var string|null
     */
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'state' => 'state', 'name' => 'name', 'description' => 'description', 'kind' => 'kind', 'land' => 'land', 'landAreaSetting' => 'landAreaSetting', 'landAreaParameter' => 'landAreaParameter', 'landGreenhouse' => 'landGreenhouse', 'landTasks' => 'landTasks', 'landCultivationPlans' => 'landCultivationPlans', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}