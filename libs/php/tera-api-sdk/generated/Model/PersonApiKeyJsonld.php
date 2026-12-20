<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PersonApiKeyJsonld implements AdditionalPropertiesInterface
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
     * @var list<string>
     */
    public array $permissions;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastUsedDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expirationDate;
    /**
     * The key to send as a Bearer token: given once, in the answer of its creation, null afterwards.
     *
     * @var string|null
     */
    public ?string $token;
    /**
     * @var string|null
     */
    public ?string $uuid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'name' => 'name', 'permissions' => 'permissions', 'lastUsedDate' => 'lastUsedDate', 'expirationDate' => 'expirationDate', 'token' => 'token', 'uuid' => 'uuid'];
    }
}