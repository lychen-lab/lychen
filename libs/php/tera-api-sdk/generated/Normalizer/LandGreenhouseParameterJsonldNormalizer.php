<?php

namespace Lychen\TeraApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\TeraApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\TeraApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class LandGreenhouseParameterJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseParameterJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseParameterJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseParameterJsonld();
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
        if (\array_key_exists('landGreenhouse', $data) && $data['landGreenhouse'] !== null) {
            $value = $data['landGreenhouse'];
            if (is_string($data['landGreenhouse'])) {
                $value = $data['landGreenhouse'];
            } elseif (is_null($data['landGreenhouse'])) {
                $value = $data['landGreenhouse'];
            }
            $object->landGreenhouse = $value;
            unset($data['landGreenhouse']);
        }
        elseif (\array_key_exists('landGreenhouse', $data)) {
            $object->landGreenhouse = null;
            unset($data['landGreenhouse']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_1 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_1 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_1 = $data['uuid'];
            }
            $object->uuid = $value_1;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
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
        if (array_key_exists('landGreenhouse', get_object_vars($data)) && null !== ($data->landGreenhouse ?? null)) {
            $value = $data->landGreenhouse;
            if (is_string($data->landGreenhouse)) {
                $value = $data->landGreenhouse;
            } elseif (is_null($data->landGreenhouse)) {
                $value = $data->landGreenhouse;
            }
            $dataArray['landGreenhouse'] = $value;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_1 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_1 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_1 = $data->uuid;
            }
            $dataArray['uuid'] = $value_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandGreenhouseParameterJsonld::class => false];
    }
}