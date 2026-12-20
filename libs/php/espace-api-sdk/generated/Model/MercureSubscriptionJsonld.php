<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class MercureSubscriptionJsonld implements AdditionalPropertiesInterface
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
     * Public URL of the hub, to open an EventSource on.
     *
     * @var string
     */
    public string $hubUrl;
    /**
     * Subscriber access token, to send to the hub as an `Authorization: Bearer` header.
     *
     * @var string
     */
    public string $token;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'hubUrl' => 'hubUrl', 'token' => 'token'];
    }
}