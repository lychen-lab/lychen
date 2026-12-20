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
class LandTaskJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld();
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
        if (\array_key_exists('title', $data) && $data['title'] !== null) {
            $value_1 = $data['title'];
            if (is_string($data['title'])) {
                $value_1 = $data['title'];
            } elseif (is_null($data['title'])) {
                $value_1 = $data['title'];
            }
            $object->title = $value_1;
            unset($data['title']);
        }
        elseif (\array_key_exists('title', $data)) {
            $object->title = null;
            unset($data['title']);
        }
        if (\array_key_exists('content', $data)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data['content'] as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $object->content = $values;
            unset($data['content']);
        }
        if (\array_key_exists('startDate', $data) && $data['startDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['startDate']);
            if (false === $date) {
                if (is_string($data['startDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['startDate'])) {
                    try {
                        $date = new \DateTime($data['startDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->startDate = $date;
            unset($data['startDate']);
        }
        elseif (\array_key_exists('startDate', $data)) {
            $object->startDate = null;
            unset($data['startDate']);
        }
        if (\array_key_exists('dueDate', $data) && $data['dueDate'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['dueDate']);
            if (false === $date_1) {
                if (is_string($data['dueDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['dueDate'])) {
                    try {
                        $date_1 = new \DateTime($data['dueDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['dueDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['dueDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->dueDate = $date_1;
            unset($data['dueDate']);
        }
        elseif (\array_key_exists('dueDate', $data)) {
            $object->dueDate = null;
            unset($data['dueDate']);
        }
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
            unset($data['state']);
        }
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value_3 = $data['land'];
            if (is_string($data['land'])) {
                $value_3 = $data['land'];
            } elseif (is_null($data['land'])) {
                $value_3 = $data['land'];
            }
            $object->land = $value_3;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('landArea', $data) && $data['landArea'] !== null) {
            $value_4 = $data['landArea'];
            if (is_string($data['landArea'])) {
                $value_4 = $data['landArea'];
            } elseif (is_null($data['landArea'])) {
                $value_4 = $data['landArea'];
            }
            $object->landArea = $value_4;
            unset($data['landArea']);
        }
        elseif (\array_key_exists('landArea', $data)) {
            $object->landArea = null;
            unset($data['landArea']);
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
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_2) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_2 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_2;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_3) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_3 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_3;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
        }
        foreach ($data as $key_1 => $value_6) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_6;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('title', get_object_vars($data)) && null !== ($data->title ?? null)) {
            $value_1 = $data->title;
            if (is_string($data->title)) {
                $value_1 = $data->title;
            } elseif (is_null($data->title)) {
                $value_1 = $data->title;
            }
            $dataArray['title'] = $value_1;
        }
        if (array_key_exists('content', get_object_vars($data)) && null !== ($data->content ?? null)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data->content as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $dataArray['content'] = $values;
        }
        if (array_key_exists('startDate', get_object_vars($data)) && null !== ($data->startDate ?? null)) {
            $dataArray['startDate'] = $data->startDate?->format('000000' === $data->startDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('dueDate', get_object_vars($data)) && null !== ($data->dueDate ?? null)) {
            $dataArray['dueDate'] = $data->dueDate?->format('000000' === $data->dueDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $dataArray['state'] = $data->state;
        }
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value_3 = $data->land;
            if (is_string($data->land)) {
                $value_3 = $data->land;
            } elseif (is_null($data->land)) {
                $value_3 = $data->land;
            }
            $dataArray['land'] = $value_3;
        }
        if (array_key_exists('landArea', get_object_vars($data)) && null !== ($data->landArea ?? null)) {
            $value_4 = $data->landArea;
            if (is_string($data->landArea)) {
                $value_4 = $data->landArea;
            } elseif (is_null($data->landArea)) {
                $value_4 = $data->landArea;
            }
            $dataArray['landArea'] = $value_4;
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
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_6) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld::class => false];
    }
}