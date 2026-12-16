<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaProposalWorkflowDiagramJsonld implements AdditionalPropertiesInterface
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
     * Name of the Symfony workflow, e.g. `area_request_validation`.
     *
     * @var string
     */
    public string $name;
    /**
     * Mermaid flowchart source: places are nodes, the initial one rounded, the current ones with a 4px border.
     *
     * @var string
     */
    public string $mermaid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'name' => 'name', 'mermaid' => 'mermaid'];
    }
}