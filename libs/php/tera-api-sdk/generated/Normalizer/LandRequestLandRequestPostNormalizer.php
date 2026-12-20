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
class LandRequestLandRequestPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hasTools', $data) && \is_int($data['hasTools'])) {
            $data['hasTools'] = (bool) $data['hasTools'];
        }
        if (\array_key_exists('supportsLocalFoodSecurity', $data) && \is_int($data['supportsLocalFoodSecurity'])) {
            $data['supportsLocalFoodSecurity'] = (bool) $data['supportsLocalFoodSecurity'];
        }
        if (\array_key_exists('title', $data)) {
            $object->title = $data['title'];
            unset($data['title']);
        }
        if (\array_key_exists('message', $data)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data['message'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->message = $values;
            unset($data['message']);
        }
        if (\array_key_exists('minimumSurfaceWanted', $data) && $data['minimumSurfaceWanted'] !== null) {
            $value_1 = $data['minimumSurfaceWanted'];
            if (is_int($data['minimumSurfaceWanted'])) {
                $value_1 = $data['minimumSurfaceWanted'];
            } elseif (is_null($data['minimumSurfaceWanted'])) {
                $value_1 = $data['minimumSurfaceWanted'];
            }
            $object->minimumSurfaceWanted = $value_1;
            unset($data['minimumSurfaceWanted']);
        }
        elseif (\array_key_exists('minimumSurfaceWanted', $data)) {
            $object->minimumSurfaceWanted = null;
            unset($data['minimumSurfaceWanted']);
        }
        if (\array_key_exists('gardeningLevel', $data)) {
            $object->gardeningLevel = $data['gardeningLevel'];
            unset($data['gardeningLevel']);
        }
        if (\array_key_exists('hasTools', $data)) {
            $object->hasTools = $data['hasTools'];
            unset($data['hasTools']);
        }
        if (\array_key_exists('preferredInteractionMode', $data)) {
            $object->preferredInteractionMode = $data['preferredInteractionMode'];
            unset($data['preferredInteractionMode']);
        }
        if (\array_key_exists('supportsLocalFoodSecurity', $data)) {
            $object->supportsLocalFoodSecurity = $data['supportsLocalFoodSecurity'];
            unset($data['supportsLocalFoodSecurity']);
        }
        if (\array_key_exists('sharingConditions', $data)) {
            $values_1 = [];
            foreach ($data['sharingConditions'] as $value_2) {
                $values_1[] = $value_2;
            }
            $object->sharingConditions = $values_1;
            unset($data['sharingConditions']);
        }
        foreach ($data as $key_1 => $value_3) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('title', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost::class, 'title');
        }
        $dataArray['title'] = $data->title;
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data->message as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['message'] = $values;
        }
        if (array_key_exists('minimumSurfaceWanted', get_object_vars($data)) && null !== ($data->minimumSurfaceWanted ?? null)) {
            $value_1 = $data->minimumSurfaceWanted;
            if (is_int($data->minimumSurfaceWanted)) {
                $value_1 = $data->minimumSurfaceWanted;
            } elseif (is_null($data->minimumSurfaceWanted)) {
                $value_1 = $data->minimumSurfaceWanted;
            }
            $dataArray['minimumSurfaceWanted'] = $value_1;
        }
        if (array_key_exists('gardeningLevel', get_object_vars($data)) && null !== ($data->gardeningLevel ?? null)) {
            $dataArray['gardeningLevel'] = $data->gardeningLevel;
        }
        if (array_key_exists('hasTools', get_object_vars($data)) && null !== ($data->hasTools ?? null) && $data->hasTools !== false) {
            $dataArray['hasTools'] = $data->hasTools;
        }
        if (array_key_exists('preferredInteractionMode', get_object_vars($data)) && null !== ($data->preferredInteractionMode ?? null)) {
            $dataArray['preferredInteractionMode'] = $data->preferredInteractionMode;
        }
        if (array_key_exists('supportsLocalFoodSecurity', get_object_vars($data)) && null !== ($data->supportsLocalFoodSecurity ?? null) && $data->supportsLocalFoodSecurity !== false) {
            $dataArray['supportsLocalFoodSecurity'] = $data->supportsLocalFoodSecurity;
        }
        if (array_key_exists('sharingConditions', get_object_vars($data)) && null !== ($data->sharingConditions ?? null)) {
            $values_1 = [];
            foreach ($data->sharingConditions as $value_2) {
                $values_1[] = $value_2;
            }
            $dataArray['sharingConditions'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_3) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost::class => false];
    }
}