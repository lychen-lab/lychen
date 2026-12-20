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
class SeedLotSeedLotPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('variety', $data)) {
            $object->variety = $data['variety'];
            unset($data['variety']);
        }
        if (\array_key_exists('harvestYear', $data) && $data['harvestYear'] !== null) {
            $value = $data['harvestYear'];
            if (is_int($data['harvestYear'])) {
                $value = $data['harvestYear'];
            } elseif (is_null($data['harvestYear'])) {
                $value = $data['harvestYear'];
            }
            $object->harvestYear = $value;
            unset($data['harvestYear']);
        }
        elseif (\array_key_exists('harvestYear', $data)) {
            $object->harvestYear = null;
            unset($data['harvestYear']);
        }
        if (\array_key_exists('quantityInGrams', $data)) {
            $object->quantityInGrams = $data['quantityInGrams'];
            unset($data['quantityInGrams']);
        }
        if (\array_key_exists('seedLibrary', $data)) {
            $object->seedLibrary = $data['seedLibrary'];
            unset($data['seedLibrary']);
        }
        if (\array_key_exists('characteristics', $data)) {
            $values = [];
            foreach ($data['characteristics'] as $value_1) {
                $values[] = $value_1;
            }
            $object->characteristics = $values;
            unset($data['characteristics']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('variety', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost::class, 'variety');
        }
        $dataArray['variety'] = $data->variety;
        if (array_key_exists('harvestYear', get_object_vars($data)) && null !== ($data->harvestYear ?? null)) {
            $value = $data->harvestYear;
            if (is_int($data->harvestYear)) {
                $value = $data->harvestYear;
            } elseif (is_null($data->harvestYear)) {
                $value = $data->harvestYear;
            }
            $dataArray['harvestYear'] = $value;
        }
        if (array_key_exists('quantityInGrams', get_object_vars($data)) && null !== ($data->quantityInGrams ?? null) && $data->quantityInGrams !== 0) {
            $dataArray['quantityInGrams'] = $data->quantityInGrams;
        }
        if (!array_key_exists('seedLibrary', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost::class, 'seedLibrary');
        }
        $dataArray['seedLibrary'] = $data->seedLibrary;
        if (array_key_exists('characteristics', get_object_vars($data)) && null !== ($data->characteristics ?? null)) {
            $values = [];
            foreach ($data->characteristics as $value_1) {
                $values[] = $value_1;
            }
            $dataArray['characteristics'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost::class => false];
    }
}