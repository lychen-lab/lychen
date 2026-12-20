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
class LandHarvestEntryLandHarvestEntryPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('land', $data)) {
            $object->land = $data['land'];
            unset($data['land']);
        }
        if (\array_key_exists('weight', $data)) {
            $object->weight = $data['weight'];
            unset($data['weight']);
        }
        if (\array_key_exists('notes', $data)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data['notes'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->notes = $values;
            unset($data['notes']);
        }
        if (\array_key_exists('harvestedAt', $data)) {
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
        if (\array_key_exists('quality', $data)) {
            $object->quality = $data['quality'];
            unset($data['quality']);
        }
        if (\array_key_exists('plantId', $data)) {
            $object->plantId = $data['plantId'];
            unset($data['plantId']);
        }
        foreach ($data as $key_1 => $value_1) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('land', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class, 'land');
        }
        $dataArray['land'] = $data->land;
        if (!array_key_exists('weight', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class, 'weight');
        }
        $dataArray['weight'] = $data->weight;
        if (array_key_exists('notes', get_object_vars($data)) && null !== ($data->notes ?? null)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data->notes as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['notes'] = $values;
        }
        if (array_key_exists('harvestedAt', get_object_vars($data)) && null !== ($data->harvestedAt ?? null)) {
            $dataArray['harvestedAt'] = $data->harvestedAt->format('000000' === $data->harvestedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('quality', get_object_vars($data)) && null !== ($data->quality ?? null)) {
            $dataArray['quality'] = $data->quality;
        }
        if (!array_key_exists('plantId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class, 'plantId');
        }
        $dataArray['plantId'] = $data->plantId;
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_1) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class => false];
    }
}