<?php

namespace Lychen\FungaApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\FungaApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\FungaApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class FungusSpeciesJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld();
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
        if (\array_key_exists('scientificName', $data) && $data['scientificName'] !== null) {
            $value = $data['scientificName'];
            if (is_string($data['scientificName'])) {
                $value = $data['scientificName'];
            } elseif (is_null($data['scientificName'])) {
                $value = $data['scientificName'];
            }
            $object->scientificName = $value;
            unset($data['scientificName']);
        }
        elseif (\array_key_exists('scientificName', $data)) {
            $object->scientificName = null;
            unset($data['scientificName']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_1 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_1 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_1 = $data['uuid'];
            }
            $object->uuid = $value_1;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $value_2 = $data['code'];
            if (is_string($data['code'])) {
                $value_2 = $data['code'];
            } elseif (is_null($data['code'])) {
                $value_2 = $data['code'];
            }
            $object->code = $value_2;
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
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
        if (array_key_exists('scientificName', get_object_vars($data)) && null !== ($data->scientificName ?? null)) {
            $value = $data->scientificName;
            if (is_string($data->scientificName)) {
                $value = $data->scientificName;
            } elseif (is_null($data->scientificName)) {
                $value = $data->scientificName;
            }
            $dataArray['scientificName'] = $value;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_1 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_1 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_1 = $data->uuid;
            }
            $dataArray['uuid'] = $value_1;
        }
        if (array_key_exists('code', get_object_vars($data)) && null !== ($data->code ?? null)) {
            $value_2 = $data->code;
            if (is_string($data->code)) {
                $value_2 = $data->code;
            } elseif (is_null($data->code)) {
                $value_2 = $data->code;
            }
            $dataArray['code'] = $value_2;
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
        return [\Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class => false];
    }
}