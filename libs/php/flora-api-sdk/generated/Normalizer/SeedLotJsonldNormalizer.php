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
class SeedLotJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld();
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
        if (\array_key_exists('variety', $data) && $data['variety'] !== null) {
            $value_1 = $data['variety'];
            if (is_string($data['variety'])) {
                $value_1 = $data['variety'];
            } elseif (is_null($data['variety'])) {
                $value_1 = $data['variety'];
            }
            $object->variety = $value_1;
            unset($data['variety']);
        }
        elseif (\array_key_exists('variety', $data)) {
            $object->variety = null;
            unset($data['variety']);
        }
        if (\array_key_exists('harvestYear', $data) && $data['harvestYear'] !== null) {
            $value_2 = $data['harvestYear'];
            if (is_int($data['harvestYear'])) {
                $value_2 = $data['harvestYear'];
            } elseif (is_null($data['harvestYear'])) {
                $value_2 = $data['harvestYear'];
            }
            $object->harvestYear = $value_2;
            unset($data['harvestYear']);
        }
        elseif (\array_key_exists('harvestYear', $data)) {
            $object->harvestYear = null;
            unset($data['harvestYear']);
        }
        if (\array_key_exists('quantityInGrams', $data) && $data['quantityInGrams'] !== null) {
            $value_3 = $data['quantityInGrams'];
            if (is_int($data['quantityInGrams'])) {
                $value_3 = $data['quantityInGrams'];
            } elseif (is_null($data['quantityInGrams'])) {
                $value_3 = $data['quantityInGrams'];
            }
            $object->quantityInGrams = $value_3;
            unset($data['quantityInGrams']);
        }
        elseif (\array_key_exists('quantityInGrams', $data)) {
            $object->quantityInGrams = null;
            unset($data['quantityInGrams']);
        }
        if (\array_key_exists('seedLibrary', $data) && $data['seedLibrary'] !== null) {
            $value_4 = $data['seedLibrary'];
            if (is_string($data['seedLibrary'])) {
                $value_4 = $data['seedLibrary'];
            } elseif (is_null($data['seedLibrary'])) {
                $value_4 = $data['seedLibrary'];
            }
            $object->seedLibrary = $value_4;
            unset($data['seedLibrary']);
        }
        elseif (\array_key_exists('seedLibrary', $data)) {
            $object->seedLibrary = null;
            unset($data['seedLibrary']);
        }
        if (\array_key_exists('characteristics', $data)) {
            $values = [];
            foreach ($data['characteristics'] as $value_5) {
                $values[] = $value_5;
            }
            $object->characteristics = $values;
            unset($data['characteristics']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_6 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_6 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_6 = $data['uuid'];
            }
            $object->uuid = $value_6;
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
                        throw new \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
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
        if (\array_key_exists('state', $data) && $data['state'] !== null) {
            $value_7 = $data['state'];
            if (is_string($data['state'])) {
                $value_7 = $data['state'];
            } elseif (is_null($data['state'])) {
                $value_7 = $data['state'];
            }
            $object->state = $value_7;
            unset($data['state']);
        }
        elseif (\array_key_exists('state', $data)) {
            $object->state = null;
            unset($data['state']);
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
                $value = \is_iterable($normalized) ? new \Lychen\FloraApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('variety', get_object_vars($data)) && null !== ($data->variety ?? null)) {
            $value_1 = $data->variety;
            if (is_string($data->variety)) {
                $value_1 = $data->variety;
            } elseif (is_null($data->variety)) {
                $value_1 = $data->variety;
            }
            $dataArray['variety'] = $value_1;
        }
        if (array_key_exists('harvestYear', get_object_vars($data)) && null !== ($data->harvestYear ?? null)) {
            $value_2 = $data->harvestYear;
            if (is_int($data->harvestYear)) {
                $value_2 = $data->harvestYear;
            } elseif (is_null($data->harvestYear)) {
                $value_2 = $data->harvestYear;
            }
            $dataArray['harvestYear'] = $value_2;
        }
        if (array_key_exists('quantityInGrams', get_object_vars($data)) && null !== ($data->quantityInGrams ?? null)) {
            $value_3 = $data->quantityInGrams;
            if (is_int($data->quantityInGrams)) {
                $value_3 = $data->quantityInGrams;
            } elseif (is_null($data->quantityInGrams)) {
                $value_3 = $data->quantityInGrams;
            }
            $dataArray['quantityInGrams'] = $value_3;
        }
        if (array_key_exists('seedLibrary', get_object_vars($data)) && null !== ($data->seedLibrary ?? null)) {
            $value_4 = $data->seedLibrary;
            if (is_string($data->seedLibrary)) {
                $value_4 = $data->seedLibrary;
            } elseif (is_null($data->seedLibrary)) {
                $value_4 = $data->seedLibrary;
            }
            $dataArray['seedLibrary'] = $value_4;
        }
        if (array_key_exists('characteristics', get_object_vars($data)) && null !== ($data->characteristics ?? null)) {
            $values = [];
            foreach ($data->characteristics as $value_5) {
                $values[] = $value_5;
            }
            $dataArray['characteristics'] = $values;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_6 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_6 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_6 = $data->uuid;
            }
            $dataArray['uuid'] = $value_6;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $value_7 = $data->state;
            if (is_string($data->state)) {
                $value_7 = $data->state;
            } elseif (is_null($data->state)) {
                $value_7 = $data->state;
            }
            $dataArray['state'] = $value_7;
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
        return [\Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld::class => false];
    }
}