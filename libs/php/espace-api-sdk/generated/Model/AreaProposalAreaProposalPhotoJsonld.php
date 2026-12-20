<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaProposalAreaProposalPhotoJsonld implements AdditionalPropertiesInterface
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
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $contentType;
    /**
     * @var int|null
     */
    public ?int $size;
    /**
     * @var int|null
     */
    public ?int $position;
    /**
     * Where to PUT the file, with its contentType as Content-Type, while the photo is pending:
     * for 15 minutes. Confirming the photo checks that the file is the one announced.
     *
     * @var string|null
     */
    public ?string $uploadUrl;
    /**
     * Where to see it once ready: for an hour.
     *
     * @var string|null
     */
    public ?string $url;
    /**
     * @var string|null
     */
    public ?string $uuid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'status' => 'status', 'contentType' => 'contentType', 'size' => 'size', 'position' => 'position', 'uploadUrl' => 'uploadUrl', 'url' => 'url', 'uuid' => 'uuid'];
    }
}