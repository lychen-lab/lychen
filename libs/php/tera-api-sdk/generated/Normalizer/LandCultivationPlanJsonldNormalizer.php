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
class LandCultivationPlanJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld();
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
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
            unset($data['state']);
        }
        if (\array_key_exists('startDate', $data) && $data['startDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['startDate']);
            if (false === $date) {
                if (is_string($data['startDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['startDate'])) {
                    try {
                        $date = new \DateTime($data['startDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->startDate = $date;
            unset($data['startDate']);
        }
        elseif (\array_key_exists('startDate', $data)) {
            $object->startDate = null;
            unset($data['startDate']);
        }
        if (\array_key_exists('endDate', $data) && $data['endDate'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['endDate']);
            if (false === $date_1) {
                if (is_string($data['endDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['endDate'])) {
                    try {
                        $date_1 = new \DateTime($data['endDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['endDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['endDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->endDate = $date_1;
            unset($data['endDate']);
        }
        elseif (\array_key_exists('endDate', $data)) {
            $object->endDate = null;
            unset($data['endDate']);
        }
        if (\array_key_exists('expectedSowingDate', $data) && $data['expectedSowingDate'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['expectedSowingDate']);
            if (false === $date_2) {
                if (is_string($data['expectedSowingDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['expectedSowingDate'])) {
                    try {
                        $date_2 = new \DateTime($data['expectedSowingDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expectedSowingDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expectedSowingDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->expectedSowingDate = $date_2;
            unset($data['expectedSowingDate']);
        }
        elseif (\array_key_exists('expectedSowingDate', $data)) {
            $object->expectedSowingDate = null;
            unset($data['expectedSowingDate']);
        }
        if (\array_key_exists('sowingDate', $data) && $data['sowingDate'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['sowingDate']);
            if (false === $date_3) {
                if (is_string($data['sowingDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['sowingDate'])) {
                    try {
                        $date_3 = new \DateTime($data['sowingDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['sowingDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['sowingDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->sowingDate = $date_3;
            unset($data['sowingDate']);
        }
        elseif (\array_key_exists('sowingDate', $data)) {
            $object->sowingDate = null;
            unset($data['sowingDate']);
        }
        if (\array_key_exists('expectedPlantingDate', $data) && $data['expectedPlantingDate'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['expectedPlantingDate']);
            if (false === $date_4) {
                if (is_string($data['expectedPlantingDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['expectedPlantingDate'])) {
                    try {
                        $date_4 = new \DateTime($data['expectedPlantingDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expectedPlantingDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expectedPlantingDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->expectedPlantingDate = $date_4;
            unset($data['expectedPlantingDate']);
        }
        elseif (\array_key_exists('expectedPlantingDate', $data)) {
            $object->expectedPlantingDate = null;
            unset($data['expectedPlantingDate']);
        }
        if (\array_key_exists('plantingDate', $data) && $data['plantingDate'] !== null) {
            $date_5 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['plantingDate']);
            if (false === $date_5) {
                if (is_string($data['plantingDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['plantingDate'])) {
                    try {
                        $date_5 = new \DateTime($data['plantingDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['plantingDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['plantingDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->plantingDate = $date_5;
            unset($data['plantingDate']);
        }
        elseif (\array_key_exists('plantingDate', $data)) {
            $object->plantingDate = null;
            unset($data['plantingDate']);
        }
        if (\array_key_exists('expectedHarvestingDate', $data) && $data['expectedHarvestingDate'] !== null) {
            $date_6 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['expectedHarvestingDate']);
            if (false === $date_6) {
                if (is_string($data['expectedHarvestingDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['expectedHarvestingDate'])) {
                    try {
                        $date_6 = new \DateTime($data['expectedHarvestingDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expectedHarvestingDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expectedHarvestingDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->expectedHarvestingDate = $date_6;
            unset($data['expectedHarvestingDate']);
        }
        elseif (\array_key_exists('expectedHarvestingDate', $data)) {
            $object->expectedHarvestingDate = null;
            unset($data['expectedHarvestingDate']);
        }
        if (\array_key_exists('harvestingDate', $data) && $data['harvestingDate'] !== null) {
            $date_7 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['harvestingDate']);
            if (false === $date_7) {
                if (is_string($data['harvestingDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['harvestingDate'])) {
                    try {
                        $date_7 = new \DateTime($data['harvestingDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['harvestingDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['harvestingDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->harvestingDate = $date_7;
            unset($data['harvestingDate']);
        }
        elseif (\array_key_exists('harvestingDate', $data)) {
            $object->harvestingDate = null;
            unset($data['harvestingDate']);
        }
        if (\array_key_exists('forecastedEndDate', $data) && $data['forecastedEndDate'] !== null) {
            $date_8 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['forecastedEndDate']);
            if (false === $date_8) {
                if (is_string($data['forecastedEndDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['forecastedEndDate'])) {
                    try {
                        $date_8 = new \DateTime($data['forecastedEndDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['forecastedEndDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['forecastedEndDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->forecastedEndDate = $date_8;
            unset($data['forecastedEndDate']);
        }
        elseif (\array_key_exists('forecastedEndDate', $data)) {
            $object->forecastedEndDate = null;
            unset($data['forecastedEndDate']);
        }
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value_1 = $data['land'];
            if (is_string($data['land'])) {
                $value_1 = $data['land'];
            } elseif (is_null($data['land'])) {
                $value_1 = $data['land'];
            }
            $object->land = $value_1;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('landArea', $data) && $data['landArea'] !== null) {
            $value_2 = $data['landArea'];
            if (is_string($data['landArea'])) {
                $value_2 = $data['landArea'];
            } elseif (is_null($data['landArea'])) {
                $value_2 = $data['landArea'];
            }
            $object->landArea = $value_2;
            unset($data['landArea']);
        }
        elseif (\array_key_exists('landArea', $data)) {
            $object->landArea = null;
            unset($data['landArea']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_3 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_3 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_3 = $data['uuid'];
            }
            $object->uuid = $value_3;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_9 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_9) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_9 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_9;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_10 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_10) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_10 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_10;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $dataArray['state'] = $data->state;
        }
        if (array_key_exists('startDate', get_object_vars($data)) && null !== ($data->startDate ?? null)) {
            $dataArray['startDate'] = $data->startDate?->format('000000' === $data->startDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('endDate', get_object_vars($data)) && null !== ($data->endDate ?? null)) {
            $dataArray['endDate'] = $data->endDate?->format('000000' === $data->endDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('expectedSowingDate', get_object_vars($data)) && null !== ($data->expectedSowingDate ?? null)) {
            $dataArray['expectedSowingDate'] = $data->expectedSowingDate?->format('000000' === $data->expectedSowingDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('sowingDate', get_object_vars($data)) && null !== ($data->sowingDate ?? null)) {
            $dataArray['sowingDate'] = $data->sowingDate?->format('000000' === $data->sowingDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('expectedPlantingDate', get_object_vars($data)) && null !== ($data->expectedPlantingDate ?? null)) {
            $dataArray['expectedPlantingDate'] = $data->expectedPlantingDate?->format('000000' === $data->expectedPlantingDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('plantingDate', get_object_vars($data)) && null !== ($data->plantingDate ?? null)) {
            $dataArray['plantingDate'] = $data->plantingDate?->format('000000' === $data->plantingDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('expectedHarvestingDate', get_object_vars($data)) && null !== ($data->expectedHarvestingDate ?? null)) {
            $dataArray['expectedHarvestingDate'] = $data->expectedHarvestingDate?->format('000000' === $data->expectedHarvestingDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('harvestingDate', get_object_vars($data)) && null !== ($data->harvestingDate ?? null)) {
            $dataArray['harvestingDate'] = $data->harvestingDate?->format('000000' === $data->harvestingDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('forecastedEndDate', get_object_vars($data)) && null !== ($data->forecastedEndDate ?? null)) {
            $dataArray['forecastedEndDate'] = $data->forecastedEndDate?->format('000000' === $data->forecastedEndDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value_1 = $data->land;
            if (is_string($data->land)) {
                $value_1 = $data->land;
            } elseif (is_null($data->land)) {
                $value_1 = $data->land;
            }
            $dataArray['land'] = $value_1;
        }
        if (array_key_exists('landArea', get_object_vars($data)) && null !== ($data->landArea ?? null)) {
            $value_2 = $data->landArea;
            if (is_string($data->landArea)) {
                $value_2 = $data->landArea;
            } elseif (is_null($data->landArea)) {
                $value_2 = $data->landArea;
            }
            $dataArray['landArea'] = $value_2;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_3 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_3 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_3 = $data->uuid;
            }
            $dataArray['uuid'] = $value_3;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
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
        return [\Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld::class => false];
    }
}