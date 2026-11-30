<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ConstraintViolationJsonldViolationsItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The property path of the violation
     *
     * @var string
     */
    public string $propertyPath;
    /**
     * The message associated with the violation
     *
     * @var string
     */
    public string $message;
    /**
     * The code of the violation
     *
     * @var string
     */
    public string $code;
    /**
     * An extra hint to understand the violation
     *
     * @var string
     */
    public string $hint;
    /**
     * The serialized payload of the violation
     *
     * @var iterable<string, mixed>
     */
    public iterable $payload;
    public function definedProperties(): array
    {
        return ['propertyPath' => 'propertyPath', 'message' => 'message', 'code' => 'code', 'hint' => 'hint', 'payload' => 'payload'];
    }
}