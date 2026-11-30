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
class ErrorJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('@context', $data)) {
            $object->context = $data['@context'];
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
        if (\array_key_exists('title', $data) && $data['title'] !== null) {
            $value = $data['title'];
            if (is_string($data['title'])) {
                $value = $data['title'];
            } elseif (is_null($data['title'])) {
                $value = $data['title'];
            }
            $object->title = $value;
            unset($data['title']);
        }
        elseif (\array_key_exists('title', $data)) {
            $object->title = null;
            unset($data['title']);
        }
        if (\array_key_exists('detail', $data) && $data['detail'] !== null) {
            $value_1 = $data['detail'];
            if (is_string($data['detail'])) {
                $value_1 = $data['detail'];
            } elseif (is_null($data['detail'])) {
                $value_1 = $data['detail'];
            }
            $object->detail = $value_1;
            unset($data['detail']);
        }
        elseif (\array_key_exists('detail', $data)) {
            $object->detail = null;
            unset($data['detail']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $value_2 = $data['status'];
            if (is_int($data['status'])) {
                $value_2 = $data['status'];
            } elseif (is_null($data['status'])) {
                $value_2 = $data['status'];
            }
            $object->status = $value_2;
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
            unset($data['status']);
        }
        if (\array_key_exists('instance', $data) && $data['instance'] !== null) {
            $value_3 = $data['instance'];
            if (is_string($data['instance'])) {
                $value_3 = $data['instance'];
            } elseif (is_null($data['instance'])) {
                $value_3 = $data['instance'];
            }
            $object->instance = $value_3;
            unset($data['instance']);
        }
        elseif (\array_key_exists('instance', $data)) {
            $object->instance = null;
            unset($data['instance']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type2 = $data['type'];
            unset($data['type']);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $value_4 = $data['description'];
            if (is_string($data['description'])) {
                $value_4 = $data['description'];
            } elseif (is_null($data['description'])) {
                $value_4 = $data['description'];
            }
            $object->description = $value_4;
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('context', get_object_vars($data)) && null !== ($data->context ?? null)) {
            $dataArray['@context'] = $data->context;
        }
        $dataArray['@id'] = $data->id;
        $dataArray['@type'] = $data->type;
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $value = $data->status;
            if (is_int($data->status)) {
                $value = $data->status;
            } elseif (is_null($data->status)) {
                $value = $data->status;
            }
            $dataArray['status'] = $value;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld::class => false];
    }
}