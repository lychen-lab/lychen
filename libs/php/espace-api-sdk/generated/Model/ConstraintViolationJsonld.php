<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ConstraintViolationJsonld implements AdditionalPropertiesInterface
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
     * @var int
     */
    public int $status = 422;
    /**
     * @var list<ConstraintViolationJsonldViolationsItem>
     */
    public array $violations;
    /**
     * @var string
     */
    public string $detail;
    /**
     * @var string
     */
    public string $description;
    /**
     * @var string
     */
    public string $type2;
    /**
     * @var string|null
     */
    public ?string $title;
    /**
     * @var string|null
     */
    public ?string $instance;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'status' => 'status', 'violations' => 'violations', 'detail' => 'detail', 'description' => 'description', 'type2' => 'type', 'title' => 'title', 'instance' => 'instance'];
    }
}