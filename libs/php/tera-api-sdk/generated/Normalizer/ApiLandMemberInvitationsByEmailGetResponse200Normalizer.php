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
class ApiLandMemberInvitationsByEmailGetResponse200Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
            $object->search = $this->denormalizer->denormalize($data['search'], \Lychen\TeraApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class, 'json', $context);
            unset($data['search']);
        }
        if (\array_key_exists('view', $data)) {
            $object->view = $this->denormalizer->denormalize($data['view'], \Lychen\TeraApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class, 'json', $context);
            unset($data['view']);
        }
        if (\array_key_exists('member', $data)) {
            $values = [];
            foreach ($data['member'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld::class, 'json', $context);
            }
            $object->member = $values;
            unset($data['member']);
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
        if (array_key_exists('totalItems', get_object_vars($data)) && null !== ($data->totalItems ?? null)) {
            $dataArray['totalItems'] = $data->totalItems;
        }
        if (array_key_exists('search', get_object_vars($data)) && null !== ($data->search ?? null)) {
            $normalized = $this->normalizer->normalize($data->search, 'json', $context);
            $dataArray['search'] = \is_iterable($normalized) ? new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('view', get_object_vars($data)) && null !== ($data->view ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->view, 'json', $context);
            $dataArray['view'] = \is_iterable($normalized_1) ? new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (!array_key_exists('member', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200::class, 'member');
        }
        $values = null;
        if (null !== $data->member) {
            $values = [];
            foreach ($data->member as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
        }
        $dataArray['member'] = $values;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200::class => false];
    }
}