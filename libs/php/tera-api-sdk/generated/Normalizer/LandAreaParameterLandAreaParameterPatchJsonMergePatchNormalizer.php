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
class LandAreaParameterLandAreaParameterPatchJsonMergePatchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('aboveGround', $data) && \is_int($data['aboveGround'])) {
            $data['aboveGround'] = (bool) $data['aboveGround'];
        }
        if (\array_key_exists('aboveGround', $data)) {
            $object->aboveGround = $data['aboveGround'];
            unset($data['aboveGround']);
        }
        if (\array_key_exists('width', $data) && $data['width'] !== null) {
            $value = $data['width'];
            if (is_int($data['width'])) {
                $value = $data['width'];
            } elseif (is_null($data['width'])) {
                $value = $data['width'];
            }
            $object->width = $value;
            unset($data['width']);
        }
        elseif (\array_key_exists('width', $data)) {
            $object->width = null;
            unset($data['width']);
        }
        if (\array_key_exists('length', $data) && $data['length'] !== null) {
            $value_1 = $data['length'];
            if (is_int($data['length'])) {
                $value_1 = $data['length'];
            } elseif (is_null($data['length'])) {
                $value_1 = $data['length'];
            }
            $object->length = $value_1;
            unset($data['length']);
        }
        elseif (\array_key_exists('length', $data)) {
            $object->length = null;
            unset($data['length']);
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
        if (array_key_exists('aboveGround', get_object_vars($data)) && null !== ($data->aboveGround ?? null)) {
            $dataArray['aboveGround'] = $data->aboveGround;
        }
        if (array_key_exists('width', get_object_vars($data)) && null !== ($data->width ?? null)) {
            $value = $data->width;
            if (is_int($data->width)) {
                $value = $data->width;
            } elseif (is_null($data->width)) {
                $value = $data->width;
            }
            $dataArray['width'] = $value;
        }
        if (array_key_exists('length', get_object_vars($data)) && null !== ($data->length ?? null)) {
            $value_1 = $data->length;
            if (is_int($data->length)) {
                $value_1 = $data->length;
            } elseif (is_null($data->length)) {
                $value_1 = $data->length;
            }
            $dataArray['length'] = $value_1;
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
        return [\Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch::class => false];
    }
}