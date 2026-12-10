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
class LandSettingJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandSettingJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandSettingJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandSettingJsonld();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value = $data['land'];
            if (is_string($data['land'])) {
                $value = $data['land'];
            } elseif (is_null($data['land'])) {
                $value = $data['land'];
            }
            $object->land = $value;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('lookingForMember', $data) && $data['lookingForMember'] !== null) {
            $value_1 = $data['lookingForMember'];
            if (is_bool($data['lookingForMember'])) {
                $value_1 = $data['lookingForMember'];
            } elseif (is_null($data['lookingForMember'])) {
                $value_1 = $data['lookingForMember'];
            }
            $object->lookingForMember = $value_1;
            unset($data['lookingForMember']);
        }
        elseif (\array_key_exists('lookingForMember', $data)) {
            $object->lookingForMember = null;
            unset($data['lookingForMember']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_2 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_2 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_2 = $data['uuid'];
            }
            $object->uuid = $value_2;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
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
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value = $data->land;
            if (is_string($data->land)) {
                $value = $data->land;
            } elseif (is_null($data->land)) {
                $value = $data->land;
            }
            $dataArray['land'] = $value;
        }
        if (array_key_exists('lookingForMember', get_object_vars($data)) && null !== ($data->lookingForMember ?? null)) {
            $value_1 = $data->lookingForMember;
            if (is_bool($data->lookingForMember)) {
                $value_1 = $data->lookingForMember;
            } elseif (is_null($data->lookingForMember)) {
                $value_1 = $data->lookingForMember;
            }
            $dataArray['lookingForMember'] = $value_1;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_2 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_2 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_2 = $data->uuid;
            }
            $dataArray['uuid'] = $value_2;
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
        return [\Lychen\TeraApiSdk\Generated\Model\LandSettingJsonld::class => false];
    }
}