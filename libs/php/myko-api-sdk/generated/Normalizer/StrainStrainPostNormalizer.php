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
class StrainStrainPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\MykoApiSdk\Generated\Model\StrainStrainPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('fungusSpecies', $data)) {
            $object->fungusSpecies = $data['fungusSpecies'];
            unset($data['fungusSpecies']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('supplier', $data) && $data['supplier'] !== null) {
            $value = $data['supplier'];
            if (is_string($data['supplier'])) {
                $value = $data['supplier'];
            } elseif (is_null($data['supplier'])) {
                $value = $data['supplier'];
            }
            $object->supplier = $value;
            unset($data['supplier']);
        }
        elseif (\array_key_exists('supplier', $data)) {
            $object->supplier = null;
            unset($data['supplier']);
        }
        if (\array_key_exists('notes', $data) && $data['notes'] !== null) {
            $value_1 = $data['notes'];
            if (is_string($data['notes'])) {
                $value_1 = $data['notes'];
            } elseif (is_null($data['notes'])) {
                $value_1 = $data['notes'];
            }
            $object->notes = $value_1;
            unset($data['notes']);
        }
        elseif (\array_key_exists('notes', $data)) {
            $object->notes = null;
            unset($data['notes']);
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
        if (!array_key_exists('fungusSpecies', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class, 'fungusSpecies');
        }
        $dataArray['fungusSpecies'] = $data->fungusSpecies;
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (array_key_exists('supplier', get_object_vars($data)) && null !== ($data->supplier ?? null)) {
            $value = $data->supplier;
            if (is_string($data->supplier)) {
                $value = $data->supplier;
            } elseif (is_null($data->supplier)) {
                $value = $data->supplier;
            }
            $dataArray['supplier'] = $value;
        }
        if (array_key_exists('notes', get_object_vars($data)) && null !== ($data->notes ?? null)) {
            $value_1 = $data->notes;
            if (is_string($data->notes)) {
                $value_1 = $data->notes;
            } elseif (is_null($data->notes)) {
                $value_1 = $data->notes;
            }
            $dataArray['notes'] = $value_1;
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
        return [\Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class => false];
    }
}