<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class WorkflowTransitionJsonldNoid implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Name of the transition, e.g. `reserve`.
     *
     * @var string
     */
    public string $name;
    /**
     * Every place it leaves.
     *
     * @var list<string>
     */
    public array $from;
    /**
     * Every place it leads to.
     *
     * @var list<string>
     */
    public array $to;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'from' => 'from', 'to' => 'to'];
    }
}