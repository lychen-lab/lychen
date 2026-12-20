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
class HydraCollectionBaseSchemaNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchema::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchema::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchema();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('totalItems', $data)) {
            $object->totalItems = $data['totalItems'];
            unset($data['totalItems']);
        }
        if (\array_key_exists('search', $data)) {
            $object->search = $this->denormalizer->denormalize($data['search'], \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class, 'json', $context);
            unset($data['search']);
        }
        if (\array_key_exists('view', $data)) {
            $object->view = $this->denormalizer->denormalize($data['view'], \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class, 'json', $context);
            unset($data['view']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('totalItems', get_object_vars($data)) && null !== ($data->totalItems ?? null)) {
            $dataArray['totalItems'] = $data->totalItems;
        }
        if (array_key_exists('search', get_object_vars($data)) && null !== ($data->search ?? null)) {
            $normalized = $this->normalizer->normalize($data->search, 'json', $context);
            $dataArray['search'] = \is_iterable($normalized) ? new \Lychen\EspaceApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('view', get_object_vars($data)) && null !== ($data->view ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->view, 'json', $context);
            $dataArray['view'] = \is_iterable($normalized_1) ? new \Lychen\EspaceApiSdk\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchema::class => false];
    }
}