<?php

namespace Lychen\MykoApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class MushroomLogJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld();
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
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\MykoApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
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
        if (\array_key_exists('label', $data) && $data['label'] !== null) {
            $value_1 = $data['label'];
            if (is_string($data['label'])) {
                $value_1 = $data['label'];
            } elseif (is_null($data['label'])) {
                $value_1 = $data['label'];
            }
            $object->label = $value_1;
            unset($data['label']);
        }
        elseif (\array_key_exists('label', $data)) {
            $object->label = null;
            unset($data['label']);
        }
        if (\array_key_exists('cutAt', $data) && $data['cutAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['cutAt']);
            if (false === $date) {
                if (is_string($data['cutAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['cutAt'])) {
                    try {
                        $date = new \DateTime($data['cutAt']);
                    } catch (\Exception) {
                        throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['cutAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['cutAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->cutAt = $date;
            unset($data['cutAt']);
        }
        elseif (\array_key_exists('cutAt', $data)) {
            $object->cutAt = null;
            unset($data['cutAt']);
        }
        if (\array_key_exists('diameterCm', $data) && $data['diameterCm'] !== null) {
            $value_2 = $data['diameterCm'];
            if (is_int($data['diameterCm'])) {
                $value_2 = $data['diameterCm'];
            } elseif (is_null($data['diameterCm'])) {
                $value_2 = $data['diameterCm'];
            }
            $object->diameterCm = $value_2;
            unset($data['diameterCm']);
        }
        elseif (\array_key_exists('diameterCm', $data)) {
            $object->diameterCm = null;
            unset($data['diameterCm']);
        }
        if (\array_key_exists('lengthCm', $data) && $data['lengthCm'] !== null) {
            $value_3 = $data['lengthCm'];
            if (is_int($data['lengthCm'])) {
                $value_3 = $data['lengthCm'];
            } elseif (is_null($data['lengthCm'])) {
                $value_3 = $data['lengthCm'];
            }
            $object->lengthCm = $value_3;
            unset($data['lengthCm']);
        }
        elseif (\array_key_exists('lengthCm', $data)) {
            $object->lengthCm = null;
            unset($data['lengthCm']);
        }
        if (\array_key_exists('notes', $data) && $data['notes'] !== null) {
            $value_4 = $data['notes'];
            if (is_string($data['notes'])) {
                $value_4 = $data['notes'];
            } elseif (is_null($data['notes'])) {
                $value_4 = $data['notes'];
            }
            $object->notes = $value_4;
            unset($data['notes']);
        }
        elseif (\array_key_exists('notes', $data)) {
            $object->notes = null;
            unset($data['notes']);
        }
        if (\array_key_exists('state', $data) && $data['state'] !== null) {
            $value_5 = $data['state'];
            if (is_string($data['state'])) {
                $value_5 = $data['state'];
            } elseif (is_null($data['state'])) {
                $value_5 = $data['state'];
            }
            $object->state = $value_5;
            unset($data['state']);
        }
        elseif (\array_key_exists('state', $data)) {
            $object->state = null;
            unset($data['state']);
        }
        if (\array_key_exists('zone', $data) && $data['zone'] !== null) {
            $value_6 = $data['zone'];
            if (is_string($data['zone'])) {
                $value_6 = $data['zone'];
            } elseif (is_null($data['zone'])) {
                $value_6 = $data['zone'];
            }
            $object->zone = $value_6;
            unset($data['zone']);
        }
        elseif (\array_key_exists('zone', $data)) {
            $object->zone = null;
            unset($data['zone']);
        }
        if (\array_key_exists('woodSpecies', $data) && $data['woodSpecies'] !== null) {
            $value_7 = $data['woodSpecies'];
            if (is_string($data['woodSpecies'])) {
                $value_7 = $data['woodSpecies'];
            } elseif (is_null($data['woodSpecies'])) {
                $value_7 = $data['woodSpecies'];
            }
            $object->woodSpecies = $value_7;
            unset($data['woodSpecies']);
        }
        elseif (\array_key_exists('woodSpecies', $data)) {
            $object->woodSpecies = null;
            unset($data['woodSpecies']);
        }
        if (\array_key_exists('inoculation', $data) && $data['inoculation'] !== null) {
            $value_8 = $data['inoculation'];
            if (is_string($data['inoculation'])) {
                $value_8 = $data['inoculation'];
            } elseif (is_null($data['inoculation'])) {
                $value_8 = $data['inoculation'];
            }
            $object->inoculation = $value_8;
            unset($data['inoculation']);
        }
        elseif (\array_key_exists('inoculation', $data)) {
            $object->inoculation = null;
            unset($data['inoculation']);
        }
        if (\array_key_exists('strain', $data) && $data['strain'] !== null) {
            $value_9 = $data['strain'];
            if (is_string($data['strain'])) {
                $value_9 = $data['strain'];
            } elseif (is_null($data['strain'])) {
                $value_9 = $data['strain'];
            }
            $object->strain = $value_9;
            unset($data['strain']);
        }
        elseif (\array_key_exists('strain', $data)) {
            $object->strain = null;
            unset($data['strain']);
        }
        if (\array_key_exists('totalHarvestedGrams', $data)) {
            $object->totalHarvestedGrams = $data['totalHarvestedGrams'];
            unset($data['totalHarvestedGrams']);
        }
        if (\array_key_exists('harvestCount', $data)) {
            $object->harvestCount = $data['harvestCount'];
            unset($data['harvestCount']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_10 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_10 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_10 = $data['uuid'];
            }
            $object->uuid = $value_10;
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
                        throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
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
                        throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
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
                $value = \is_iterable($normalized) ? new \Lychen\MykoApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('label', get_object_vars($data)) && null !== ($data->label ?? null)) {
            $value_1 = $data->label;
            if (is_string($data->label)) {
                $value_1 = $data->label;
            } elseif (is_null($data->label)) {
                $value_1 = $data->label;
            }
            $dataArray['label'] = $value_1;
        }
        if (array_key_exists('cutAt', get_object_vars($data)) && null !== ($data->cutAt ?? null)) {
            $dataArray['cutAt'] = $data->cutAt?->format('000000' === $data->cutAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('diameterCm', get_object_vars($data)) && null !== ($data->diameterCm ?? null)) {
            $value_2 = $data->diameterCm;
            if (is_int($data->diameterCm)) {
                $value_2 = $data->diameterCm;
            } elseif (is_null($data->diameterCm)) {
                $value_2 = $data->diameterCm;
            }
            $dataArray['diameterCm'] = $value_2;
        }
        if (array_key_exists('lengthCm', get_object_vars($data)) && null !== ($data->lengthCm ?? null)) {
            $value_3 = $data->lengthCm;
            if (is_int($data->lengthCm)) {
                $value_3 = $data->lengthCm;
            } elseif (is_null($data->lengthCm)) {
                $value_3 = $data->lengthCm;
            }
            $dataArray['lengthCm'] = $value_3;
        }
        if (array_key_exists('notes', get_object_vars($data)) && null !== ($data->notes ?? null)) {
            $value_4 = $data->notes;
            if (is_string($data->notes)) {
                $value_4 = $data->notes;
            } elseif (is_null($data->notes)) {
                $value_4 = $data->notes;
            }
            $dataArray['notes'] = $value_4;
        }
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $value_5 = $data->state;
            if (is_string($data->state)) {
                $value_5 = $data->state;
            } elseif (is_null($data->state)) {
                $value_5 = $data->state;
            }
            $dataArray['state'] = $value_5;
        }
        if (array_key_exists('zone', get_object_vars($data)) && null !== ($data->zone ?? null)) {
            $value_6 = $data->zone;
            if (is_string($data->zone)) {
                $value_6 = $data->zone;
            } elseif (is_null($data->zone)) {
                $value_6 = $data->zone;
            }
            $dataArray['zone'] = $value_6;
        }
        if (array_key_exists('woodSpecies', get_object_vars($data)) && null !== ($data->woodSpecies ?? null)) {
            $value_7 = $data->woodSpecies;
            if (is_string($data->woodSpecies)) {
                $value_7 = $data->woodSpecies;
            } elseif (is_null($data->woodSpecies)) {
                $value_7 = $data->woodSpecies;
            }
            $dataArray['woodSpecies'] = $value_7;
        }
        if (array_key_exists('inoculation', get_object_vars($data)) && null !== ($data->inoculation ?? null)) {
            $value_8 = $data->inoculation;
            if (is_string($data->inoculation)) {
                $value_8 = $data->inoculation;
            } elseif (is_null($data->inoculation)) {
                $value_8 = $data->inoculation;
            }
            $dataArray['inoculation'] = $value_8;
        }
        if (array_key_exists('strain', get_object_vars($data)) && null !== ($data->strain ?? null)) {
            $value_9 = $data->strain;
            if (is_string($data->strain)) {
                $value_9 = $data->strain;
            } elseif (is_null($data->strain)) {
                $value_9 = $data->strain;
            }
            $dataArray['strain'] = $value_9;
        }
        if (array_key_exists('totalHarvestedGrams', get_object_vars($data)) && null !== ($data->totalHarvestedGrams ?? null) && $data->totalHarvestedGrams !== 0) {
            $dataArray['totalHarvestedGrams'] = $data->totalHarvestedGrams;
        }
        if (array_key_exists('harvestCount', get_object_vars($data)) && null !== ($data->harvestCount ?? null) && $data->harvestCount !== 0) {
            $dataArray['harvestCount'] = $data->harvestCount;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_10 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_10 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_10 = $data->uuid;
            }
            $dataArray['uuid'] = $value_10;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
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
        return [\Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld::class => false];
    }
}