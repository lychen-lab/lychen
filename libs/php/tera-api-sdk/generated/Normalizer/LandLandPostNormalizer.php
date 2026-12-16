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
class LandLandPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandLandPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandLandPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandLandPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\TeraApiSdk\Generated\Model\LandLandPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('surface', $data) && $data['surface'] !== null) {
            $value = $data['surface'];
            if (is_int($data['surface'])) {
                $value = $data['surface'];
            } elseif (is_null($data['surface'])) {
                $value = $data['surface'];
            }
            $object->surface = $value;
            unset($data['surface']);
        }
        elseif (\array_key_exists('surface', $data)) {
            $object->surface = null;
            unset($data['surface']);
        }
        if (\array_key_exists('altitude', $data) && $data['altitude'] !== null) {
            $value_1 = $data['altitude'];
            if (is_int($data['altitude'])) {
                $value_1 = $data['altitude'];
            } elseif (is_null($data['altitude'])) {
                $value_1 = $data['altitude'];
            }
            $object->altitude = $value_1;
            unset($data['altitude']);
        }
        elseif (\array_key_exists('altitude', $data)) {
            $object->altitude = null;
            unset($data['altitude']);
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
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandLandPost::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (array_key_exists('surface', get_object_vars($data)) && null !== ($data->surface ?? null)) {
            $value = $data->surface;
            if (is_int($data->surface)) {
                $value = $data->surface;
            } elseif (is_null($data->surface)) {
                $value = $data->surface;
            }
            $dataArray['surface'] = $value;
        }
        if (array_key_exists('altitude', get_object_vars($data)) && null !== ($data->altitude ?? null) && $data->altitude !== 1) {
            $value_1 = $data->altitude;
            if (is_int($data->altitude)) {
                $value_1 = $data->altitude;
            } elseif (is_null($data->altitude)) {
                $value_1 = $data->altitude;
            }
            $dataArray['altitude'] = $value_1;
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
        return [\Lychen\TeraApiSdk\Generated\Model\LandLandPost::class => false];
    }
}