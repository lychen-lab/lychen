<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SpeciesJsonld implements AdditionalPropertiesInterface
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
    public string $code;
    /**
     * @var string
     */
    public string $family;
    /**
     * @var list<string>
     */
    public array $plants;
    /**
     * @var \DateTime
     */
    public \DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var int
     */
    public int $id2;
    /**
     * @var string
     */
    public string $ulid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'code' => 'code', 'family' => 'family', 'plants' => 'plants', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt', 'id2' => 'id', 'ulid' => 'ulid'];
    }
}