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
class AreaRequestJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld();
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
        if (\array_key_exists('title', $data) && $data['title'] !== null) {
            $value_1 = $data['title'];
            if (is_string($data['title'])) {
                $value_1 = $data['title'];
            } elseif (is_null($data['title'])) {
                $value_1 = $data['title'];
            }
            $object->title = $value_1;
            unset($data['title']);
        }
        elseif (\array_key_exists('title', $data)) {
            $object->title = null;
            unset($data['title']);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $value_2 = $data['description'];
            if (is_string($data['description'])) {
                $value_2 = $data['description'];
            } elseif (is_null($data['description'])) {
                $value_2 = $data['description'];
            }
            $object->description = $value_2;
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        if (\array_key_exists('archivedAt', $data) && $data['archivedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['archivedAt']);
            if (false === $date) {
                if (is_string($data['archivedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['archivedAt'])) {
                    try {
                        $date = new \DateTime($data['archivedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['archivedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['archivedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->archivedAt = $date;
            unset($data['archivedAt']);
        }
        elseif (\array_key_exists('archivedAt', $data)) {
            $object->archivedAt = null;
            unset($data['archivedAt']);
        }
        if (\array_key_exists('rejectionReason', $data) && $data['rejectionReason'] !== null) {
            $value_3 = $data['rejectionReason'];
            if (is_string($data['rejectionReason'])) {
                $value_3 = $data['rejectionReason'];
            } elseif (is_null($data['rejectionReason'])) {
                $value_3 = $data['rejectionReason'];
            }
            $object->rejectionReason = $value_3;
            unset($data['rejectionReason']);
        }
        elseif (\array_key_exists('rejectionReason', $data)) {
            $object->rejectionReason = null;
            unset($data['rejectionReason']);
        }
        if (\array_key_exists('minimalSurfaceRequested', $data) && $data['minimalSurfaceRequested'] !== null) {
            $value_4 = $data['minimalSurfaceRequested'];
            if (is_int($data['minimalSurfaceRequested'])) {
                $value_4 = $data['minimalSurfaceRequested'];
            } elseif (is_null($data['minimalSurfaceRequested'])) {
                $value_4 = $data['minimalSurfaceRequested'];
            }
            $object->minimalSurfaceRequested = $value_4;
            unset($data['minimalSurfaceRequested']);
        }
        elseif (\array_key_exists('minimalSurfaceRequested', $data)) {
            $object->minimalSurfaceRequested = null;
            unset($data['minimalSurfaceRequested']);
        }
        if (\array_key_exists('city', $data) && $data['city'] !== null) {
            $value_5 = $data['city'];
            if (is_string($data['city'])) {
                $value_5 = $data['city'];
            } elseif (is_null($data['city'])) {
                $value_5 = $data['city'];
            }
            $object->city = $value_5;
            unset($data['city']);
        }
        elseif (\array_key_exists('city', $data)) {
            $object->city = null;
            unset($data['city']);
        }
        if (\array_key_exists('postalCode', $data) && $data['postalCode'] !== null) {
            $value_6 = $data['postalCode'];
            if (is_string($data['postalCode'])) {
                $value_6 = $data['postalCode'];
            } elseif (is_null($data['postalCode'])) {
                $value_6 = $data['postalCode'];
            }
            $object->postalCode = $value_6;
            unset($data['postalCode']);
        }
        elseif (\array_key_exists('postalCode', $data)) {
            $object->postalCode = null;
            unset($data['postalCode']);
        }
        if (\array_key_exists('latitude', $data) && $data['latitude'] !== null) {
            $value_7 = $data['latitude'];
            if (is_float($data['latitude'])) {
                $value_7 = $data['latitude'];
            } elseif (is_null($data['latitude'])) {
                $value_7 = $data['latitude'];
            }
            $object->latitude = $value_7;
            unset($data['latitude']);
        }
        elseif (\array_key_exists('latitude', $data)) {
            $object->latitude = null;
            unset($data['latitude']);
        }
        if (\array_key_exists('longitude', $data) && $data['longitude'] !== null) {
            $value_8 = $data['longitude'];
            if (is_float($data['longitude'])) {
                $value_8 = $data['longitude'];
            } elseif (is_null($data['longitude'])) {
                $value_8 = $data['longitude'];
            }
            $object->longitude = $value_8;
            unset($data['longitude']);
        }
        elseif (\array_key_exists('longitude', $data)) {
            $object->longitude = null;
            unset($data['longitude']);
        }
        if (\array_key_exists('distance', $data) && $data['distance'] !== null) {
            $value_9 = $data['distance'];
            if (is_float($data['distance'])) {
                $value_9 = $data['distance'];
            } elseif (is_null($data['distance'])) {
                $value_9 = $data['distance'];
            }
            $object->distance = $value_9;
            unset($data['distance']);
        }
        elseif (\array_key_exists('distance', $data)) {
            $object->distance = null;
            unset($data['distance']);
        }
        if (\array_key_exists('availableFrom', $data) && $data['availableFrom'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['availableFrom']);
            if (false === $date_1) {
                throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['availableFrom'], 'Y-m-d');
            }
            $object->availableFrom = $date_1->setTime(0, 0, 0);
            unset($data['availableFrom']);
        }
        elseif (\array_key_exists('availableFrom', $data)) {
            $object->availableFrom = null;
            unset($data['availableFrom']);
        }
        if (\array_key_exists('availableUntil', $data) && $data['availableUntil'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d', $data['availableUntil']);
            if (false === $date_2) {
                throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['availableUntil'], 'Y-m-d');
            }
            $object->availableUntil = $date_2->setTime(0, 0, 0);
            unset($data['availableUntil']);
        }
        elseif (\array_key_exists('availableUntil', $data)) {
            $object->availableUntil = null;
            unset($data['availableUntil']);
        }
        if (\array_key_exists('areaTypes', $data)) {
            $values = [];
            foreach ($data['areaTypes'] as $value_10) {
                $values[] = $value_10;
            }
            $object->areaTypes = $values;
            unset($data['areaTypes']);
        }
        if (\array_key_exists('searchRadius', $data) && $data['searchRadius'] !== null) {
            $value_11 = $data['searchRadius'];
            if (is_int($data['searchRadius'])) {
                $value_11 = $data['searchRadius'];
            } elseif (is_null($data['searchRadius'])) {
                $value_11 = $data['searchRadius'];
            }
            $object->searchRadius = $value_11;
            unset($data['searchRadius']);
        }
        elseif (\array_key_exists('searchRadius', $data)) {
            $object->searchRadius = null;
            unset($data['searchRadius']);
        }
        if (\array_key_exists('requesterFirstName', $data) && $data['requesterFirstName'] !== null) {
            $value_12 = $data['requesterFirstName'];
            if (is_string($data['requesterFirstName'])) {
                $value_12 = $data['requesterFirstName'];
            } elseif (is_null($data['requesterFirstName'])) {
                $value_12 = $data['requesterFirstName'];
            }
            $object->requesterFirstName = $value_12;
            unset($data['requesterFirstName']);
        }
        elseif (\array_key_exists('requesterFirstName', $data)) {
            $object->requesterFirstName = null;
            unset($data['requesterFirstName']);
        }
        if (\array_key_exists('requesterLastName', $data) && $data['requesterLastName'] !== null) {
            $value_13 = $data['requesterLastName'];
            if (is_string($data['requesterLastName'])) {
                $value_13 = $data['requesterLastName'];
            } elseif (is_null($data['requesterLastName'])) {
                $value_13 = $data['requesterLastName'];
            }
            $object->requesterLastName = $value_13;
            unset($data['requesterLastName']);
        }
        elseif (\array_key_exists('requesterLastName', $data)) {
            $object->requesterLastName = null;
            unset($data['requesterLastName']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_14 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_14 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_14 = $data['uuid'];
            }
            $object->uuid = $value_14;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_3) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_3 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_3;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('place', $data) && $data['place'] !== null) {
            $value_15 = $data['place'];
            if (is_string($data['place'])) {
                $value_15 = $data['place'];
            } elseif (is_null($data['place'])) {
                $value_15 = $data['place'];
            }
            $object->place = $value_15;
            unset($data['place']);
        }
        elseif (\array_key_exists('place', $data)) {
            $object->place = null;
            unset($data['place']);
        }
        if (\array_key_exists('activities', $data)) {
            $values_1 = [];
            foreach ($data['activities'] as $value_16) {
                $values_1[] = $value_16;
            }
            $object->activities = $values_1;
            unset($data['activities']);
        }
        foreach ($data as $key => $value_17) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_17;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('title', get_object_vars($data)) && null !== ($data->title ?? null)) {
            $value_1 = $data->title;
            if (is_string($data->title)) {
                $value_1 = $data->title;
            } elseif (is_null($data->title)) {
                $value_1 = $data->title;
            }
            $dataArray['title'] = $value_1;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $value_2 = $data->description;
            if (is_string($data->description)) {
                $value_2 = $data->description;
            } elseif (is_null($data->description)) {
                $value_2 = $data->description;
            }
            $dataArray['description'] = $value_2;
        }
        if (array_key_exists('archivedAt', get_object_vars($data)) && null !== ($data->archivedAt ?? null)) {
            $dataArray['archivedAt'] = $data->archivedAt?->format('000000' === $data->archivedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('rejectionReason', get_object_vars($data)) && null !== ($data->rejectionReason ?? null)) {
            $value_3 = $data->rejectionReason;
            if (is_string($data->rejectionReason)) {
                $value_3 = $data->rejectionReason;
            } elseif (is_null($data->rejectionReason)) {
                $value_3 = $data->rejectionReason;
            }
            $dataArray['rejectionReason'] = $value_3;
        }
        if (array_key_exists('minimalSurfaceRequested', get_object_vars($data)) && null !== ($data->minimalSurfaceRequested ?? null)) {
            $value_4 = $data->minimalSurfaceRequested;
            if (is_int($data->minimalSurfaceRequested)) {
                $value_4 = $data->minimalSurfaceRequested;
            } elseif (is_null($data->minimalSurfaceRequested)) {
                $value_4 = $data->minimalSurfaceRequested;
            }
            $dataArray['minimalSurfaceRequested'] = $value_4;
        }
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $value_5 = $data->city;
            if (is_string($data->city)) {
                $value_5 = $data->city;
            } elseif (is_null($data->city)) {
                $value_5 = $data->city;
            }
            $dataArray['city'] = $value_5;
        }
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $value_6 = $data->postalCode;
            if (is_string($data->postalCode)) {
                $value_6 = $data->postalCode;
            } elseif (is_null($data->postalCode)) {
                $value_6 = $data->postalCode;
            }
            $dataArray['postalCode'] = $value_6;
        }
        if (array_key_exists('latitude', get_object_vars($data)) && null !== ($data->latitude ?? null)) {
            $value_7 = $data->latitude;
            if (is_float($data->latitude)) {
                $value_7 = $data->latitude;
            } elseif (is_null($data->latitude)) {
                $value_7 = $data->latitude;
            }
            $dataArray['latitude'] = $value_7;
        }
        if (array_key_exists('longitude', get_object_vars($data)) && null !== ($data->longitude ?? null)) {
            $value_8 = $data->longitude;
            if (is_float($data->longitude)) {
                $value_8 = $data->longitude;
            } elseif (is_null($data->longitude)) {
                $value_8 = $data->longitude;
            }
            $dataArray['longitude'] = $value_8;
        }
        if (array_key_exists('distance', get_object_vars($data)) && null !== ($data->distance ?? null)) {
            $value_9 = $data->distance;
            if (is_float($data->distance)) {
                $value_9 = $data->distance;
            } elseif (is_null($data->distance)) {
                $value_9 = $data->distance;
            }
            $dataArray['distance'] = $value_9;
        }
        if (array_key_exists('availableFrom', get_object_vars($data)) && null !== ($data->availableFrom ?? null)) {
            $dataArray['availableFrom'] = $data->availableFrom?->format('Y-m-d');
        }
        if (array_key_exists('availableUntil', get_object_vars($data)) && null !== ($data->availableUntil ?? null)) {
            $dataArray['availableUntil'] = $data->availableUntil?->format('Y-m-d');
        }
        if (array_key_exists('areaTypes', get_object_vars($data)) && null !== ($data->areaTypes ?? null)) {
            $values = [];
            foreach ($data->areaTypes as $value_10) {
                $values[] = $value_10;
            }
            $dataArray['areaTypes'] = $values;
        }
        if (array_key_exists('searchRadius', get_object_vars($data)) && null !== ($data->searchRadius ?? null)) {
            $value_11 = $data->searchRadius;
            if (is_int($data->searchRadius)) {
                $value_11 = $data->searchRadius;
            } elseif (is_null($data->searchRadius)) {
                $value_11 = $data->searchRadius;
            }
            $dataArray['searchRadius'] = $value_11;
        }
        if (array_key_exists('requesterFirstName', get_object_vars($data)) && null !== ($data->requesterFirstName ?? null)) {
            $value_12 = $data->requesterFirstName;
            if (is_string($data->requesterFirstName)) {
                $value_12 = $data->requesterFirstName;
            } elseif (is_null($data->requesterFirstName)) {
                $value_12 = $data->requesterFirstName;
            }
            $dataArray['requesterFirstName'] = $value_12;
        }
        if (array_key_exists('requesterLastName', get_object_vars($data)) && null !== ($data->requesterLastName ?? null)) {
            $value_13 = $data->requesterLastName;
            if (is_string($data->requesterLastName)) {
                $value_13 = $data->requesterLastName;
            } elseif (is_null($data->requesterLastName)) {
                $value_13 = $data->requesterLastName;
            }
            $dataArray['requesterLastName'] = $value_13;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_14 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_14 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_14 = $data->uuid;
            }
            $dataArray['uuid'] = $value_14;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('place', get_object_vars($data)) && null !== ($data->place ?? null)) {
            $value_15 = $data->place;
            if (is_string($data->place)) {
                $value_15 = $data->place;
            } elseif (is_null($data->place)) {
                $value_15 = $data->place;
            }
            $dataArray['place'] = $value_15;
        }
        if (array_key_exists('activities', get_object_vars($data)) && null !== ($data->activities ?? null)) {
            $values_1 = [];
            foreach ($data->activities as $value_16) {
                $values_1[] = $value_16;
            }
            $dataArray['activities'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_17) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_17;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld::class => false];
    }
}