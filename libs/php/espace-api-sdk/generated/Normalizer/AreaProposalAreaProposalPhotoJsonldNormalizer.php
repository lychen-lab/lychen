<?php

namespace Lychen\EspaceApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class AreaProposalAreaProposalPhotoJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('@context', $data)) {
            $value = $data['@context'];
            if (is_string($data['@context'])) {
                $value = $data['@context'];
            } elseif (is_array($data['@context']) and \array_key_exists('@vocab', $data['@context']) and (\array_key_exists('hydra', $data['@context']) and $data['@context']['hydra'] == 'http://www.w3.org/ns/hydra/core#')) {
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\EspaceApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
            }
            $object->context = $value;
            unset($data['@context']);
        }
        if (\array_key_exists('@id', $data)) {
            $object->id = $data['@id'];
            unset($data['@id']);
        }
        if (\array_key_exists('@type', $data)) {
            $object->type = $data['@type'];
            unset($data['@type']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $value_1 = $data['status'];
            if (is_string($data['status'])) {
                $value_1 = $data['status'];
            } elseif (is_null($data['status'])) {
                $value_1 = $data['status'];
            }
            $object->status = $value_1;
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
            unset($data['status']);
        }
        if (\array_key_exists('contentType', $data) && $data['contentType'] !== null) {
            $value_2 = $data['contentType'];
            if (is_string($data['contentType'])) {
                $value_2 = $data['contentType'];
            } elseif (is_null($data['contentType'])) {
                $value_2 = $data['contentType'];
            }
            $object->contentType = $value_2;
            unset($data['contentType']);
        }
        elseif (\array_key_exists('contentType', $data)) {
            $object->contentType = null;
            unset($data['contentType']);
        }
        if (\array_key_exists('size', $data) && $data['size'] !== null) {
            $value_3 = $data['size'];
            if (is_int($data['size'])) {
                $value_3 = $data['size'];
            } elseif (is_null($data['size'])) {
                $value_3 = $data['size'];
            }
            $object->size = $value_3;
            unset($data['size']);
        }
        elseif (\array_key_exists('size', $data)) {
            $object->size = null;
            unset($data['size']);
        }
        if (\array_key_exists('position', $data) && $data['position'] !== null) {
            $value_4 = $data['position'];
            if (is_int($data['position'])) {
                $value_4 = $data['position'];
            } elseif (is_null($data['position'])) {
                $value_4 = $data['position'];
            }
            $object->position = $value_4;
            unset($data['position']);
        }
        elseif (\array_key_exists('position', $data)) {
            $object->position = null;
            unset($data['position']);
        }
        if (\array_key_exists('uploadUrl', $data) && $data['uploadUrl'] !== null) {
            $value_5 = $data['uploadUrl'];
            if (is_string($data['uploadUrl'])) {
                $value_5 = $data['uploadUrl'];
            } elseif (is_null($data['uploadUrl'])) {
                $value_5 = $data['uploadUrl'];
            }
            $object->uploadUrl = $value_5;
            unset($data['uploadUrl']);
        }
        elseif (\array_key_exists('uploadUrl', $data)) {
            $object->uploadUrl = null;
            unset($data['uploadUrl']);
        }
        if (\array_key_exists('url', $data) && $data['url'] !== null) {
            $value_6 = $data['url'];
            if (is_string($data['url'])) {
                $value_6 = $data['url'];
            } elseif (is_null($data['url'])) {
                $value_6 = $data['url'];
            }
            $object->url = $value_6;
            unset($data['url']);
        }
        elseif (\array_key_exists('url', $data)) {
            $object->url = null;
            unset($data['url']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_7 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_7 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_7 = $data['uuid'];
            }
            $object->uuid = $value_7;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        foreach ($data as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_8;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('context', get_object_vars($data)) && null !== ($data->context ?? null)) {
            $value = $data->context;
            if (is_string($data->context)) {
                $value = $data->context;
            } elseif (is_object($data->context)) {
                $normalized = $this->normalizer->normalize($data->context, 'json', $context);
                $value = \is_iterable($normalized) ? new \Lychen\EspaceApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $value_1 = $data->status;
            if (is_string($data->status)) {
                $value_1 = $data->status;
            } elseif (is_null($data->status)) {
                $value_1 = $data->status;
            }
            $dataArray['status'] = $value_1;
        }
        if (array_key_exists('contentType', get_object_vars($data)) && null !== ($data->contentType ?? null)) {
            $value_2 = $data->contentType;
            if (is_string($data->contentType)) {
                $value_2 = $data->contentType;
            } elseif (is_null($data->contentType)) {
                $value_2 = $data->contentType;
            }
            $dataArray['contentType'] = $value_2;
        }
        if (array_key_exists('size', get_object_vars($data)) && null !== ($data->size ?? null)) {
            $value_3 = $data->size;
            if (is_int($data->size)) {
                $value_3 = $data->size;
            } elseif (is_null($data->size)) {
                $value_3 = $data->size;
            }
            $dataArray['size'] = $value_3;
        }
        if (array_key_exists('position', get_object_vars($data)) && null !== ($data->position ?? null)) {
            $value_4 = $data->position;
            if (is_int($data->position)) {
                $value_4 = $data->position;
            } elseif (is_null($data->position)) {
                $value_4 = $data->position;
            }
            $dataArray['position'] = $value_4;
        }
        if (array_key_exists('uploadUrl', get_object_vars($data)) && null !== ($data->uploadUrl ?? null)) {
            $value_5 = $data->uploadUrl;
            if (is_string($data->uploadUrl)) {
                $value_5 = $data->uploadUrl;
            } elseif (is_null($data->uploadUrl)) {
                $value_5 = $data->uploadUrl;
            }
            $dataArray['uploadUrl'] = $value_5;
        }
        if (array_key_exists('url', get_object_vars($data)) && null !== ($data->url ?? null)) {
            $value_6 = $data->url;
            if (is_string($data->url)) {
                $value_6 = $data->url;
            } elseif (is_null($data->url)) {
                $value_6 = $data->url;
            }
            $dataArray['url'] = $value_6;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_7 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_7 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_7 = $data->uuid;
            }
            $dataArray['uuid'] = $value_7;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_8;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld::class => false];
    }
}