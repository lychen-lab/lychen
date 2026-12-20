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
class AreaProposalAreaProposalPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('surfaceTotal', $data)) {
            $object->surfaceTotal = $data['surfaceTotal'];
            unset($data['surfaceTotal']);
        }
        if (\array_key_exists('surfaceToShare', $data)) {
            $object->surfaceToShare = $data['surfaceToShare'];
            unset($data['surfaceToShare']);
        }
        if (\array_key_exists('city', $data)) {
            $object->city = $data['city'];
            unset($data['city']);
        }
        if (\array_key_exists('altitude', $data)) {
            $object->altitude = $data['altitude'];
            unset($data['altitude']);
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
        if (\array_key_exists('areaType', $data) && $data['areaType'] !== null) {
            $value_1 = $data['areaType'];
            if (is_string($data['areaType'])) {
                $value_1 = $data['areaType'];
            } elseif (is_null($data['areaType'])) {
                $value_1 = $data['areaType'];
            }
            $object->areaType = $value_1;
            unset($data['areaType']);
        }
        elseif (\array_key_exists('areaType', $data)) {
            $object->areaType = null;
            unset($data['areaType']);
        }
        if (\array_key_exists('waterAccess', $data) && $data['waterAccess'] !== null) {
            $value_2 = $data['waterAccess'];
            if (is_bool($data['waterAccess'])) {
                $value_2 = $data['waterAccess'];
            } elseif (is_null($data['waterAccess'])) {
                $value_2 = $data['waterAccess'];
            }
            $object->waterAccess = $value_2;
            unset($data['waterAccess']);
        }
        elseif (\array_key_exists('waterAccess', $data)) {
            $object->waterAccess = null;
            unset($data['waterAccess']);
        }
        if (\array_key_exists('toolsAvailable', $data) && $data['toolsAvailable'] !== null) {
            $value_3 = $data['toolsAvailable'];
            if (is_bool($data['toolsAvailable'])) {
                $value_3 = $data['toolsAvailable'];
            } elseif (is_null($data['toolsAvailable'])) {
                $value_3 = $data['toolsAvailable'];
            }
            $object->toolsAvailable = $value_3;
            unset($data['toolsAvailable']);
        }
        elseif (\array_key_exists('toolsAvailable', $data)) {
            $object->toolsAvailable = null;
            unset($data['toolsAvailable']);
        }
        if (\array_key_exists('storageAvailable', $data) && $data['storageAvailable'] !== null) {
            $value_4 = $data['storageAvailable'];
            if (is_bool($data['storageAvailable'])) {
                $value_4 = $data['storageAvailable'];
            } elseif (is_null($data['storageAvailable'])) {
                $value_4 = $data['storageAvailable'];
            }
            $object->storageAvailable = $value_4;
            unset($data['storageAvailable']);
        }
        elseif (\array_key_exists('storageAvailable', $data)) {
            $object->storageAvailable = null;
            unset($data['storageAvailable']);
        }
        if (\array_key_exists('accessibleForReducedMobility', $data) && $data['accessibleForReducedMobility'] !== null) {
            $value_5 = $data['accessibleForReducedMobility'];
            if (is_bool($data['accessibleForReducedMobility'])) {
                $value_5 = $data['accessibleForReducedMobility'];
            } elseif (is_null($data['accessibleForReducedMobility'])) {
                $value_5 = $data['accessibleForReducedMobility'];
            }
            $object->accessibleForReducedMobility = $value_5;
            unset($data['accessibleForReducedMobility']);
        }
        elseif (\array_key_exists('accessibleForReducedMobility', $data)) {
            $object->accessibleForReducedMobility = null;
            unset($data['accessibleForReducedMobility']);
        }
        if (\array_key_exists('sunExposure', $data) && $data['sunExposure'] !== null) {
            $value_6 = $data['sunExposure'];
            if (is_string($data['sunExposure'])) {
                $value_6 = $data['sunExposure'];
            } elseif (is_null($data['sunExposure'])) {
                $value_6 = $data['sunExposure'];
            }
            $object->sunExposure = $value_6;
            unset($data['sunExposure']);
        }
        elseif (\array_key_exists('sunExposure', $data)) {
            $object->sunExposure = null;
            unset($data['sunExposure']);
        }
        if (\array_key_exists('soilType', $data) && $data['soilType'] !== null) {
            $value_7 = $data['soilType'];
            if (is_string($data['soilType'])) {
                $value_7 = $data['soilType'];
            } elseif (is_null($data['soilType'])) {
                $value_7 = $data['soilType'];
            }
            $object->soilType = $value_7;
            unset($data['soilType']);
        }
        elseif (\array_key_exists('soilType', $data)) {
            $object->soilType = null;
            unset($data['soilType']);
        }
        if (\array_key_exists('rules', $data)) {
            $values = [];
            foreach ($data['rules'] as $value_8) {
                $values[] = $value_8;
            }
            $object->rules = $values;
            unset($data['rules']);
        }
        if (\array_key_exists('compensation', $data) && $data['compensation'] !== null) {
            $value_9 = $data['compensation'];
            if (is_string($data['compensation'])) {
                $value_9 = $data['compensation'];
            } elseif (is_null($data['compensation'])) {
                $value_9 = $data['compensation'];
            }
            $object->compensation = $value_9;
            unset($data['compensation']);
        }
        elseif (\array_key_exists('compensation', $data)) {
            $object->compensation = null;
            unset($data['compensation']);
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
            foreach ($data['activities'] as $value_10) {
                $values_1[] = $value_10;
            }
            $object->activities = $values_1;
            unset($data['activities']);
        }
        foreach ($data as $key => $value_11) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_11;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class, 'title');
        }
        $dataArray['title'] = $data->title;
        if (!array_key_exists('description', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class, 'description');
        }
        $dataArray['description'] = $data->description;
        if (!array_key_exists('surfaceTotal', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class, 'surfaceTotal');
        }
        $dataArray['surfaceTotal'] = $data->surfaceTotal;
        if (!array_key_exists('surfaceToShare', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class, 'surfaceToShare');
        }
        $dataArray['surfaceToShare'] = $data->surfaceToShare;
        if (!array_key_exists('city', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class, 'city');
        }
        $dataArray['city'] = $data->city;
        if (!array_key_exists('altitude', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class, 'altitude');
        }
        $dataArray['altitude'] = $data->altitude;
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $value = $data->postalCode;
            if (is_string($data->postalCode)) {
                $value = $data->postalCode;
            } elseif (is_null($data->postalCode)) {
                $value = $data->postalCode;
            }
            $dataArray['postalCode'] = $value;
        }
        if (array_key_exists('areaType', get_object_vars($data)) && null !== ($data->areaType ?? null)) {
            $value_1 = $data->areaType;
            if (is_string($data->areaType)) {
                $value_1 = $data->areaType;
            } elseif (is_null($data->areaType)) {
                $value_1 = $data->areaType;
            }
            $dataArray['areaType'] = $value_1;
        }
        if (array_key_exists('waterAccess', get_object_vars($data)) && null !== ($data->waterAccess ?? null)) {
            $value_2 = $data->waterAccess;
            if (is_bool($data->waterAccess)) {
                $value_2 = $data->waterAccess;
            } elseif (is_null($data->waterAccess)) {
                $value_2 = $data->waterAccess;
            }
            $dataArray['waterAccess'] = $value_2;
        }
        if (array_key_exists('toolsAvailable', get_object_vars($data)) && null !== ($data->toolsAvailable ?? null)) {
            $value_3 = $data->toolsAvailable;
            if (is_bool($data->toolsAvailable)) {
                $value_3 = $data->toolsAvailable;
            } elseif (is_null($data->toolsAvailable)) {
                $value_3 = $data->toolsAvailable;
            }
            $dataArray['toolsAvailable'] = $value_3;
        }
        if (array_key_exists('storageAvailable', get_object_vars($data)) && null !== ($data->storageAvailable ?? null)) {
            $value_4 = $data->storageAvailable;
            if (is_bool($data->storageAvailable)) {
                $value_4 = $data->storageAvailable;
            } elseif (is_null($data->storageAvailable)) {
                $value_4 = $data->storageAvailable;
            }
            $dataArray['storageAvailable'] = $value_4;
        }
        if (array_key_exists('accessibleForReducedMobility', get_object_vars($data)) && null !== ($data->accessibleForReducedMobility ?? null)) {
            $value_5 = $data->accessibleForReducedMobility;
            if (is_bool($data->accessibleForReducedMobility)) {
                $value_5 = $data->accessibleForReducedMobility;
            } elseif (is_null($data->accessibleForReducedMobility)) {
                $value_5 = $data->accessibleForReducedMobility;
            }
            $dataArray['accessibleForReducedMobility'] = $value_5;
        }
        if (array_key_exists('sunExposure', get_object_vars($data)) && null !== ($data->sunExposure ?? null)) {
            $value_6 = $data->sunExposure;
            if (is_string($data->sunExposure)) {
                $value_6 = $data->sunExposure;
            } elseif (is_null($data->sunExposure)) {
                $value_6 = $data->sunExposure;
            }
            $dataArray['sunExposure'] = $value_6;
        }
        if (array_key_exists('soilType', get_object_vars($data)) && null !== ($data->soilType ?? null)) {
            $value_7 = $data->soilType;
            if (is_string($data->soilType)) {
                $value_7 = $data->soilType;
            } elseif (is_null($data->soilType)) {
                $value_7 = $data->soilType;
            }
            $dataArray['soilType'] = $value_7;
        }
        if (array_key_exists('rules', get_object_vars($data)) && null !== ($data->rules ?? null)) {
            $values = [];
            foreach ($data->rules as $value_8) {
                $values[] = $value_8;
            }
            $dataArray['rules'] = $values;
        }
        if (array_key_exists('compensation', get_object_vars($data)) && null !== ($data->compensation ?? null)) {
            $value_9 = $data->compensation;
            if (is_string($data->compensation)) {
                $value_9 = $data->compensation;
            } elseif (is_null($data->compensation)) {
                $value_9 = $data->compensation;
            }
            $dataArray['compensation'] = $value_9;
        }
        if (array_key_exists('availableFrom', get_object_vars($data)) && null !== ($data->availableFrom ?? null)) {
            $dataArray['availableFrom'] = $data->availableFrom?->format('Y-m-d');
        }
        if (array_key_exists('availableUntil', get_object_vars($data)) && null !== ($data->availableUntil ?? null)) {
            $dataArray['availableUntil'] = $data->availableUntil?->format('Y-m-d');
        }
        if (array_key_exists('activities', get_object_vars($data)) && null !== ($data->activities ?? null)) {
            $values_1 = [];
            foreach ($data->activities as $value_10) {
                $values_1[] = $value_10;
            }
            $dataArray['activities'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_11) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_11;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class => false];
    }
}