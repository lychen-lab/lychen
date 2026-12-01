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
class LandAreaJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld();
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
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
            unset($data['state']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value = $data['name'];
            if (is_string($data['name'])) {
                $value = $data['name'];
            } elseif (is_null($data['name'])) {
                $value = $data['name'];
            }
            $object->name = $value;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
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
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $value_2 = $data['kind'];
            if (is_string($data['kind'])) {
                $value_2 = $data['kind'];
            } elseif (is_null($data['kind'])) {
                $value_2 = $data['kind'];
            }
            $object->kind = $value_2;
            unset($data['kind']);
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
            unset($data['kind']);
        }
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value_3 = $data['land'];
            if (is_string($data['land'])) {
                $value_3 = $data['land'];
            } elseif (is_null($data['land'])) {
                $value_3 = $data['land'];
            }
            $object->land = $value_3;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('landAreaSetting', $data) && $data['landAreaSetting'] !== null) {
            $value_4 = $data['landAreaSetting'];
            if (is_string($data['landAreaSetting'])) {
                $value_4 = $data['landAreaSetting'];
            } elseif (is_null($data['landAreaSetting'])) {
                $value_4 = $data['landAreaSetting'];
            }
            $object->landAreaSetting = $value_4;
            unset($data['landAreaSetting']);
        }
        elseif (\array_key_exists('landAreaSetting', $data)) {
            $object->landAreaSetting = null;
            unset($data['landAreaSetting']);
        }
        if (\array_key_exists('landAreaParameter', $data) && $data['landAreaParameter'] !== null) {
            $value_5 = $data['landAreaParameter'];
            if (is_string($data['landAreaParameter'])) {
                $value_5 = $data['landAreaParameter'];
            } elseif (is_null($data['landAreaParameter'])) {
                $value_5 = $data['landAreaParameter'];
            }
            $object->landAreaParameter = $value_5;
            unset($data['landAreaParameter']);
        }
        elseif (\array_key_exists('landAreaParameter', $data)) {
            $object->landAreaParameter = null;
            unset($data['landAreaParameter']);
        }
        if (\array_key_exists('landGreenhouse', $data) && $data['landGreenhouse'] !== null) {
            $value_6 = $data['landGreenhouse'];
            if (is_string($data['landGreenhouse'])) {
                $value_6 = $data['landGreenhouse'];
            } elseif (is_null($data['landGreenhouse'])) {
                $value_6 = $data['landGreenhouse'];
            }
            $object->landGreenhouse = $value_6;
            unset($data['landGreenhouse']);
        }
        elseif (\array_key_exists('landGreenhouse', $data)) {
            $object->landGreenhouse = null;
            unset($data['landGreenhouse']);
        }
        if (\array_key_exists('landTasks', $data)) {
            $values = [];
            foreach ($data['landTasks'] as $value_7) {
                $values[] = $value_7;
            }
            $object->landTasks = $values;
            unset($data['landTasks']);
        }
        if (\array_key_exists('landCultivationPlans', $data)) {
            $values_1 = [];
            foreach ($data['landCultivationPlans'] as $value_8) {
                $values_1[] = $value_8;
            }
            $object->landCultivationPlans = $values_1;
            unset($data['landCultivationPlans']);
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
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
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
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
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
        foreach ($data as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_10;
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
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $dataArray['state'] = $data->state;
        }
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $value = $data->name;
            if (is_string($data->name)) {
                $value = $data->name;
            } elseif (is_null($data->name)) {
                $value = $data->name;
            }
            $dataArray['name'] = $value;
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
        if (array_key_exists('kind', get_object_vars($data)) && null !== ($data->kind ?? null)) {
            $value_2 = $data->kind;
            if (is_string($data->kind)) {
                $value_2 = $data->kind;
            } elseif (is_null($data->kind)) {
                $value_2 = $data->kind;
            }
            $dataArray['kind'] = $value_2;
        }
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value_3 = $data->land;
            if (is_string($data->land)) {
                $value_3 = $data->land;
            } elseif (is_null($data->land)) {
                $value_3 = $data->land;
            }
            $dataArray['land'] = $value_3;
        }
        if (array_key_exists('landAreaSetting', get_object_vars($data)) && null !== ($data->landAreaSetting ?? null)) {
            $value_4 = $data->landAreaSetting;
            if (is_string($data->landAreaSetting)) {
                $value_4 = $data->landAreaSetting;
            } elseif (is_null($data->landAreaSetting)) {
                $value_4 = $data->landAreaSetting;
            }
            $dataArray['landAreaSetting'] = $value_4;
        }
        if (array_key_exists('landAreaParameter', get_object_vars($data)) && null !== ($data->landAreaParameter ?? null)) {
            $value_5 = $data->landAreaParameter;
            if (is_string($data->landAreaParameter)) {
                $value_5 = $data->landAreaParameter;
            } elseif (is_null($data->landAreaParameter)) {
                $value_5 = $data->landAreaParameter;
            }
            $dataArray['landAreaParameter'] = $value_5;
        }
        if (array_key_exists('landGreenhouse', get_object_vars($data)) && null !== ($data->landGreenhouse ?? null)) {
            $value_6 = $data->landGreenhouse;
            if (is_string($data->landGreenhouse)) {
                $value_6 = $data->landGreenhouse;
            } elseif (is_null($data->landGreenhouse)) {
                $value_6 = $data->landGreenhouse;
            }
            $dataArray['landGreenhouse'] = $value_6;
        }
        if (array_key_exists('landTasks', get_object_vars($data)) && null !== ($data->landTasks ?? null)) {
            $values = [];
            foreach ($data->landTasks as $value_7) {
                $values[] = $value_7;
            }
            $dataArray['landTasks'] = $values;
        }
        if (array_key_exists('landCultivationPlans', get_object_vars($data)) && null !== ($data->landCultivationPlans ?? null)) {
            $values_1 = [];
            foreach ($data->landCultivationPlans as $value_8) {
                $values_1[] = $value_8;
            }
            $dataArray['landCultivationPlans'] = $values_1;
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
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('Y-m-d\TH:i:sP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_10;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld::class => false];
    }
}