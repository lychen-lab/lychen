<?php

namespace Lychen\EspaceApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class AreaActivityAreaActivityPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $value = $data['code'];
            if (is_string($data['code'])) {
                $value = $data['code'];
            } elseif (is_null($data['code'])) {
                $value = $data['code'];
            }
            $object->code = $value;
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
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
        if (!array_key_exists('code', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost::class, 'code');
        }
        $value = $data->code;
        if (is_string($data->code)) {
            $value = $data->code;
        } elseif (is_null($data->code)) {
            $value = $data->code;
        }
        $dataArray['code'] = $value;
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_1 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_1 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_1 = $data->uuid;
            }
            $dataArray['uuid'] = $value_1;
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
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost::class => false];
    }
}