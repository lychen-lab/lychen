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
class AreaRequestAreaRequestPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('uuid', $data)) {
            $object->uuid = $data['uuid'];
            unset($data['uuid']);
        }
        if (\array_key_exists('title', $data)) {
            $object->title = $data['title'];
            unset($data['title']);
        }
        if (\array_key_exists('description', $data)) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        if (\array_key_exists('minimalSurfaceRequested', $data)) {
            $object->minimalSurfaceRequested = $data['minimalSurfaceRequested'];
            unset($data['minimalSurfaceRequested']);
        }
        if (\array_key_exists('city', $data)) {
            $object->city = $data['city'];
            unset($data['city']);
        }
        if (\array_key_exists('postalCode', $data) && $data['postalCode'] !== null) {
            $value = $data['postalCode'];
            if (is_string($data['postalCode'])) {
                $value = $data['postalCode'];
            } elseif (is_null($data['postalCode'])) {
                $value = $data['postalCode'];
            }
            $object->postalCode = $value;
            unset($data['postalCode']);
        }
        elseif (\array_key_exists('postalCode', $data)) {
            $object->postalCode = null;
            unset($data['postalCode']);
        }
        if (\array_key_exists('areaTypes', $data)) {
            $values = [];
            foreach ($data['areaTypes'] as $value_1) {
                $values[] = $value_1;
            }
            $object->areaTypes = $values;
            unset($data['areaTypes']);
        }
        if (\array_key_exists('searchRadius', $data) && $data['searchRadius'] !== null) {
            $value_2 = $data['searchRadius'];
            if (is_int($data['searchRadius'])) {
                $value_2 = $data['searchRadius'];
            } elseif (is_null($data['searchRadius'])) {
                $value_2 = $data['searchRadius'];
            }
            $object->searchRadius = $value_2;
            unset($data['searchRadius']);
        }
        elseif (\array_key_exists('searchRadius', $data)) {
            $object->searchRadius = null;
            unset($data['searchRadius']);
        }
        if (\array_key_exists('availableFrom', $data) && $data['availableFrom'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['availableFrom']);
            if (false === $date) {
                throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['availableFrom'], 'Y-m-d');
            }
            $object->availableFrom = $date->setTime(0, 0, 0);
            unset($data['availableFrom']);
        }
        elseif (\array_key_exists('availableFrom', $data)) {
            $object->availableFrom = null;
            unset($data['availableFrom']);
        }
        if (\array_key_exists('availableUntil', $data) && $data['availableUntil'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['availableUntil']);
            if (false === $date_1) {
                throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['availableUntil'], 'Y-m-d');
            }
            $object->availableUntil = $date_1->setTime(0, 0, 0);
            unset($data['availableUntil']);
        }
        elseif (\array_key_exists('availableUntil', $data)) {
            $object->availableUntil = null;
            unset($data['availableUntil']);
        }
        if (\array_key_exists('activities', $data)) {
            $values_1 = [];
            foreach ($data['activities'] as $value_3) {
                $values_1[] = $value_3;
            }
            $object->activities = $values_1;
            unset($data['activities']);
        }
        foreach ($data as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_4;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $dataArray['uuid'] = $data->uuid;
        }
        if (!array_key_exists('title', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class, 'title');
        }
        $dataArray['title'] = $data->title;
        if (!array_key_exists('description', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class, 'description');
        }
        $dataArray['description'] = $data->description;
        if (!array_key_exists('minimalSurfaceRequested', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class, 'minimalSurfaceRequested');
        }
        $dataArray['minimalSurfaceRequested'] = $data->minimalSurfaceRequested;
        if (!array_key_exists('city', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class, 'city');
        }
        $dataArray['city'] = $data->city;
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $value = $data->postalCode;
            if (is_string($data->postalCode)) {
                $value = $data->postalCode;
            } elseif (is_null($data->postalCode)) {
                $value = $data->postalCode;
            }
            $dataArray['postalCode'] = $value;
        }
        if (array_key_exists('areaTypes', get_object_vars($data)) && null !== ($data->areaTypes ?? null)) {
            $values = [];
            foreach ($data->areaTypes as $value_1) {
                $values[] = $value_1;
            }
            $dataArray['areaTypes'] = $values;
        }
        if (array_key_exists('searchRadius', get_object_vars($data)) && null !== ($data->searchRadius ?? null)) {
            $value_2 = $data->searchRadius;
            if (is_int($data->searchRadius)) {
                $value_2 = $data->searchRadius;
            } elseif (is_null($data->searchRadius)) {
                $value_2 = $data->searchRadius;
            }
            $dataArray['searchRadius'] = $value_2;
        }
        if (array_key_exists('availableFrom', get_object_vars($data)) && null !== ($data->availableFrom ?? null)) {
            $dataArray['availableFrom'] = $data->availableFrom?->format('Y-m-d');
        }
        if (array_key_exists('availableUntil', get_object_vars($data)) && null !== ($data->availableUntil ?? null)) {
            $dataArray['availableUntil'] = $data->availableUntil?->format('Y-m-d');
        }
        if (array_key_exists('activities', get_object_vars($data)) && null !== ($data->activities ?? null)) {
            $values_1 = [];
            foreach ($data->activities as $value_3) {
                $values_1[] = $value_3;
            }
            $dataArray['activities'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_4;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class => false];
    }
}