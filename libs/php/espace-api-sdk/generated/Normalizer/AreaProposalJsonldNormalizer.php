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
class AreaProposalJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld();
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
        if (\array_key_exists('surfaceTotal', $data) && $data['surfaceTotal'] !== null) {
            $value_4 = $data['surfaceTotal'];
            if (is_int($data['surfaceTotal'])) {
                $value_4 = $data['surfaceTotal'];
            } elseif (is_null($data['surfaceTotal'])) {
                $value_4 = $data['surfaceTotal'];
            }
            $object->surfaceTotal = $value_4;
            unset($data['surfaceTotal']);
        }
        elseif (\array_key_exists('surfaceTotal', $data)) {
            $object->surfaceTotal = null;
            unset($data['surfaceTotal']);
        }
        if (\array_key_exists('surfaceToShare', $data) && $data['surfaceToShare'] !== null) {
            $value_5 = $data['surfaceToShare'];
            if (is_int($data['surfaceToShare'])) {
                $value_5 = $data['surfaceToShare'];
            } elseif (is_null($data['surfaceToShare'])) {
                $value_5 = $data['surfaceToShare'];
            }
            $object->surfaceToShare = $value_5;
            unset($data['surfaceToShare']);
        }
        elseif (\array_key_exists('surfaceToShare', $data)) {
            $object->surfaceToShare = null;
            unset($data['surfaceToShare']);
        }
        if (\array_key_exists('city', $data) && $data['city'] !== null) {
            $value_6 = $data['city'];
            if (is_string($data['city'])) {
                $value_6 = $data['city'];
            } elseif (is_null($data['city'])) {
                $value_6 = $data['city'];
            }
            $object->city = $value_6;
            unset($data['city']);
        }
        elseif (\array_key_exists('city', $data)) {
            $object->city = null;
            unset($data['city']);
        }
        if (\array_key_exists('altitude', $data) && $data['altitude'] !== null) {
            $value_7 = $data['altitude'];
            if (is_int($data['altitude'])) {
                $value_7 = $data['altitude'];
            } elseif (is_null($data['altitude'])) {
                $value_7 = $data['altitude'];
            }
            $object->altitude = $value_7;
            unset($data['altitude']);
        }
        elseif (\array_key_exists('altitude', $data)) {
            $object->altitude = null;
            unset($data['altitude']);
        }
        if (\array_key_exists('postalCode', $data) && $data['postalCode'] !== null) {
            $value_8 = $data['postalCode'];
            if (is_string($data['postalCode'])) {
                $value_8 = $data['postalCode'];
            } elseif (is_null($data['postalCode'])) {
                $value_8 = $data['postalCode'];
            }
            $object->postalCode = $value_8;
            unset($data['postalCode']);
        }
        elseif (\array_key_exists('postalCode', $data)) {
            $object->postalCode = null;
            unset($data['postalCode']);
        }
        if (\array_key_exists('latitude', $data) && $data['latitude'] !== null) {
            $value_9 = $data['latitude'];
            if (is_float($data['latitude'])) {
                $value_9 = $data['latitude'];
            } elseif (is_null($data['latitude'])) {
                $value_9 = $data['latitude'];
            }
            $object->latitude = $value_9;
            unset($data['latitude']);
        }
        elseif (\array_key_exists('latitude', $data)) {
            $object->latitude = null;
            unset($data['latitude']);
        }
        if (\array_key_exists('longitude', $data) && $data['longitude'] !== null) {
            $value_10 = $data['longitude'];
            if (is_float($data['longitude'])) {
                $value_10 = $data['longitude'];
            } elseif (is_null($data['longitude'])) {
                $value_10 = $data['longitude'];
            }
            $object->longitude = $value_10;
            unset($data['longitude']);
        }
        elseif (\array_key_exists('longitude', $data)) {
            $object->longitude = null;
            unset($data['longitude']);
        }
        if (\array_key_exists('distance', $data) && $data['distance'] !== null) {
            $value_11 = $data['distance'];
            if (is_float($data['distance'])) {
                $value_11 = $data['distance'];
            } elseif (is_null($data['distance'])) {
                $value_11 = $data['distance'];
            }
            $object->distance = $value_11;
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
        if (\array_key_exists('areaType', $data) && $data['areaType'] !== null) {
            $value_12 = $data['areaType'];
            if (is_string($data['areaType'])) {
                $value_12 = $data['areaType'];
            } elseif (is_null($data['areaType'])) {
                $value_12 = $data['areaType'];
            }
            $object->areaType = $value_12;
            unset($data['areaType']);
        }
        elseif (\array_key_exists('areaType', $data)) {
            $object->areaType = null;
            unset($data['areaType']);
        }
        if (\array_key_exists('waterAccess', $data) && $data['waterAccess'] !== null) {
            $value_13 = $data['waterAccess'];
            if (is_bool($data['waterAccess'])) {
                $value_13 = $data['waterAccess'];
            } elseif (is_null($data['waterAccess'])) {
                $value_13 = $data['waterAccess'];
            }
            $object->waterAccess = $value_13;
            unset($data['waterAccess']);
        }
        elseif (\array_key_exists('waterAccess', $data)) {
            $object->waterAccess = null;
            unset($data['waterAccess']);
        }
        if (\array_key_exists('toolsAvailable', $data) && $data['toolsAvailable'] !== null) {
            $value_14 = $data['toolsAvailable'];
            if (is_bool($data['toolsAvailable'])) {
                $value_14 = $data['toolsAvailable'];
            } elseif (is_null($data['toolsAvailable'])) {
                $value_14 = $data['toolsAvailable'];
            }
            $object->toolsAvailable = $value_14;
            unset($data['toolsAvailable']);
        }
        elseif (\array_key_exists('toolsAvailable', $data)) {
            $object->toolsAvailable = null;
            unset($data['toolsAvailable']);
        }
        if (\array_key_exists('storageAvailable', $data) && $data['storageAvailable'] !== null) {
            $value_15 = $data['storageAvailable'];
            if (is_bool($data['storageAvailable'])) {
                $value_15 = $data['storageAvailable'];
            } elseif (is_null($data['storageAvailable'])) {
                $value_15 = $data['storageAvailable'];
            }
            $object->storageAvailable = $value_15;
            unset($data['storageAvailable']);
        }
        elseif (\array_key_exists('storageAvailable', $data)) {
            $object->storageAvailable = null;
            unset($data['storageAvailable']);
        }
        if (\array_key_exists('accessibleForReducedMobility', $data) && $data['accessibleForReducedMobility'] !== null) {
            $value_16 = $data['accessibleForReducedMobility'];
            if (is_bool($data['accessibleForReducedMobility'])) {
                $value_16 = $data['accessibleForReducedMobility'];
            } elseif (is_null($data['accessibleForReducedMobility'])) {
                $value_16 = $data['accessibleForReducedMobility'];
            }
            $object->accessibleForReducedMobility = $value_16;
            unset($data['accessibleForReducedMobility']);
        }
        elseif (\array_key_exists('accessibleForReducedMobility', $data)) {
            $object->accessibleForReducedMobility = null;
            unset($data['accessibleForReducedMobility']);
        }
        if (\array_key_exists('sunExposure', $data) && $data['sunExposure'] !== null) {
            $value_17 = $data['sunExposure'];
            if (is_string($data['sunExposure'])) {
                $value_17 = $data['sunExposure'];
            } elseif (is_null($data['sunExposure'])) {
                $value_17 = $data['sunExposure'];
            }
            $object->sunExposure = $value_17;
            unset($data['sunExposure']);
        }
        elseif (\array_key_exists('sunExposure', $data)) {
            $object->sunExposure = null;
            unset($data['sunExposure']);
        }
        if (\array_key_exists('soilType', $data) && $data['soilType'] !== null) {
            $value_18 = $data['soilType'];
            if (is_string($data['soilType'])) {
                $value_18 = $data['soilType'];
            } elseif (is_null($data['soilType'])) {
                $value_18 = $data['soilType'];
            }
            $object->soilType = $value_18;
            unset($data['soilType']);
        }
        elseif (\array_key_exists('soilType', $data)) {
            $object->soilType = null;
            unset($data['soilType']);
        }
        if (\array_key_exists('rules', $data)) {
            $values = [];
            foreach ($data['rules'] as $value_19) {
                $values[] = $value_19;
            }
            $object->rules = $values;
            unset($data['rules']);
        }
        if (\array_key_exists('compensation', $data) && $data['compensation'] !== null) {
            $value_20 = $data['compensation'];
            if (is_string($data['compensation'])) {
                $value_20 = $data['compensation'];
            } elseif (is_null($data['compensation'])) {
                $value_20 = $data['compensation'];
            }
            $object->compensation = $value_20;
            unset($data['compensation']);
        }
        elseif (\array_key_exists('compensation', $data)) {
            $object->compensation = null;
            unset($data['compensation']);
        }
        if (\array_key_exists('photos', $data)) {
            $values_1 = [];
            foreach ($data['photos'] as $value_21) {
                $values_1[] = $this->denormalizer->denormalize($value_21, \Lychen\EspaceApiSdk\Generated\Model\PhotoJsonld::class, 'json', $context);
            }
            $object->photos = $values_1;
            unset($data['photos']);
        }
        if (\array_key_exists('proposerFirstName', $data) && $data['proposerFirstName'] !== null) {
            $value_22 = $data['proposerFirstName'];
            if (is_string($data['proposerFirstName'])) {
                $value_22 = $data['proposerFirstName'];
            } elseif (is_null($data['proposerFirstName'])) {
                $value_22 = $data['proposerFirstName'];
            }
            $object->proposerFirstName = $value_22;
            unset($data['proposerFirstName']);
        }
        elseif (\array_key_exists('proposerFirstName', $data)) {
            $object->proposerFirstName = null;
            unset($data['proposerFirstName']);
        }
        if (\array_key_exists('proposerLastName', $data) && $data['proposerLastName'] !== null) {
            $value_23 = $data['proposerLastName'];
            if (is_string($data['proposerLastName'])) {
                $value_23 = $data['proposerLastName'];
            } elseif (is_null($data['proposerLastName'])) {
                $value_23 = $data['proposerLastName'];
            }
            $object->proposerLastName = $value_23;
            unset($data['proposerLastName']);
        }
        elseif (\array_key_exists('proposerLastName', $data)) {
            $object->proposerLastName = null;
            unset($data['proposerLastName']);
        }
        if (\array_key_exists('mine', $data) && $data['mine'] !== null) {
            $value_24 = $data['mine'];
            if (is_bool($data['mine'])) {
                $value_24 = $data['mine'];
            } elseif (is_null($data['mine'])) {
                $value_24 = $data['mine'];
            }
            $object->mine = $value_24;
            unset($data['mine']);
        }
        elseif (\array_key_exists('mine', $data)) {
            $object->mine = null;
            unset($data['mine']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_25 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_25 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_25 = $data['uuid'];
            }
            $object->uuid = $value_25;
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
            $value_26 = $data['place'];
            if (is_string($data['place'])) {
                $value_26 = $data['place'];
            } elseif (is_null($data['place'])) {
                $value_26 = $data['place'];
            }
            $object->place = $value_26;
            unset($data['place']);
        }
        elseif (\array_key_exists('place', $data)) {
            $object->place = null;
            unset($data['place']);
        }
        if (\array_key_exists('activities', $data)) {
            $values_2 = [];
            foreach ($data['activities'] as $value_27) {
                $values_2[] = $value_27;
            }
            $object->activities = $values_2;
            unset($data['activities']);
        }
        foreach ($data as $key => $value_28) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_28;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld::class, 'type');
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
        if (array_key_exists('surfaceTotal', get_object_vars($data)) && null !== ($data->surfaceTotal ?? null)) {
            $value_4 = $data->surfaceTotal;
            if (is_int($data->surfaceTotal)) {
                $value_4 = $data->surfaceTotal;
            } elseif (is_null($data->surfaceTotal)) {
                $value_4 = $data->surfaceTotal;
            }
            $dataArray['surfaceTotal'] = $value_4;
        }
        if (array_key_exists('surfaceToShare', get_object_vars($data)) && null !== ($data->surfaceToShare ?? null)) {
            $value_5 = $data->surfaceToShare;
            if (is_int($data->surfaceToShare)) {
                $value_5 = $data->surfaceToShare;
            } elseif (is_null($data->surfaceToShare)) {
                $value_5 = $data->surfaceToShare;
            }
            $dataArray['surfaceToShare'] = $value_5;
        }
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $value_6 = $data->city;
            if (is_string($data->city)) {
                $value_6 = $data->city;
            } elseif (is_null($data->city)) {
                $value_6 = $data->city;
            }
            $dataArray['city'] = $value_6;
        }
        if (array_key_exists('altitude', get_object_vars($data)) && null !== ($data->altitude ?? null)) {
            $value_7 = $data->altitude;
            if (is_int($data->altitude)) {
                $value_7 = $data->altitude;
            } elseif (is_null($data->altitude)) {
                $value_7 = $data->altitude;
            }
            $dataArray['altitude'] = $value_7;
        }
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $value_8 = $data->postalCode;
            if (is_string($data->postalCode)) {
                $value_8 = $data->postalCode;
            } elseif (is_null($data->postalCode)) {
                $value_8 = $data->postalCode;
            }
            $dataArray['postalCode'] = $value_8;
        }
        if (array_key_exists('latitude', get_object_vars($data)) && null !== ($data->latitude ?? null)) {
            $value_9 = $data->latitude;
            if (is_float($data->latitude)) {
                $value_9 = $data->latitude;
            } elseif (is_null($data->latitude)) {
                $value_9 = $data->latitude;
            }
            $dataArray['latitude'] = $value_9;
        }
        if (array_key_exists('longitude', get_object_vars($data)) && null !== ($data->longitude ?? null)) {
            $value_10 = $data->longitude;
            if (is_float($data->longitude)) {
                $value_10 = $data->longitude;
            } elseif (is_null($data->longitude)) {
                $value_10 = $data->longitude;
            }
            $dataArray['longitude'] = $value_10;
        }
        if (array_key_exists('distance', get_object_vars($data)) && null !== ($data->distance ?? null)) {
            $value_11 = $data->distance;
            if (is_float($data->distance)) {
                $value_11 = $data->distance;
            } elseif (is_null($data->distance)) {
                $value_11 = $data->distance;
            }
            $dataArray['distance'] = $value_11;
        }
        if (array_key_exists('availableFrom', get_object_vars($data)) && null !== ($data->availableFrom ?? null)) {
            $dataArray['availableFrom'] = $data->availableFrom?->format('Y-m-d');
        }
        if (array_key_exists('availableUntil', get_object_vars($data)) && null !== ($data->availableUntil ?? null)) {
            $dataArray['availableUntil'] = $data->availableUntil?->format('Y-m-d');
        }
        if (array_key_exists('areaType', get_object_vars($data)) && null !== ($data->areaType ?? null)) {
            $value_12 = $data->areaType;
            if (is_string($data->areaType)) {
                $value_12 = $data->areaType;
            } elseif (is_null($data->areaType)) {
                $value_12 = $data->areaType;
            }
            $dataArray['areaType'] = $value_12;
        }
        if (array_key_exists('waterAccess', get_object_vars($data)) && null !== ($data->waterAccess ?? null)) {
            $value_13 = $data->waterAccess;
            if (is_bool($data->waterAccess)) {
                $value_13 = $data->waterAccess;
            } elseif (is_null($data->waterAccess)) {
                $value_13 = $data->waterAccess;
            }
            $dataArray['waterAccess'] = $value_13;
        }
        if (array_key_exists('toolsAvailable', get_object_vars($data)) && null !== ($data->toolsAvailable ?? null)) {
            $value_14 = $data->toolsAvailable;
            if (is_bool($data->toolsAvailable)) {
                $value_14 = $data->toolsAvailable;
            } elseif (is_null($data->toolsAvailable)) {
                $value_14 = $data->toolsAvailable;
            }
            $dataArray['toolsAvailable'] = $value_14;
        }
        if (array_key_exists('storageAvailable', get_object_vars($data)) && null !== ($data->storageAvailable ?? null)) {
            $value_15 = $data->storageAvailable;
            if (is_bool($data->storageAvailable)) {
                $value_15 = $data->storageAvailable;
            } elseif (is_null($data->storageAvailable)) {
                $value_15 = $data->storageAvailable;
            }
            $dataArray['storageAvailable'] = $value_15;
        }
        if (array_key_exists('accessibleForReducedMobility', get_object_vars($data)) && null !== ($data->accessibleForReducedMobility ?? null)) {
            $value_16 = $data->accessibleForReducedMobility;
            if (is_bool($data->accessibleForReducedMobility)) {
                $value_16 = $data->accessibleForReducedMobility;
            } elseif (is_null($data->accessibleForReducedMobility)) {
                $value_16 = $data->accessibleForReducedMobility;
            }
            $dataArray['accessibleForReducedMobility'] = $value_16;
        }
        if (array_key_exists('sunExposure', get_object_vars($data)) && null !== ($data->sunExposure ?? null)) {
            $value_17 = $data->sunExposure;
            if (is_string($data->sunExposure)) {
                $value_17 = $data->sunExposure;
            } elseif (is_null($data->sunExposure)) {
                $value_17 = $data->sunExposure;
            }
            $dataArray['sunExposure'] = $value_17;
        }
        if (array_key_exists('soilType', get_object_vars($data)) && null !== ($data->soilType ?? null)) {
            $value_18 = $data->soilType;
            if (is_string($data->soilType)) {
                $value_18 = $data->soilType;
            } elseif (is_null($data->soilType)) {
                $value_18 = $data->soilType;
            }
            $dataArray['soilType'] = $value_18;
        }
        if (array_key_exists('rules', get_object_vars($data)) && null !== ($data->rules ?? null)) {
            $values = [];
            foreach ($data->rules as $value_19) {
                $values[] = $value_19;
            }
            $dataArray['rules'] = $values;
        }
        if (array_key_exists('compensation', get_object_vars($data)) && null !== ($data->compensation ?? null)) {
            $value_20 = $data->compensation;
            if (is_string($data->compensation)) {
                $value_20 = $data->compensation;
            } elseif (is_null($data->compensation)) {
                $value_20 = $data->compensation;
            }
            $dataArray['compensation'] = $value_20;
        }
        if (array_key_exists('photos', get_object_vars($data)) && null !== ($data->photos ?? null)) {
            $values_1 = [];
            foreach ($data->photos as $value_21) {
                $normalized_1 = $value_21 === null ? null : $this->normalizer->normalize($value_21, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Lychen\EspaceApiSdk\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['photos'] = $values_1;
        }
        if (array_key_exists('proposerFirstName', get_object_vars($data)) && null !== ($data->proposerFirstName ?? null)) {
            $value_22 = $data->proposerFirstName;
            if (is_string($data->proposerFirstName)) {
                $value_22 = $data->proposerFirstName;
            } elseif (is_null($data->proposerFirstName)) {
                $value_22 = $data->proposerFirstName;
            }
            $dataArray['proposerFirstName'] = $value_22;
        }
        if (array_key_exists('proposerLastName', get_object_vars($data)) && null !== ($data->proposerLastName ?? null)) {
            $value_23 = $data->proposerLastName;
            if (is_string($data->proposerLastName)) {
                $value_23 = $data->proposerLastName;
            } elseif (is_null($data->proposerLastName)) {
                $value_23 = $data->proposerLastName;
            }
            $dataArray['proposerLastName'] = $value_23;
        }
        if (array_key_exists('mine', get_object_vars($data)) && null !== ($data->mine ?? null)) {
            $value_24 = $data->mine;
            if (is_bool($data->mine)) {
                $value_24 = $data->mine;
            } elseif (is_null($data->mine)) {
                $value_24 = $data->mine;
            }
            $dataArray['mine'] = $value_24;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_25 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_25 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_25 = $data->uuid;
            }
            $dataArray['uuid'] = $value_25;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('place', get_object_vars($data)) && null !== ($data->place ?? null)) {
            $value_26 = $data->place;
            if (is_string($data->place)) {
                $value_26 = $data->place;
            } elseif (is_null($data->place)) {
                $value_26 = $data->place;
            }
            $dataArray['place'] = $value_26;
        }
        if (array_key_exists('activities', get_object_vars($data)) && null !== ($data->activities ?? null)) {
            $values_2 = [];
            foreach ($data->activities as $value_27) {
                $values_2[] = $value_27;
            }
            $dataArray['activities'] = $values_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_28) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_28;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld::class => false];
    }
}