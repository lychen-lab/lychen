<?php

namespace Lychen\FloraApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\FloraApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\FloraApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class CultivationJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\FloraApiSdk\Generated\Model\CultivationJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\FloraApiSdk\Generated\Model\CultivationJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\FloraApiSdk\Generated\Model\CultivationJsonld();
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
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\FloraApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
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
        if (\array_key_exists('sowingMinimalTemperature', $data) && $data['sowingMinimalTemperature'] !== null) {
            $value_1 = $data['sowingMinimalTemperature'];
            if (is_int($data['sowingMinimalTemperature'])) {
                $value_1 = $data['sowingMinimalTemperature'];
            } elseif (is_null($data['sowingMinimalTemperature'])) {
                $value_1 = $data['sowingMinimalTemperature'];
            }
            $object->sowingMinimalTemperature = $value_1;
            unset($data['sowingMinimalTemperature']);
        }
        elseif (\array_key_exists('sowingMinimalTemperature', $data)) {
            $object->sowingMinimalTemperature = null;
            unset($data['sowingMinimalTemperature']);
        }
        if (\array_key_exists('sowingMaximalTemperature', $data) && $data['sowingMaximalTemperature'] !== null) {
            $value_2 = $data['sowingMaximalTemperature'];
            if (is_int($data['sowingMaximalTemperature'])) {
                $value_2 = $data['sowingMaximalTemperature'];
            } elseif (is_null($data['sowingMaximalTemperature'])) {
                $value_2 = $data['sowingMaximalTemperature'];
            }
            $object->sowingMaximalTemperature = $value_2;
            unset($data['sowingMaximalTemperature']);
        }
        elseif (\array_key_exists('sowingMaximalTemperature', $data)) {
            $object->sowingMaximalTemperature = null;
            unset($data['sowingMaximalTemperature']);
        }
        if (\array_key_exists('plantingSpacing', $data) && $data['plantingSpacing'] !== null) {
            $value_3 = $data['plantingSpacing'];
            if (is_int($data['plantingSpacing'])) {
                $value_3 = $data['plantingSpacing'];
            } elseif (is_null($data['plantingSpacing'])) {
                $value_3 = $data['plantingSpacing'];
            }
            $object->plantingSpacing = $value_3;
            unset($data['plantingSpacing']);
        }
        elseif (\array_key_exists('plantingSpacing', $data)) {
            $object->plantingSpacing = null;
            unset($data['plantingSpacing']);
        }
        if (\array_key_exists('minimalDaysToHarvest', $data) && $data['minimalDaysToHarvest'] !== null) {
            $value_4 = $data['minimalDaysToHarvest'];
            if (is_int($data['minimalDaysToHarvest'])) {
                $value_4 = $data['minimalDaysToHarvest'];
            } elseif (is_null($data['minimalDaysToHarvest'])) {
                $value_4 = $data['minimalDaysToHarvest'];
            }
            $object->minimalDaysToHarvest = $value_4;
            unset($data['minimalDaysToHarvest']);
        }
        elseif (\array_key_exists('minimalDaysToHarvest', $data)) {
            $object->minimalDaysToHarvest = null;
            unset($data['minimalDaysToHarvest']);
        }
        if (\array_key_exists('maximalDaysToHarvest', $data) && $data['maximalDaysToHarvest'] !== null) {
            $value_5 = $data['maximalDaysToHarvest'];
            if (is_int($data['maximalDaysToHarvest'])) {
                $value_5 = $data['maximalDaysToHarvest'];
            } elseif (is_null($data['maximalDaysToHarvest'])) {
                $value_5 = $data['maximalDaysToHarvest'];
            }
            $object->maximalDaysToHarvest = $value_5;
            unset($data['maximalDaysToHarvest']);
        }
        elseif (\array_key_exists('maximalDaysToHarvest', $data)) {
            $object->maximalDaysToHarvest = null;
            unset($data['maximalDaysToHarvest']);
        }
        if (\array_key_exists('vegetationTemperatureThreshold', $data) && $data['vegetationTemperatureThreshold'] !== null) {
            $value_6 = $data['vegetationTemperatureThreshold'];
            if (is_int($data['vegetationTemperatureThreshold'])) {
                $value_6 = $data['vegetationTemperatureThreshold'];
            } elseif (is_null($data['vegetationTemperatureThreshold'])) {
                $value_6 = $data['vegetationTemperatureThreshold'];
            }
            $object->vegetationTemperatureThreshold = $value_6;
            unset($data['vegetationTemperatureThreshold']);
        }
        elseif (\array_key_exists('vegetationTemperatureThreshold', $data)) {
            $object->vegetationTemperatureThreshold = null;
            unset($data['vegetationTemperatureThreshold']);
        }
        if (\array_key_exists('sowingMonths', $data)) {
            $object->sowingMonths = $data['sowingMonths'];
            unset($data['sowingMonths']);
        }
        if (\array_key_exists('harvestingMonths', $data)) {
            $object->harvestingMonths = $data['harvestingMonths'];
            unset($data['harvestingMonths']);
        }
        if (\array_key_exists('plant', $data) && $data['plant'] !== null) {
            $value_7 = $data['plant'];
            if (is_string($data['plant'])) {
                $value_7 = $data['plant'];
            } elseif (is_null($data['plant'])) {
                $value_7 = $data['plant'];
            }
            $object->plant = $value_7;
            unset($data['plant']);
        }
        elseif (\array_key_exists('plant', $data)) {
            $object->plant = null;
            unset($data['plant']);
        }
        if (\array_key_exists('maturity', $data)) {
            $object->maturity = $data['maturity'];
            unset($data['maturity']);
        }
        if (\array_key_exists('exposure', $data)) {
            $object->exposure = $data['exposure'];
            unset($data['exposure']);
        }
        if (\array_key_exists('minimalDaysToGermination', $data) && $data['minimalDaysToGermination'] !== null) {
            $value_8 = $data['minimalDaysToGermination'];
            if (is_int($data['minimalDaysToGermination'])) {
                $value_8 = $data['minimalDaysToGermination'];
            } elseif (is_null($data['minimalDaysToGermination'])) {
                $value_8 = $data['minimalDaysToGermination'];
            }
            $object->minimalDaysToGermination = $value_8;
            unset($data['minimalDaysToGermination']);
        }
        elseif (\array_key_exists('minimalDaysToGermination', $data)) {
            $object->minimalDaysToGermination = null;
            unset($data['minimalDaysToGermination']);
        }
        if (\array_key_exists('maximalDaysToGermination', $data) && $data['maximalDaysToGermination'] !== null) {
            $value_9 = $data['maximalDaysToGermination'];
            if (is_int($data['maximalDaysToGermination'])) {
                $value_9 = $data['maximalDaysToGermination'];
            } elseif (is_null($data['maximalDaysToGermination'])) {
                $value_9 = $data['maximalDaysToGermination'];
            }
            $object->maximalDaysToGermination = $value_9;
            unset($data['maximalDaysToGermination']);
        }
        elseif (\array_key_exists('maximalDaysToGermination', $data)) {
            $object->maximalDaysToGermination = null;
            unset($data['maximalDaysToGermination']);
        }
        if (\array_key_exists('createdAt', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_1) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_1;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id2 = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('ulid', $data) && $data['ulid'] !== null) {
            $value_10 = $data['ulid'];
            if (is_string($data['ulid'])) {
                $value_10 = $data['ulid'];
            } elseif (is_null($data['ulid'])) {
                $value_10 = $data['ulid'];
            }
            $object->ulid = $value_10;
            unset($data['ulid']);
        }
        elseif (\array_key_exists('ulid', $data)) {
            $object->ulid = null;
            unset($data['ulid']);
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
        if (array_key_exists('context', get_object_vars($data)) && null !== ($data->context ?? null)) {
            $value = $data->context;
            if (is_string($data->context)) {
                $value = $data->context;
            } elseif (is_object($data->context)) {
                $normalized = $this->normalizer->normalize($data->context, 'json', $context);
                $value = \is_iterable($normalized) ? new \Lychen\FloraApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FloraApiSdk\Generated\Model\CultivationJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FloraApiSdk\Generated\Model\CultivationJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('sowingMinimalTemperature', get_object_vars($data)) && null !== ($data->sowingMinimalTemperature ?? null)) {
            $value_1 = $data->sowingMinimalTemperature;
            if (is_int($data->sowingMinimalTemperature)) {
                $value_1 = $data->sowingMinimalTemperature;
            } elseif (is_null($data->sowingMinimalTemperature)) {
                $value_1 = $data->sowingMinimalTemperature;
            }
            $dataArray['sowingMinimalTemperature'] = $value_1;
        }
        if (array_key_exists('sowingMaximalTemperature', get_object_vars($data)) && null !== ($data->sowingMaximalTemperature ?? null)) {
            $value_2 = $data->sowingMaximalTemperature;
            if (is_int($data->sowingMaximalTemperature)) {
                $value_2 = $data->sowingMaximalTemperature;
            } elseif (is_null($data->sowingMaximalTemperature)) {
                $value_2 = $data->sowingMaximalTemperature;
            }
            $dataArray['sowingMaximalTemperature'] = $value_2;
        }
        if (array_key_exists('plantingSpacing', get_object_vars($data)) && null !== ($data->plantingSpacing ?? null)) {
            $value_3 = $data->plantingSpacing;
            if (is_int($data->plantingSpacing)) {
                $value_3 = $data->plantingSpacing;
            } elseif (is_null($data->plantingSpacing)) {
                $value_3 = $data->plantingSpacing;
            }
            $dataArray['plantingSpacing'] = $value_3;
        }
        if (array_key_exists('minimalDaysToHarvest', get_object_vars($data)) && null !== ($data->minimalDaysToHarvest ?? null)) {
            $value_4 = $data->minimalDaysToHarvest;
            if (is_int($data->minimalDaysToHarvest)) {
                $value_4 = $data->minimalDaysToHarvest;
            } elseif (is_null($data->minimalDaysToHarvest)) {
                $value_4 = $data->minimalDaysToHarvest;
            }
            $dataArray['minimalDaysToHarvest'] = $value_4;
        }
        if (array_key_exists('maximalDaysToHarvest', get_object_vars($data)) && null !== ($data->maximalDaysToHarvest ?? null)) {
            $value_5 = $data->maximalDaysToHarvest;
            if (is_int($data->maximalDaysToHarvest)) {
                $value_5 = $data->maximalDaysToHarvest;
            } elseif (is_null($data->maximalDaysToHarvest)) {
                $value_5 = $data->maximalDaysToHarvest;
            }
            $dataArray['maximalDaysToHarvest'] = $value_5;
        }
        if (array_key_exists('vegetationTemperatureThreshold', get_object_vars($data)) && null !== ($data->vegetationTemperatureThreshold ?? null)) {
            $value_6 = $data->vegetationTemperatureThreshold;
            if (is_int($data->vegetationTemperatureThreshold)) {
                $value_6 = $data->vegetationTemperatureThreshold;
            } elseif (is_null($data->vegetationTemperatureThreshold)) {
                $value_6 = $data->vegetationTemperatureThreshold;
            }
            $dataArray['vegetationTemperatureThreshold'] = $value_6;
        }
        if (array_key_exists('sowingMonths', get_object_vars($data)) && null !== ($data->sowingMonths ?? null)) {
            $dataArray['sowingMonths'] = $data->sowingMonths;
        }
        if (array_key_exists('harvestingMonths', get_object_vars($data)) && null !== ($data->harvestingMonths ?? null)) {
            $dataArray['harvestingMonths'] = $data->harvestingMonths;
        }
        if (array_key_exists('plant', get_object_vars($data)) && null !== ($data->plant ?? null)) {
            $value_7 = $data->plant;
            if (is_string($data->plant)) {
                $value_7 = $data->plant;
            } elseif (is_null($data->plant)) {
                $value_7 = $data->plant;
            }
            $dataArray['plant'] = $value_7;
        }
        if (array_key_exists('maturity', get_object_vars($data)) && null !== ($data->maturity ?? null)) {
            $dataArray['maturity'] = $data->maturity;
        }
        if (array_key_exists('exposure', get_object_vars($data)) && null !== ($data->exposure ?? null)) {
            $dataArray['exposure'] = $data->exposure;
        }
        if (array_key_exists('minimalDaysToGermination', get_object_vars($data)) && null !== ($data->minimalDaysToGermination ?? null)) {
            $value_8 = $data->minimalDaysToGermination;
            if (is_int($data->minimalDaysToGermination)) {
                $value_8 = $data->minimalDaysToGermination;
            } elseif (is_null($data->minimalDaysToGermination)) {
                $value_8 = $data->minimalDaysToGermination;
            }
            $dataArray['minimalDaysToGermination'] = $value_8;
        }
        if (array_key_exists('maximalDaysToGermination', get_object_vars($data)) && null !== ($data->maximalDaysToGermination ?? null)) {
            $value_9 = $data->maximalDaysToGermination;
            if (is_int($data->maximalDaysToGermination)) {
                $value_9 = $data->maximalDaysToGermination;
            } elseif (is_null($data->maximalDaysToGermination)) {
                $value_9 = $data->maximalDaysToGermination;
            }
            $dataArray['maximalDaysToGermination'] = $value_9;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('ulid', get_object_vars($data)) && null !== ($data->ulid ?? null)) {
            $value_10 = $data->ulid;
            if (is_string($data->ulid)) {
                $value_10 = $data->ulid;
            } elseif (is_null($data->ulid)) {
                $value_10 = $data->ulid;
            }
            $dataArray['ulid'] = $value_10;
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
        return [\Lychen\FloraApiSdk\Generated\Model\CultivationJsonld::class => false];
    }
}