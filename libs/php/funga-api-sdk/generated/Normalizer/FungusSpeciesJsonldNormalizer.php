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
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('@context', $data)) {
            $value = $data['@context'];
            if (is_string($data['@context'])) {
                $value = $data['@context'];
            } elseif (is_array($data['@context']) and \array_key_exists('@vocab', $data['@context']) and (\array_key_exists('hydra', $data['@context']) and $data['@context']['hydra'] == 'http://www.w3.org/ns/hydra/core#')) {
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\FungaApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
            }
            $object->context = $value;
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
            $value_1 = $data['scientificName'];
            if (is_string($data['scientificName'])) {
                $value_1 = $data['scientificName'];
            } elseif (is_null($data['scientificName'])) {
                $value_1 = $data['scientificName'];
            }
            $object->scientificName = $value_1;
            unset($data['scientificName']);
        }
        elseif (\array_key_exists('scientificName', $data)) {
            $object->scientificName = null;
            unset($data['scientificName']);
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
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $value_3 = $data['code'];
            if (is_string($data['code'])) {
                $value_3 = $data['code'];
            } elseif (is_null($data['code'])) {
                $value_3 = $data['code'];
            }
            $object->code = $value_3;
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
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
        if (array_key_exists('context', get_object_vars($data)) && null !== ($data->context ?? null)) {
            $value = $data->context;
            if (is_string($data->context)) {
                $value = $data->context;
            } elseif (is_object($data->context)) {
                $normalized = $this->normalizer->normalize($data->context, 'json', $context);
                $value = \is_iterable($normalized) ? new \Lychen\FungaApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('scientificName', get_object_vars($data)) && null !== ($data->scientificName ?? null)) {
            $value_1 = $data->scientificName;
            if (is_string($data->scientificName)) {
                $value_1 = $data->scientificName;
            } elseif (is_null($data->scientificName)) {
                $value_1 = $data->scientificName;
            }
            $dataArray['scientificName'] = $value_1;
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
        if (array_key_exists('code', get_object_vars($data)) && null !== ($data->code ?? null)) {
            $value_3 = $data->code;
            if (is_string($data->code)) {
                $value_3 = $data->code;
            } elseif (is_null($data->code)) {
                $value_3 = $data->code;
            }
            $dataArray['code'] = $value_3;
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
        return [\Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class => false];
    }
}