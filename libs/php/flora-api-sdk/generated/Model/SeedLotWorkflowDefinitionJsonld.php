<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SeedLotWorkflowDefinitionJsonld implements AdditionalPropertiesInterface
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
     * Every place of the workflow.
     *
     * @var list<string>
     */
    public array $places;
    /**
     * Every transition of the workflow.
     *
     * @var list<WorkflowTransitionJsonldNoid>
     */
    public array $transitions;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'places' => 'places', 'transitions' => 'transitions'];
    }
}