<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandJsonld implements AdditionalPropertiesInterface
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
    public ?string $name;
    /**
     * @var int|null
     */
    public ?int $surface;
    /**
     * @var int|null
     */
    public ?int $altitude;
    /**
     * @var string|null
     */
    public ?string $landSetting;
    /**
     * @var list<string>
     */
    public array $landMembers;
    /**
     * @var list<string>
     */
    public array $landAreas;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'name' => 'name', 'surface' => 'surface', 'altitude' => 'altitude', 'landSetting' => 'landSetting', 'landMembers' => 'landMembers', 'landAreas' => 'landAreas', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}