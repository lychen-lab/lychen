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
class LandProposalLandProposalPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hasParking', $data) && \is_int($data['hasParking'])) {
            $data['hasParking'] = (bool) $data['hasParking'];
        }
        if (\array_key_exists('hasTools', $data) && \is_int($data['hasTools'])) {
            $data['hasTools'] = (bool) $data['hasTools'];
        }
        if (\array_key_exists('hasShed', $data) && \is_int($data['hasShed'])) {
            $data['hasShed'] = (bool) $data['hasShed'];
        }
        if (\array_key_exists('hasWaterPoint', $data) && \is_int($data['hasWaterPoint'])) {
            $data['hasWaterPoint'] = (bool) $data['hasWaterPoint'];
        }
        if (\array_key_exists('hasIndependentAccess', $data) && \is_int($data['hasIndependentAccess'])) {
            $data['hasIndependentAccess'] = (bool) $data['hasIndependentAccess'];
        }
        if (\array_key_exists('foodSecurityParticipation', $data) && \is_int($data['foodSecurityParticipation'])) {
            $data['foodSecurityParticipation'] = (bool) $data['foodSecurityParticipation'];
        }
        if (\array_key_exists('land', $data)) {
            $object->land = $data['land'];
            unset($data['land']);
        }
        if (\array_key_exists('title', $data)) {
            $object->title = $data['title'];
            unset($data['title']);
        }
        if (\array_key_exists('description', $data)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data['description'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->description = $values;
            unset($data['description']);
        }
        if (\array_key_exists('soilType', $data)) {
            $object->soilType = $data['soilType'];
            unset($data['soilType']);
        }
        if (\array_key_exists('orientation', $data)) {
            $object->orientation = $data['orientation'];
            unset($data['orientation']);
        }
        if (\array_key_exists('hasParking', $data)) {
            $object->hasParking = $data['hasParking'];
            unset($data['hasParking']);
        }
        if (\array_key_exists('hasTools', $data)) {
            $object->hasTools = $data['hasTools'];
            unset($data['hasTools']);
        }
        if (\array_key_exists('hasShed', $data)) {
            $object->hasShed = $data['hasShed'];
            unset($data['hasShed']);
        }
        if (\array_key_exists('hasWaterPoint', $data)) {
            $object->hasWaterPoint = $data['hasWaterPoint'];
            unset($data['hasWaterPoint']);
        }
        if (\array_key_exists('hasIndependentAccess', $data)) {
            $object->hasIndependentAccess = $data['hasIndependentAccess'];
            unset($data['hasIndependentAccess']);
        }
        if (\array_key_exists('gardenState', $data)) {
            $object->gardenState = $data['gardenState'];
            unset($data['gardenState']);
        }
        if (\array_key_exists('preferredInteractionMode', $data)) {
            $object->preferredInteractionMode = $data['preferredInteractionMode'];
            unset($data['preferredInteractionMode']);
        }
        if (\array_key_exists('gardeningLevel', $data)) {
            $object->gardeningLevel = $data['gardeningLevel'];
            unset($data['gardeningLevel']);
        }
        if (\array_key_exists('lookingForGardenerLevel', $data)) {
            $object->lookingForGardenerLevel = $data['lookingForGardenerLevel'];
            unset($data['lookingForGardenerLevel']);
        }
        if (\array_key_exists('gardenTotalSurface', $data)) {
            $object->gardenTotalSurface = $data['gardenTotalSurface'];
            unset($data['gardenTotalSurface']);
        }
        if (\array_key_exists('foodSecurityParticipation', $data)) {
            $object->foodSecurityParticipation = $data['foodSecurityParticipation'];
            unset($data['foodSecurityParticipation']);
        }
        if (\array_key_exists('sharingConditions', $data)) {
            $values_1 = [];
            foreach ($data['sharingConditions'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->sharingConditions = $values_1;
            unset($data['sharingConditions']);
        }
        foreach ($data as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('land', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class, 'land');
        }
        $dataArray['land'] = $data->land;
        if (!array_key_exists('title', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class, 'title');
        }
        $dataArray['title'] = $data->title;
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data->description as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['description'] = $values;
        }
        if (array_key_exists('soilType', get_object_vars($data)) && null !== ($data->soilType ?? null)) {
            $dataArray['soilType'] = $data->soilType;
        }
        if (array_key_exists('orientation', get_object_vars($data)) && null !== ($data->orientation ?? null)) {
            $dataArray['orientation'] = $data->orientation;
        }
        if (array_key_exists('hasParking', get_object_vars($data)) && null !== ($data->hasParking ?? null) && $data->hasParking !== false) {
            $dataArray['hasParking'] = $data->hasParking;
        }
        if (array_key_exists('hasTools', get_object_vars($data)) && null !== ($data->hasTools ?? null) && $data->hasTools !== false) {
            $dataArray['hasTools'] = $data->hasTools;
        }
        if (array_key_exists('hasShed', get_object_vars($data)) && null !== ($data->hasShed ?? null) && $data->hasShed !== false) {
            $dataArray['hasShed'] = $data->hasShed;
        }
        if (array_key_exists('hasWaterPoint', get_object_vars($data)) && null !== ($data->hasWaterPoint ?? null) && $data->hasWaterPoint !== false) {
            $dataArray['hasWaterPoint'] = $data->hasWaterPoint;
        }
        if (array_key_exists('hasIndependentAccess', get_object_vars($data)) && null !== ($data->hasIndependentAccess ?? null) && $data->hasIndependentAccess !== false) {
            $dataArray['hasIndependentAccess'] = $data->hasIndependentAccess;
        }
        if (!array_key_exists('gardenState', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class, 'gardenState');
        }
        $dataArray['gardenState'] = $data->gardenState;
        if (array_key_exists('preferredInteractionMode', get_object_vars($data)) && null !== ($data->preferredInteractionMode ?? null)) {
            $dataArray['preferredInteractionMode'] = $data->preferredInteractionMode;
        }
        if (array_key_exists('gardeningLevel', get_object_vars($data)) && null !== ($data->gardeningLevel ?? null)) {
            $dataArray['gardeningLevel'] = $data->gardeningLevel;
        }
        if (array_key_exists('lookingForGardenerLevel', get_object_vars($data)) && null !== ($data->lookingForGardenerLevel ?? null)) {
            $dataArray['lookingForGardenerLevel'] = $data->lookingForGardenerLevel;
        }
        if (!array_key_exists('gardenTotalSurface', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class, 'gardenTotalSurface');
        }
        $dataArray['gardenTotalSurface'] = $data->gardenTotalSurface;
        if (array_key_exists('foodSecurityParticipation', get_object_vars($data)) && null !== ($data->foodSecurityParticipation ?? null) && $data->foodSecurityParticipation !== false) {
            $dataArray['foodSecurityParticipation'] = $data->foodSecurityParticipation;
        }
        if (array_key_exists('sharingConditions', get_object_vars($data)) && null !== ($data->sharingConditions ?? null)) {
            $values_1 = [];
            foreach ($data->sharingConditions as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['sharingConditions'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class => false];
    }
}