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
class MushroomLogMushroomLogPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('zone', $data)) {
            $object->zone = $data['zone'];
            unset($data['zone']);
        }
        if (\array_key_exists('label', $data)) {
            $object->label = $data['label'];
            unset($data['label']);
        }
        if (\array_key_exists('woodSpecies', $data) && $data['woodSpecies'] !== null) {
            $value = $data['woodSpecies'];
            if (is_string($data['woodSpecies'])) {
                $value = $data['woodSpecies'];
            } elseif (is_null($data['woodSpecies'])) {
                $value = $data['woodSpecies'];
            }
            $object->woodSpecies = $value;
            unset($data['woodSpecies']);
        }
        elseif (\array_key_exists('woodSpecies', $data)) {
            $object->woodSpecies = null;
            unset($data['woodSpecies']);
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
            $value_1 = $data['diameterCm'];
            if (is_int($data['diameterCm'])) {
                $value_1 = $data['diameterCm'];
            } elseif (is_null($data['diameterCm'])) {
                $value_1 = $data['diameterCm'];
            }
            $object->diameterCm = $value_1;
            unset($data['diameterCm']);
        }
        elseif (\array_key_exists('diameterCm', $data)) {
            $object->diameterCm = null;
            unset($data['diameterCm']);
        }
        if (\array_key_exists('lengthCm', $data) && $data['lengthCm'] !== null) {
            $value_2 = $data['lengthCm'];
            if (is_int($data['lengthCm'])) {
                $value_2 = $data['lengthCm'];
            } elseif (is_null($data['lengthCm'])) {
                $value_2 = $data['lengthCm'];
            }
            $object->lengthCm = $value_2;
            unset($data['lengthCm']);
        }
        elseif (\array_key_exists('lengthCm', $data)) {
            $object->lengthCm = null;
            unset($data['lengthCm']);
        }
        if (\array_key_exists('notes', $data) && $data['notes'] !== null) {
            $value_3 = $data['notes'];
            if (is_string($data['notes'])) {
                $value_3 = $data['notes'];
            } elseif (is_null($data['notes'])) {
                $value_3 = $data['notes'];
            }
            $object->notes = $value_3;
            unset($data['notes']);
        }
        elseif (\array_key_exists('notes', $data)) {
            $object->notes = null;
            unset($data['notes']);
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
        if (!array_key_exists('zone', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost::class, 'zone');
        }
        $dataArray['zone'] = $data->zone;
        if (!array_key_exists('label', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost::class, 'label');
        }
        $dataArray['label'] = $data->label;
        if (array_key_exists('woodSpecies', get_object_vars($data)) && null !== ($data->woodSpecies ?? null)) {
            $value = $data->woodSpecies;
            if (is_string($data->woodSpecies)) {
                $value = $data->woodSpecies;
            } elseif (is_null($data->woodSpecies)) {
                $value = $data->woodSpecies;
            }
            $dataArray['woodSpecies'] = $value;
        }
        if (array_key_exists('cutAt', get_object_vars($data)) && null !== ($data->cutAt ?? null)) {
            $dataArray['cutAt'] = $data->cutAt?->format('000000' === $data->cutAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('diameterCm', get_object_vars($data)) && null !== ($data->diameterCm ?? null)) {
            $value_1 = $data->diameterCm;
            if (is_int($data->diameterCm)) {
                $value_1 = $data->diameterCm;
            } elseif (is_null($data->diameterCm)) {
                $value_1 = $data->diameterCm;
            }
            $dataArray['diameterCm'] = $value_1;
        }
        if (array_key_exists('lengthCm', get_object_vars($data)) && null !== ($data->lengthCm ?? null)) {
            $value_2 = $data->lengthCm;
            if (is_int($data->lengthCm)) {
                $value_2 = $data->lengthCm;
            } elseif (is_null($data->lengthCm)) {
                $value_2 = $data->lengthCm;
            }
            $dataArray['lengthCm'] = $value_2;
        }
        if (array_key_exists('notes', get_object_vars($data)) && null !== ($data->notes ?? null)) {
            $value_3 = $data->notes;
            if (is_string($data->notes)) {
                $value_3 = $data->notes;
            } elseif (is_null($data->notes)) {
                $value_3 = $data->notes;
            }
            $dataArray['notes'] = $value_3;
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
        return [\Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost::class => false];
    }
}