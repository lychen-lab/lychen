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
class PlantJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\FloraApiSdk\Generated\Model\PlantJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\FloraApiSdk\Generated\Model\PlantJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\FloraApiSdk\Generated\Model\PlantJsonld();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('perennial', $data) && \is_int($data['perennial'])) {
            $data['perennial'] = (bool) $data['perennial'];
        }
        if (\array_key_exists('melliferous', $data) && \is_int($data['melliferous'])) {
            $data['melliferous'] = (bool) $data['melliferous'];
        }
        if (\array_key_exists('medicinal', $data) && \is_int($data['medicinal'])) {
            $data['medicinal'] = (bool) $data['medicinal'];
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
        if (\array_key_exists('perennial', $data)) {
            $object->perennial = $data['perennial'];
            unset($data['perennial']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('lunarType', $data) && $data['lunarType'] !== null) {
            $value = $data['lunarType'];
            if (is_string($data['lunarType'])) {
                $value = $data['lunarType'];
            } elseif (is_null($data['lunarType'])) {
                $value = $data['lunarType'];
            }
            $object->lunarType = $value;
            unset($data['lunarType']);
        }
        elseif (\array_key_exists('lunarType', $data)) {
            $object->lunarType = null;
            unset($data['lunarType']);
        }
        if (\array_key_exists('species', $data)) {
            $object->species = $data['species'];
            unset($data['species']);
        }
        if (\array_key_exists('cultivation', $data)) {
            $object->cultivation = $data['cultivation'];
            unset($data['cultivation']);
        }
        if (\array_key_exists('melliferous', $data)) {
            $object->melliferous = $data['melliferous'];
            unset($data['melliferous']);
        }
        if (\array_key_exists('medicinal', $data)) {
            $object->medicinal = $data['medicinal'];
            unset($data['medicinal']);
        }
        if (\array_key_exists('plantParts', $data)) {
            $values = [];
            foreach ($data['plantParts'] as $value_1) {
                $values[] = $value_1;
            }
            $object->plantParts = $values;
            unset($data['plantParts']);
        }
        if (\array_key_exists('soilTypes', $data)) {
            $values_1 = [];
            foreach ($data['soilTypes'] as $value_2) {
                $values_1[] = $value_2;
            }
            $object->soilTypes = $values_1;
            unset($data['soilTypes']);
        }
        if (\array_key_exists('createdAt', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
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
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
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
        if (\array_key_exists('ulid', $data)) {
            $object->ulid = $data['ulid'];
            unset($data['ulid']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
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
        if (array_key_exists('perennial', get_object_vars($data)) && null !== ($data->perennial ?? null)) {
            $dataArray['perennial'] = $data->perennial;
        }
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('lunarType', get_object_vars($data)) && null !== ($data->lunarType ?? null)) {
            $value = $data->lunarType;
            if (is_string($data->lunarType)) {
                $value = $data->lunarType;
            } elseif (is_null($data->lunarType)) {
                $value = $data->lunarType;
            }
            $dataArray['lunarType'] = $value;
        }
        if (array_key_exists('species', get_object_vars($data)) && null !== ($data->species ?? null)) {
            $dataArray['species'] = $data->species;
        }
        if (array_key_exists('cultivation', get_object_vars($data)) && null !== ($data->cultivation ?? null)) {
            $dataArray['cultivation'] = $data->cultivation;
        }
        if (array_key_exists('melliferous', get_object_vars($data)) && null !== ($data->melliferous ?? null)) {
            $dataArray['melliferous'] = $data->melliferous;
        }
        if (array_key_exists('medicinal', get_object_vars($data)) && null !== ($data->medicinal ?? null)) {
            $dataArray['medicinal'] = $data->medicinal;
        }
        if (array_key_exists('plantParts', get_object_vars($data)) && null !== ($data->plantParts ?? null)) {
            $values = [];
            foreach ($data->plantParts as $value_1) {
                $values[] = $value_1;
            }
            $dataArray['plantParts'] = $values;
        }
        if (array_key_exists('soilTypes', get_object_vars($data)) && null !== ($data->soilTypes ?? null)) {
            $values_1 = [];
            foreach ($data->soilTypes as $value_2) {
                $values_1[] = $value_2;
            }
            $dataArray['soilTypes'] = $values_1;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('ulid', get_object_vars($data)) && null !== ($data->ulid ?? null)) {
            $dataArray['ulid'] = $data->ulid;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\FloraApiSdk\Generated\Model\PlantJsonld::class => false];
    }
}