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
class SeedLibrarySeedLibraryPatchJsonMergePatchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('city', $data) && $data['city'] !== null) {
            $value = $data['city'];
            if (is_string($data['city'])) {
                $value = $data['city'];
            } elseif (is_null($data['city'])) {
                $value = $data['city'];
            }
            $object->city = $value;
            unset($data['city']);
        }
        elseif (\array_key_exists('city', $data)) {
            $object->city = null;
            unset($data['city']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $value = $data->city;
            if (is_string($data->city)) {
                $value = $data->city;
            } elseif (is_null($data->city)) {
                $value = $data->city;
            }
            $dataArray['city'] = $value;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch::class => false];
    }
}