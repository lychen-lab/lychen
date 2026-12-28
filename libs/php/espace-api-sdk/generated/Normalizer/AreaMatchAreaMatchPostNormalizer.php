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
class AreaMatchAreaMatchPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('proposal', $data) && $data['proposal'] !== null) {
            $value = $data['proposal'];
            if (is_string($data['proposal'])) {
                $value = $data['proposal'];
            } elseif (is_null($data['proposal'])) {
                $value = $data['proposal'];
            }
            $object->proposal = $value;
            unset($data['proposal']);
        }
        elseif (\array_key_exists('proposal', $data)) {
            $object->proposal = null;
            unset($data['proposal']);
        }
        if (\array_key_exists('request', $data) && $data['request'] !== null) {
            $value_1 = $data['request'];
            if (is_string($data['request'])) {
                $value_1 = $data['request'];
            } elseif (is_null($data['request'])) {
                $value_1 = $data['request'];
            }
            $object->request = $value_1;
            unset($data['request']);
        }
        elseif (\array_key_exists('request', $data)) {
            $object->request = null;
            unset($data['request']);
        }
        if (\array_key_exists('introduction', $data)) {
            $object->introduction = $data['introduction'];
            unset($data['introduction']);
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
        if (!array_key_exists('proposal', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost::class, 'proposal');
        }
        $value = $data->proposal;
        if (is_string($data->proposal)) {
            $value = $data->proposal;
        } elseif (is_null($data->proposal)) {
            $value = $data->proposal;
        }
        $dataArray['proposal'] = $value;
        if (array_key_exists('request', get_object_vars($data)) && null !== ($data->request ?? null)) {
            $value_1 = $data->request;
            if (is_string($data->request)) {
                $value_1 = $data->request;
            } elseif (is_null($data->request)) {
                $value_1 = $data->request;
            }
            $dataArray['request'] = $value_1;
        }
        if (!array_key_exists('introduction', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost::class, 'introduction');
        }
        $dataArray['introduction'] = $data->introduction;
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost::class => false];
    }
}