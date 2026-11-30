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
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $value_1 = $data['description'];
            if (is_string($data['description'])) {
                $value_1 = $data['description'];
            } elseif (is_null($data['description'])) {
                $value_1 = $data['description'];
            }
            $object->description = $value_1;
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        if (\array_key_exists('archivedAt', $data) && $data['archivedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['archivedAt']);
            if (false === $date) {
                if (is_string($data['archivedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['archivedAt'])) {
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
            $value_2 = $data['rejectionReason'];
            if (is_string($data['rejectionReason'])) {
                $value_2 = $data['rejectionReason'];
            } elseif (is_null($data['rejectionReason'])) {
                $value_2 = $data['rejectionReason'];
            }
            $object->rejectionReason = $value_2;
            unset($data['rejectionReason']);
        }
        elseif (\array_key_exists('rejectionReason', $data)) {
            $object->rejectionReason = null;
            unset($data['rejectionReason']);
        }
        if (\array_key_exists('surfaceTotal', $data) && $data['surfaceTotal'] !== null) {
            $value_3 = $data['surfaceTotal'];
            if (is_int($data['surfaceTotal'])) {
                $value_3 = $data['surfaceTotal'];
            } elseif (is_null($data['surfaceTotal'])) {
                $value_3 = $data['surfaceTotal'];
            }
            $object->surfaceTotal = $value_3;
            unset($data['surfaceTotal']);
        }
        elseif (\array_key_exists('surfaceTotal', $data)) {
            $object->surfaceTotal = null;
            unset($data['surfaceTotal']);
        }
        if (\array_key_exists('surfaceToShare', $data) && $data['surfaceToShare'] !== null) {
            $value_4 = $data['surfaceToShare'];
            if (is_int($data['surfaceToShare'])) {
                $value_4 = $data['surfaceToShare'];
            } elseif (is_null($data['surfaceToShare'])) {
                $value_4 = $data['surfaceToShare'];
            }
            $object->surfaceToShare = $value_4;
            unset($data['surfaceToShare']);
        }
        elseif (\array_key_exists('surfaceToShare', $data)) {
            $object->surfaceToShare = null;
            unset($data['surfaceToShare']);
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
        if (\array_key_exists('altitude', $data) && $data['altitude'] !== null) {
            $value_6 = $data['altitude'];
            if (is_int($data['altitude'])) {
                $value_6 = $data['altitude'];
            } elseif (is_null($data['altitude'])) {
                $value_6 = $data['altitude'];
            }
            $object->altitude = $value_6;
            unset($data['altitude']);
        }
        elseif (\array_key_exists('altitude', $data)) {
            $object->altitude = null;
            unset($data['altitude']);
        }
        if (\array_key_exists('proposerFirstName', $data) && $data['proposerFirstName'] !== null) {
            $value_7 = $data['proposerFirstName'];
            if (is_string($data['proposerFirstName'])) {
                $value_7 = $data['proposerFirstName'];
            } elseif (is_null($data['proposerFirstName'])) {
                $value_7 = $data['proposerFirstName'];
            }
            $object->proposerFirstName = $value_7;
            unset($data['proposerFirstName']);
        }
        elseif (\array_key_exists('proposerFirstName', $data)) {
            $object->proposerFirstName = null;
            unset($data['proposerFirstName']);
        }
        if (\array_key_exists('proposerLastName', $data) && $data['proposerLastName'] !== null) {
            $value_8 = $data['proposerLastName'];
            if (is_string($data['proposerLastName'])) {
                $value_8 = $data['proposerLastName'];
            } elseif (is_null($data['proposerLastName'])) {
                $value_8 = $data['proposerLastName'];
            }
            $object->proposerLastName = $value_8;
            unset($data['proposerLastName']);
        }
        elseif (\array_key_exists('proposerLastName', $data)) {
            $object->proposerLastName = null;
            unset($data['proposerLastName']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_9 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_9 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_9 = $data['uuid'];
            }
            $object->uuid = $value_9;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_1) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_1 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_1;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('place', $data) && $data['place'] !== null) {
            $value_10 = $data['place'];
            if (is_string($data['place'])) {
                $value_10 = $data['place'];
            } elseif (is_null($data['place'])) {
                $value_10 = $data['place'];
            }
            $object->place = $value_10;
            unset($data['place']);
        }
        elseif (\array_key_exists('place', $data)) {
            $object->place = null;
            unset($data['place']);
        }
        if (\array_key_exists('activities', $data)) {
            $values = [];
            foreach ($data['activities'] as $value_11) {
                $values[] = $value_11;
            }
            $object->activities = $values;
            unset($data['activities']);
        }
        foreach ($data as $key => $value_12) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_12;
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
        if (array_key_exists('title', get_object_vars($data)) && null !== ($data->title ?? null)) {
            $value = $data->title;
            if (is_string($data->title)) {
                $value = $data->title;
            } elseif (is_null($data->title)) {
                $value = $data->title;
            }
            $dataArray['title'] = $value;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $value_1 = $data->description;
            if (is_string($data->description)) {
                $value_1 = $data->description;
            } elseif (is_null($data->description)) {
                $value_1 = $data->description;
            }
            $dataArray['description'] = $value_1;
        }
        if (array_key_exists('archivedAt', get_object_vars($data)) && null !== ($data->archivedAt ?? null)) {
            $dataArray['archivedAt'] = $data->archivedAt?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('rejectionReason', get_object_vars($data)) && null !== ($data->rejectionReason ?? null)) {
            $value_2 = $data->rejectionReason;
            if (is_string($data->rejectionReason)) {
                $value_2 = $data->rejectionReason;
            } elseif (is_null($data->rejectionReason)) {
                $value_2 = $data->rejectionReason;
            }
            $dataArray['rejectionReason'] = $value_2;
        }
        if (array_key_exists('surfaceTotal', get_object_vars($data)) && null !== ($data->surfaceTotal ?? null)) {
            $value_3 = $data->surfaceTotal;
            if (is_int($data->surfaceTotal)) {
                $value_3 = $data->surfaceTotal;
            } elseif (is_null($data->surfaceTotal)) {
                $value_3 = $data->surfaceTotal;
            }
            $dataArray['surfaceTotal'] = $value_3;
        }
        if (array_key_exists('surfaceToShare', get_object_vars($data)) && null !== ($data->surfaceToShare ?? null)) {
            $value_4 = $data->surfaceToShare;
            if (is_int($data->surfaceToShare)) {
                $value_4 = $data->surfaceToShare;
            } elseif (is_null($data->surfaceToShare)) {
                $value_4 = $data->surfaceToShare;
            }
            $dataArray['surfaceToShare'] = $value_4;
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
        if (array_key_exists('altitude', get_object_vars($data)) && null !== ($data->altitude ?? null)) {
            $value_6 = $data->altitude;
            if (is_int($data->altitude)) {
                $value_6 = $data->altitude;
            } elseif (is_null($data->altitude)) {
                $value_6 = $data->altitude;
            }
            $dataArray['altitude'] = $value_6;
        }
        if (array_key_exists('proposerFirstName', get_object_vars($data)) && null !== ($data->proposerFirstName ?? null)) {
            $value_7 = $data->proposerFirstName;
            if (is_string($data->proposerFirstName)) {
                $value_7 = $data->proposerFirstName;
            } elseif (is_null($data->proposerFirstName)) {
                $value_7 = $data->proposerFirstName;
            }
            $dataArray['proposerFirstName'] = $value_7;
        }
        if (array_key_exists('proposerLastName', get_object_vars($data)) && null !== ($data->proposerLastName ?? null)) {
            $value_8 = $data->proposerLastName;
            if (is_string($data->proposerLastName)) {
                $value_8 = $data->proposerLastName;
            } elseif (is_null($data->proposerLastName)) {
                $value_8 = $data->proposerLastName;
            }
            $dataArray['proposerLastName'] = $value_8;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_9 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_9 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_9 = $data->uuid;
            }
            $dataArray['uuid'] = $value_9;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('place', get_object_vars($data)) && null !== ($data->place ?? null)) {
            $value_10 = $data->place;
            if (is_string($data->place)) {
                $value_10 = $data->place;
            } elseif (is_null($data->place)) {
                $value_10 = $data->place;
            }
            $dataArray['place'] = $value_10;
        }
        if (array_key_exists('activities', get_object_vars($data)) && null !== ($data->activities ?? null)) {
            $values = [];
            foreach ($data->activities as $value_11) {
                $values[] = $value_11;
            }
            $dataArray['activities'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_12) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_12;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld::class => false];
    }
}