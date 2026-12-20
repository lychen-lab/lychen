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
class LandAreaSettingJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld();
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
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\TeraApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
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
        if (\array_key_exists('landArea', $data) && $data['landArea'] !== null) {
            $value_1 = $data['landArea'];
            if (is_string($data['landArea'])) {
                $value_1 = $data['landArea'];
            } elseif (is_null($data['landArea'])) {
                $value_1 = $data['landArea'];
            }
            $object->landArea = $value_1;
            unset($data['landArea']);
        }
        elseif (\array_key_exists('landArea', $data)) {
            $object->landArea = null;
            unset($data['landArea']);
        }
        if (\array_key_exists('rotationActivated', $data) && $data['rotationActivated'] !== null) {
            $value_2 = $data['rotationActivated'];
            if (is_bool($data['rotationActivated'])) {
                $value_2 = $data['rotationActivated'];
            } elseif (is_null($data['rotationActivated'])) {
                $value_2 = $data['rotationActivated'];
            }
            $object->rotationActivated = $value_2;
            unset($data['rotationActivated']);
        }
        elseif (\array_key_exists('rotationActivated', $data)) {
            $object->rotationActivated = null;
            unset($data['rotationActivated']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_3 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_3 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_3 = $data['uuid'];
            }
            $object->uuid = $value_3;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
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
                $value = \is_iterable($normalized) ? new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('landArea', get_object_vars($data)) && null !== ($data->landArea ?? null)) {
            $value_1 = $data->landArea;
            if (is_string($data->landArea)) {
                $value_1 = $data->landArea;
            } elseif (is_null($data->landArea)) {
                $value_1 = $data->landArea;
            }
            $dataArray['landArea'] = $value_1;
        }
        if (array_key_exists('rotationActivated', get_object_vars($data)) && null !== ($data->rotationActivated ?? null)) {
            $value_2 = $data->rotationActivated;
            if (is_bool($data->rotationActivated)) {
                $value_2 = $data->rotationActivated;
            } elseif (is_null($data->rotationActivated)) {
                $value_2 = $data->rotationActivated;
            }
            $dataArray['rotationActivated'] = $value_2;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_3 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_3 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_3 = $data->uuid;
            }
            $dataArray['uuid'] = $value_3;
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
        return [\Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld::class => false];
    }
}