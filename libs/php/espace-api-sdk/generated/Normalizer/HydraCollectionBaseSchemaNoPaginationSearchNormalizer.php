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
class HydraCollectionBaseSchemaNoPaginationSearchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('@type', $data)) {
            $object->type = $data['@type'];
            unset($data['@type']);
        }
        if (\array_key_exists('template', $data)) {
            $object->template = $data['template'];
            unset($data['template']);
        }
        if (\array_key_exists('variableRepresentation', $data)) {
            $object->variableRepresentation = $data['variableRepresentation'];
            unset($data['variableRepresentation']);
        }
        if (\array_key_exists('mapping', $data)) {
            $values = [];
            foreach ($data['mapping'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearchMappingItem::class, 'json', $context);
            }
            $object->mapping = $values;
            unset($data['mapping']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $dataArray['@type'] = $data->type;
        }
        if (array_key_exists('template', get_object_vars($data)) && null !== ($data->template ?? null)) {
            $dataArray['template'] = $data->template;
        }
        if (array_key_exists('variableRepresentation', get_object_vars($data)) && null !== ($data->variableRepresentation ?? null)) {
            $dataArray['variableRepresentation'] = $data->variableRepresentation;
        }
        if (array_key_exists('mapping', get_object_vars($data)) && null !== ($data->mapping ?? null)) {
            $values = [];
            foreach ($data->mapping as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Lychen\EspaceApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['mapping'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class => false];
    }
}