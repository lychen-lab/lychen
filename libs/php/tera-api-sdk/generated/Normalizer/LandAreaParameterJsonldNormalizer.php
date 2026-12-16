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
class LandAreaParameterJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld();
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
        if (\array_key_exists('aboveGround', $data) && $data['aboveGround'] !== null) {
            $value_2 = $data['aboveGround'];
            if (is_bool($data['aboveGround'])) {
                $value_2 = $data['aboveGround'];
            } elseif (is_null($data['aboveGround'])) {
                $value_2 = $data['aboveGround'];
            }
            $object->aboveGround = $value_2;
            unset($data['aboveGround']);
        }
        elseif (\array_key_exists('aboveGround', $data)) {
            $object->aboveGround = null;
            unset($data['aboveGround']);
        }
        if (\array_key_exists('width', $data) && $data['width'] !== null) {
            $value_3 = $data['width'];
            if (is_int($data['width'])) {
                $value_3 = $data['width'];
            } elseif (is_null($data['width'])) {
                $value_3 = $data['width'];
            }
            $object->width = $value_3;
            unset($data['width']);
        }
        elseif (\array_key_exists('width', $data)) {
            $object->width = null;
            unset($data['width']);
        }
        if (\array_key_exists('length', $data) && $data['length'] !== null) {
            $value_4 = $data['length'];
            if (is_int($data['length'])) {
                $value_4 = $data['length'];
            } elseif (is_null($data['length'])) {
                $value_4 = $data['length'];
            }
            $object->length = $value_4;
            unset($data['length']);
        }
        elseif (\array_key_exists('length', $data)) {
            $object->length = null;
            unset($data['length']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_5 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_5 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_5 = $data['uuid'];
            }
            $object->uuid = $value_5;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld::class, 'type');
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
        if (array_key_exists('aboveGround', get_object_vars($data)) && null !== ($data->aboveGround ?? null)) {
            $value_2 = $data->aboveGround;
            if (is_bool($data->aboveGround)) {
                $value_2 = $data->aboveGround;
            } elseif (is_null($data->aboveGround)) {
                $value_2 = $data->aboveGround;
            }
            $dataArray['aboveGround'] = $value_2;
        }
        if (array_key_exists('width', get_object_vars($data)) && null !== ($data->width ?? null)) {
            $value_3 = $data->width;
            if (is_int($data->width)) {
                $value_3 = $data->width;
            } elseif (is_null($data->width)) {
                $value_3 = $data->width;
            }
            $dataArray['width'] = $value_3;
        }
        if (array_key_exists('length', get_object_vars($data)) && null !== ($data->length ?? null)) {
            $value_4 = $data->length;
            if (is_int($data->length)) {
                $value_4 = $data->length;
            } elseif (is_null($data->length)) {
                $value_4 = $data->length;
            }
            $dataArray['length'] = $value_4;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_5 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_5 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_5 = $data->uuid;
            }
            $dataArray['uuid'] = $value_5;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld::class => false];
    }
}