<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ErrorJsonld implements AdditionalPropertiesInterface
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
     * A short, human-readable summary of the problem.
     *
     * @var string|null
     */
    public ?string $title;
    /**
     * A human-readable explanation specific to this occurrence of the problem.
     *
     * @var string|null
     */
    public ?string $detail;
    /**
     * @var int|null
     */
    public ?int $status = 400;
    /**
     * A URI reference that identifies the specific occurrence of the problem. It may or may not yield further information if dereferenced.
     *
     * @var string|null
     */
    public ?string $instance;
    /**
     * A URI reference that identifies the problem type
     *
     * @var string
     */
    public string $type2;
    /**
     * @var string|null
     */
    public ?string $description;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'title' => 'title', 'detail' => 'detail', 'status' => 'status', 'instance' => 'instance', 'type2' => 'type', 'description' => 'description'];
    }
}