<?php

namespace Lychen\MykoApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class HarvestStatJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\MykoApiSdk\Generated\Model\HarvestStatJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\MykoApiSdk\Generated\Model\HarvestStatJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\MykoApiSdk\Generated\Model\HarvestStatJsonld();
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
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\MykoApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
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
        if (\array_key_exists('key', $data) && $data['key'] !== null) {
            $value_1 = $data['key'];
            if (is_string($data['key'])) {
                $value_1 = $data['key'];
            } elseif (is_null($data['key'])) {
                $value_1 = $data['key'];
            }
            $object->key = $value_1;
            unset($data['key']);
        }
        elseif (\array_key_exists('key', $data)) {
            $object->key = null;
            unset($data['key']);
        }
        if (\array_key_exists('label', $data) && $data['label'] !== null) {
            $value_2 = $data['label'];
            if (is_string($data['label'])) {
                $value_2 = $data['label'];
            } elseif (is_null($data['label'])) {
                $value_2 = $data['label'];
            }
            $object->label = $value_2;
            unset($data['label']);
        }
        elseif (\array_key_exists('label', $data)) {
            $object->label = null;
            unset($data['label']);
        }
        if (\array_key_exists('totalGrams', $data)) {
            $object->totalGrams = $data['totalGrams'];
            unset($data['totalGrams']);
        }
        if (\array_key_exists('harvestCount', $data)) {
            $object->harvestCount = $data['harvestCount'];
            unset($data['harvestCount']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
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
                $value = \is_iterable($normalized) ? new \Lychen\MykoApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\HarvestStatJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\HarvestStatJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('key', get_object_vars($data)) && null !== ($data->key ?? null)) {
            $value_1 = $data->key;
            if (is_string($data->key)) {
                $value_1 = $data->key;
            } elseif (is_null($data->key)) {
                $value_1 = $data->key;
            }
            $dataArray['key'] = $value_1;
        }
        if (array_key_exists('label', get_object_vars($data)) && null !== ($data->label ?? null)) {
            $value_2 = $data->label;
            if (is_string($data->label)) {
                $value_2 = $data->label;
            } elseif (is_null($data->label)) {
                $value_2 = $data->label;
            }
            $dataArray['label'] = $value_2;
        }
        if (array_key_exists('totalGrams', get_object_vars($data)) && null !== ($data->totalGrams ?? null)) {
            $dataArray['totalGrams'] = $data->totalGrams;
        }
        if (array_key_exists('harvestCount', get_object_vars($data)) && null !== ($data->harvestCount ?? null)) {
            $dataArray['harvestCount'] = $data->harvestCount;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\MykoApiSdk\Generated\Model\HarvestStatJsonld::class => false];
    }
}