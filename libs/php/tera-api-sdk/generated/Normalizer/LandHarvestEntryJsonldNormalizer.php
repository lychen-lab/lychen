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
class LandHarvestEntryJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld();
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
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\TeraApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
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
        if (\array_key_exists('weight', $data) && $data['weight'] !== null) {
            $value_1 = $data['weight'];
            if (is_int($data['weight'])) {
                $value_1 = $data['weight'];
            } elseif (is_null($data['weight'])) {
                $value_1 = $data['weight'];
            }
            $object->weight = $value_1;
            unset($data['weight']);
        }
        elseif (\array_key_exists('weight', $data)) {
            $object->weight = null;
            unset($data['weight']);
        }
        if (\array_key_exists('notes', $data)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data['notes'] as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $object->notes = $values;
            unset($data['notes']);
        }
        if (\array_key_exists('harvestedAt', $data) && $data['harvestedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['harvestedAt']);
            if (false === $date) {
                if (is_string($data['harvestedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['harvestedAt'])) {
                    try {
                        $date = new \DateTime($data['harvestedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['harvestedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['harvestedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->harvestedAt = $date;
            unset($data['harvestedAt']);
        }
        elseif (\array_key_exists('harvestedAt', $data)) {
            $object->harvestedAt = null;
            unset($data['harvestedAt']);
        }
        if (\array_key_exists('quality', $data)) {
            $object->quality = $data['quality'];
            unset($data['quality']);
        }
        if (\array_key_exists('plantId', $data) && $data['plantId'] !== null) {
            $value_3 = $data['plantId'];
            if (is_string($data['plantId'])) {
                $value_3 = $data['plantId'];
            } elseif (is_null($data['plantId'])) {
                $value_3 = $data['plantId'];
            }
            $object->plantId = $value_3;
            unset($data['plantId']);
        }
        elseif (\array_key_exists('plantId', $data)) {
            $object->plantId = null;
            unset($data['plantId']);
        }
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value_4 = $data['land'];
            if (is_string($data['land'])) {
                $value_4 = $data['land'];
            } elseif (is_null($data['land'])) {
                $value_4 = $data['land'];
            }
            $object->land = $value_4;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_5 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_5 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_5 = $data['uuid'];
            }
            $object->uuid = $value_5;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_1) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_1 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_1;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_2) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
        }
        foreach ($data as $key_1 => $value_6) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_6;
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
                $value = \is_iterable($normalized) ? new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('weight', get_object_vars($data)) && null !== ($data->weight ?? null)) {
            $value_1 = $data->weight;
            if (is_int($data->weight)) {
                $value_1 = $data->weight;
            } elseif (is_null($data->weight)) {
                $value_1 = $data->weight;
            }
            $dataArray['weight'] = $value_1;
        }
        if (array_key_exists('notes', get_object_vars($data)) && null !== ($data->notes ?? null)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data->notes as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $dataArray['notes'] = $values;
        }
        if (array_key_exists('harvestedAt', get_object_vars($data)) && null !== ($data->harvestedAt ?? null)) {
            $dataArray['harvestedAt'] = $data->harvestedAt?->format('000000' === $data->harvestedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('quality', get_object_vars($data)) && null !== ($data->quality ?? null)) {
            $dataArray['quality'] = $data->quality;
        }
        if (array_key_exists('plantId', get_object_vars($data)) && null !== ($data->plantId ?? null)) {
            $value_3 = $data->plantId;
            if (is_string($data->plantId)) {
                $value_3 = $data->plantId;
            } elseif (is_null($data->plantId)) {
                $value_3 = $data->plantId;
            }
            $dataArray['plantId'] = $value_3;
        }
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value_4 = $data->land;
            if (is_string($data->land)) {
                $value_4 = $data->land;
            } elseif (is_null($data->land)) {
                $value_4 = $data->land;
            }
            $dataArray['land'] = $value_4;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_5 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_5 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_5 = $data->uuid;
            }
            $dataArray['uuid'] = $value_5;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_6) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld::class => false];
    }
}