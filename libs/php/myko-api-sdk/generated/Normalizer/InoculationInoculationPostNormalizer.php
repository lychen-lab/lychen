<?php

namespace Lychen\MykoApiSdk\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class InoculationInoculationPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('mushroomLog', $data)) {
            $object->mushroomLog = $data['mushroomLog'];
            unset($data['mushroomLog']);
        }
        if (\array_key_exists('strain', $data)) {
            $object->strain = $data['strain'];
            unset($data['strain']);
        }
        if (\array_key_exists('inoculatedAt', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['inoculatedAt']);
            if (false === $date) {
                if (is_string($data['inoculatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['inoculatedAt'])) {
                    try {
                        $date = new \DateTime($data['inoculatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['inoculatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['inoculatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->inoculatedAt = $date;
            unset($data['inoculatedAt']);
        }
        if (\array_key_exists('method', $data)) {
            $object->method = $data['method'];
            unset($data['method']);
        }
        if (\array_key_exists('quantity', $data) && $data['quantity'] !== null) {
            $value = $data['quantity'];
            if (is_int($data['quantity'])) {
                $value = $data['quantity'];
            } elseif (is_null($data['quantity'])) {
                $value = $data['quantity'];
            }
            $object->quantity = $value;
            unset($data['quantity']);
        }
        elseif (\array_key_exists('quantity', $data)) {
            $object->quantity = null;
            unset($data['quantity']);
        }
        if (\array_key_exists('notes', $data) && $data['notes'] !== null) {
            $value_1 = $data['notes'];
            if (is_string($data['notes'])) {
                $value_1 = $data['notes'];
            } elseif (is_null($data['notes'])) {
                $value_1 = $data['notes'];
            }
            $object->notes = $value_1;
            unset($data['notes']);
        }
        elseif (\array_key_exists('notes', $data)) {
            $object->notes = null;
            unset($data['notes']);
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
        if (!array_key_exists('mushroomLog', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class, 'mushroomLog');
        }
        $dataArray['mushroomLog'] = $data->mushroomLog;
        if (!array_key_exists('strain', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class, 'strain');
        }
        $dataArray['strain'] = $data->strain;
        if (!array_key_exists('inoculatedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class, 'inoculatedAt');
        }
        $dataArray['inoculatedAt'] = $data->inoculatedAt->format('000000' === $data->inoculatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (!array_key_exists('method', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class, 'method');
        }
        $dataArray['method'] = $data->method;
        if (array_key_exists('quantity', get_object_vars($data)) && null !== ($data->quantity ?? null)) {
            $value = $data->quantity;
            if (is_int($data->quantity)) {
                $value = $data->quantity;
            } elseif (is_null($data->quantity)) {
                $value = $data->quantity;
            }
            $dataArray['quantity'] = $value;
        }
        if (array_key_exists('notes', get_object_vars($data)) && null !== ($data->notes ?? null)) {
            $value_1 = $data->notes;
            if (is_string($data->notes)) {
                $value_1 = $data->notes;
            } elseif (is_null($data->notes)) {
                $value_1 = $data->notes;
            }
            $dataArray['notes'] = $value_1;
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
        return [\Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class => false];
    }
}