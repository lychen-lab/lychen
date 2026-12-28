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
class AreaMatchAreaMatchMessageJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld();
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
                $value = $this->denormalizer->denormalize($data['@context'], \Lychen\EspaceApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class, 'json', $context);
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
        if (\array_key_exists('matchId', $data) && $data['matchId'] !== null) {
            $value_1 = $data['matchId'];
            if (is_string($data['matchId'])) {
                $value_1 = $data['matchId'];
            } elseif (is_null($data['matchId'])) {
                $value_1 = $data['matchId'];
            }
            $object->matchId = $value_1;
            unset($data['matchId']);
        }
        elseif (\array_key_exists('matchId', $data)) {
            $object->matchId = null;
            unset($data['matchId']);
        }
        if (\array_key_exists('content', $data) && $data['content'] !== null) {
            $value_2 = $data['content'];
            if (is_string($data['content'])) {
                $value_2 = $data['content'];
            } elseif (is_null($data['content'])) {
                $value_2 = $data['content'];
            }
            $object->content = $value_2;
            unset($data['content']);
        }
        elseif (\array_key_exists('content', $data)) {
            $object->content = null;
            unset($data['content']);
        }
        if (\array_key_exists('readAt', $data) && $data['readAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['readAt']);
            if (false === $date) {
                if (is_string($data['readAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['readAt'])) {
                    try {
                        $date = new \DateTime($data['readAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['readAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['readAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->readAt = $date;
            unset($data['readAt']);
        }
        elseif (\array_key_exists('readAt', $data)) {
            $object->readAt = null;
            unset($data['readAt']);
        }
        if (\array_key_exists('authorFirstName', $data) && $data['authorFirstName'] !== null) {
            $value_3 = $data['authorFirstName'];
            if (is_string($data['authorFirstName'])) {
                $value_3 = $data['authorFirstName'];
            } elseif (is_null($data['authorFirstName'])) {
                $value_3 = $data['authorFirstName'];
            }
            $object->authorFirstName = $value_3;
            unset($data['authorFirstName']);
        }
        elseif (\array_key_exists('authorFirstName', $data)) {
            $object->authorFirstName = null;
            unset($data['authorFirstName']);
        }
        if (\array_key_exists('mine', $data) && $data['mine'] !== null) {
            $value_4 = $data['mine'];
            if (is_bool($data['mine'])) {
                $value_4 = $data['mine'];
            } elseif (is_null($data['mine'])) {
                $value_4 = $data['mine'];
            }
            $object->mine = $value_4;
            unset($data['mine']);
        }
        elseif (\array_key_exists('mine', $data)) {
            $object->mine = null;
            unset($data['mine']);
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
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_1) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_1 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_1;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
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
                $value = \is_iterable($normalized) ? new \Lychen\EspaceApiSdk\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['@context'] = $value;
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('matchId', get_object_vars($data)) && null !== ($data->matchId ?? null)) {
            $value_1 = $data->matchId;
            if (is_string($data->matchId)) {
                $value_1 = $data->matchId;
            } elseif (is_null($data->matchId)) {
                $value_1 = $data->matchId;
            }
            $dataArray['matchId'] = $value_1;
        }
        if (array_key_exists('content', get_object_vars($data)) && null !== ($data->content ?? null)) {
            $value_2 = $data->content;
            if (is_string($data->content)) {
                $value_2 = $data->content;
            } elseif (is_null($data->content)) {
                $value_2 = $data->content;
            }
            $dataArray['content'] = $value_2;
        }
        if (array_key_exists('readAt', get_object_vars($data)) && null !== ($data->readAt ?? null)) {
            $dataArray['readAt'] = $data->readAt?->format('000000' === $data->readAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('authorFirstName', get_object_vars($data)) && null !== ($data->authorFirstName ?? null)) {
            $value_3 = $data->authorFirstName;
            if (is_string($data->authorFirstName)) {
                $value_3 = $data->authorFirstName;
            } elseif (is_null($data->authorFirstName)) {
                $value_3 = $data->authorFirstName;
            }
            $dataArray['authorFirstName'] = $value_3;
        }
        if (array_key_exists('mine', get_object_vars($data)) && null !== ($data->mine ?? null)) {
            $value_4 = $data->mine;
            if (is_bool($data->mine)) {
                $value_4 = $data->mine;
            } elseif (is_null($data->mine)) {
                $value_4 = $data->mine;
            }
            $dataArray['mine'] = $value_4;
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
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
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
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld::class => false];
    }
}