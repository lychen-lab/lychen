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
class LandJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandJsonld();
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
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value_1 = $data['name'];
            if (is_string($data['name'])) {
                $value_1 = $data['name'];
            } elseif (is_null($data['name'])) {
                $value_1 = $data['name'];
            }
            $object->name = $value_1;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('surface', $data) && $data['surface'] !== null) {
            $value_2 = $data['surface'];
            if (is_int($data['surface'])) {
                $value_2 = $data['surface'];
            } elseif (is_null($data['surface'])) {
                $value_2 = $data['surface'];
            }
            $object->surface = $value_2;
            unset($data['surface']);
        }
        elseif (\array_key_exists('surface', $data)) {
            $object->surface = null;
            unset($data['surface']);
        }
        if (\array_key_exists('altitude', $data) && $data['altitude'] !== null) {
            $value_3 = $data['altitude'];
            if (is_int($data['altitude'])) {
                $value_3 = $data['altitude'];
            } elseif (is_null($data['altitude'])) {
                $value_3 = $data['altitude'];
            }
            $object->altitude = $value_3;
            unset($data['altitude']);
        }
        elseif (\array_key_exists('altitude', $data)) {
            $object->altitude = null;
            unset($data['altitude']);
        }
        if (\array_key_exists('landSetting', $data) && $data['landSetting'] !== null) {
            $value_4 = $data['landSetting'];
            if (is_string($data['landSetting'])) {
                $value_4 = $data['landSetting'];
            } elseif (is_null($data['landSetting'])) {
                $value_4 = $data['landSetting'];
            }
            $object->landSetting = $value_4;
            unset($data['landSetting']);
        }
        elseif (\array_key_exists('landSetting', $data)) {
            $object->landSetting = null;
            unset($data['landSetting']);
        }
        if (\array_key_exists('landMembers', $data)) {
            $values = [];
            foreach ($data['landMembers'] as $value_5) {
                $values[] = $value_5;
            }
            $object->landMembers = $values;
            unset($data['landMembers']);
        }
        if (\array_key_exists('landAreas', $data)) {
            $values_1 = [];
            foreach ($data['landAreas'] as $value_6) {
                $values_1[] = $value_6;
            }
            $object->landAreas = $values_1;
            unset($data['landAreas']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_7 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_7 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_7 = $data['uuid'];
            }
            $object->uuid = $value_7;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_1) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_1;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
        }
        foreach ($data as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_8;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $value_1 = $data->name;
            if (is_string($data->name)) {
                $value_1 = $data->name;
            } elseif (is_null($data->name)) {
                $value_1 = $data->name;
            }
            $dataArray['name'] = $value_1;
        }
        if (array_key_exists('surface', get_object_vars($data)) && null !== ($data->surface ?? null)) {
            $value_2 = $data->surface;
            if (is_int($data->surface)) {
                $value_2 = $data->surface;
            } elseif (is_null($data->surface)) {
                $value_2 = $data->surface;
            }
            $dataArray['surface'] = $value_2;
        }
        if (array_key_exists('altitude', get_object_vars($data)) && null !== ($data->altitude ?? null)) {
            $value_3 = $data->altitude;
            if (is_int($data->altitude)) {
                $value_3 = $data->altitude;
            } elseif (is_null($data->altitude)) {
                $value_3 = $data->altitude;
            }
            $dataArray['altitude'] = $value_3;
        }
        if (array_key_exists('landSetting', get_object_vars($data)) && null !== ($data->landSetting ?? null)) {
            $value_4 = $data->landSetting;
            if (is_string($data->landSetting)) {
                $value_4 = $data->landSetting;
            } elseif (is_null($data->landSetting)) {
                $value_4 = $data->landSetting;
            }
            $dataArray['landSetting'] = $value_4;
        }
        if (array_key_exists('landMembers', get_object_vars($data)) && null !== ($data->landMembers ?? null)) {
            $values = [];
            foreach ($data->landMembers as $value_5) {
                $values[] = $value_5;
            }
            $dataArray['landMembers'] = $values;
        }
        if (array_key_exists('landAreas', get_object_vars($data)) && null !== ($data->landAreas ?? null)) {
            $values_1 = [];
            foreach ($data->landAreas as $value_6) {
                $values_1[] = $value_6;
            }
            $dataArray['landAreas'] = $values_1;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_7 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_7 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_7 = $data->uuid;
            }
            $dataArray['uuid'] = $value_7;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_8;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandJsonld::class => false];
    }
}