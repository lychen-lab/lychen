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
class HydraCollectionBaseSchemaViewNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaView();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('@id', $data)) {
            $object->id = $data['@id'];
            unset($data['@id']);
        }
        if (\array_key_exists('@type', $data)) {
            $object->type = $data['@type'];
            unset($data['@type']);
        }
        if (\array_key_exists('first', $data) && $data['first'] !== null) {
            $value = $data['first'];
            if (is_string($data['first'])) {
                $value = $data['first'];
            } elseif (is_null($data['first'])) {
                $value = $data['first'];
            }
            $object->first = $value;
            unset($data['first']);
        }
        elseif (\array_key_exists('first', $data)) {
            $object->first = null;
            unset($data['first']);
        }
        if (\array_key_exists('last', $data) && $data['last'] !== null) {
            $value_1 = $data['last'];
            if (is_string($data['last'])) {
                $value_1 = $data['last'];
            } elseif (is_null($data['last'])) {
                $value_1 = $data['last'];
            }
            $object->last = $value_1;
            unset($data['last']);
        }
        elseif (\array_key_exists('last', $data)) {
            $object->last = null;
            unset($data['last']);
        }
        if (\array_key_exists('previous', $data) && $data['previous'] !== null) {
            $value_2 = $data['previous'];
            if (is_string($data['previous'])) {
                $value_2 = $data['previous'];
            } elseif (is_null($data['previous'])) {
                $value_2 = $data['previous'];
            }
            $object->previous = $value_2;
            unset($data['previous']);
        }
        elseif (\array_key_exists('previous', $data)) {
            $object->previous = null;
            unset($data['previous']);
        }
        if (\array_key_exists('next', $data) && $data['next'] !== null) {
            $value_3 = $data['next'];
            if (is_string($data['next'])) {
                $value_3 = $data['next'];
            } elseif (is_null($data['next'])) {
                $value_3 = $data['next'];
            }
            $object->next = $value_3;
            unset($data['next']);
        }
        elseif (\array_key_exists('next', $data)) {
            $object->next = null;
            unset($data['next']);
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
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['@id'] = $data->id;
        }
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $dataArray['@type'] = $data->type;
        }
        if (array_key_exists('first', get_object_vars($data)) && null !== ($data->first ?? null)) {
            $value = $data->first;
            if (is_string($data->first)) {
                $value = $data->first;
            } elseif (is_null($data->first)) {
                $value = $data->first;
            }
            $dataArray['first'] = $value;
        }
        if (array_key_exists('last', get_object_vars($data)) && null !== ($data->last ?? null)) {
            $value_1 = $data->last;
            if (is_string($data->last)) {
                $value_1 = $data->last;
            } elseif (is_null($data->last)) {
                $value_1 = $data->last;
            }
            $dataArray['last'] = $value_1;
        }
        if (array_key_exists('previous', get_object_vars($data)) && null !== ($data->previous ?? null)) {
            $value_2 = $data->previous;
            if (is_string($data->previous)) {
                $value_2 = $data->previous;
            } elseif (is_null($data->previous)) {
                $value_2 = $data->previous;
            }
            $dataArray['previous'] = $value_2;
        }
        if (array_key_exists('next', get_object_vars($data)) && null !== ($data->next ?? null)) {
            $value_3 = $data->next;
            if (is_string($data->next)) {
                $value_3 = $data->next;
            } elseif (is_null($data->next)) {
                $value_3 = $data->next;
            }
            $dataArray['next'] = $value_3;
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
        return [\Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class => false];
    }
}