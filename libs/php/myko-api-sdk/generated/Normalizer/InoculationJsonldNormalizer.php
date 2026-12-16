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
class InoculationJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\MykoApiSdk\Generated\Model\InoculationJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\MykoApiSdk\Generated\Model\InoculationJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\MykoApiSdk\Generated\Model\InoculationJsonld();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('@context', $data)) {
            $object->context = $data['@context'];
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
        if (\array_key_exists('mushroomLog', $data) && $data['mushroomLog'] !== null) {
            $value = $data['mushroomLog'];
            if (is_string($data['mushroomLog'])) {
                $value = $data['mushroomLog'];
            } elseif (is_null($data['mushroomLog'])) {
                $value = $data['mushroomLog'];
            }
            $object->mushroomLog = $value;
            unset($data['mushroomLog']);
        }
        elseif (\array_key_exists('mushroomLog', $data)) {
            $object->mushroomLog = null;
            unset($data['mushroomLog']);
        }
        if (\array_key_exists('strain', $data) && $data['strain'] !== null) {
            $value_1 = $data['strain'];
            if (is_string($data['strain'])) {
                $value_1 = $data['strain'];
            } elseif (is_null($data['strain'])) {
                $value_1 = $data['strain'];
            }
            $object->strain = $value_1;
            unset($data['strain']);
        }
        elseif (\array_key_exists('strain', $data)) {
            $object->strain = null;
            unset($data['strain']);
        }
        if (\array_key_exists('inoculatedAt', $data) && $data['inoculatedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['inoculatedAt']);
            if (false === $date) {
                if (is_string($data['inoculatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['inoculatedAt'])) {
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
        elseif (\array_key_exists('inoculatedAt', $data)) {
            $object->inoculatedAt = null;
            unset($data['inoculatedAt']);
        }
        if (\array_key_exists('method', $data) && $data['method'] !== null) {
            $value_2 = $data['method'];
            if (is_string($data['method'])) {
                $value_2 = $data['method'];
            } elseif (is_null($data['method'])) {
                $value_2 = $data['method'];
            }
            $object->method = $value_2;
            unset($data['method']);
        }
        elseif (\array_key_exists('method', $data)) {
            $object->method = null;
            unset($data['method']);
        }
        if (\array_key_exists('quantity', $data) && $data['quantity'] !== null) {
            $value_3 = $data['quantity'];
            if (is_int($data['quantity'])) {
                $value_3 = $data['quantity'];
            } elseif (is_null($data['quantity'])) {
                $value_3 = $data['quantity'];
            }
            $object->quantity = $value_3;
            unset($data['quantity']);
        }
        elseif (\array_key_exists('quantity', $data)) {
            $object->quantity = null;
            unset($data['quantity']);
        }
        if (\array_key_exists('notes', $data) && $data['notes'] !== null) {
            $value_4 = $data['notes'];
            if (is_string($data['notes'])) {
                $value_4 = $data['notes'];
            } elseif (is_null($data['notes'])) {
                $value_4 = $data['notes'];
            }
            $object->notes = $value_4;
            unset($data['notes']);
        }
        elseif (\array_key_exists('notes', $data)) {
            $object->notes = null;
            unset($data['notes']);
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
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_1 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_1;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_2) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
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
            $dataArray['@context'] = $data->context;
        }
        $dataArray['@id'] = $data->id;
        $dataArray['@type'] = $data->type;
        if (array_key_exists('mushroomLog', get_object_vars($data)) && null !== ($data->mushroomLog ?? null)) {
            $value = $data->mushroomLog;
            if (is_string($data->mushroomLog)) {
                $value = $data->mushroomLog;
            } elseif (is_null($data->mushroomLog)) {
                $value = $data->mushroomLog;
            }
            $dataArray['mushroomLog'] = $value;
        }
        if (array_key_exists('strain', get_object_vars($data)) && null !== ($data->strain ?? null)) {
            $value_1 = $data->strain;
            if (is_string($data->strain)) {
                $value_1 = $data->strain;
            } elseif (is_null($data->strain)) {
                $value_1 = $data->strain;
            }
            $dataArray['strain'] = $value_1;
        }
        if (array_key_exists('inoculatedAt', get_object_vars($data)) && null !== ($data->inoculatedAt ?? null)) {
            $dataArray['inoculatedAt'] = $data->inoculatedAt?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('method', get_object_vars($data)) && null !== ($data->method ?? null)) {
            $value_2 = $data->method;
            if (is_string($data->method)) {
                $value_2 = $data->method;
            } elseif (is_null($data->method)) {
                $value_2 = $data->method;
            }
            $dataArray['method'] = $value_2;
        }
        if (array_key_exists('quantity', get_object_vars($data)) && null !== ($data->quantity ?? null)) {
            $value_3 = $data->quantity;
            if (is_int($data->quantity)) {
                $value_3 = $data->quantity;
            } elseif (is_null($data->quantity)) {
                $value_3 = $data->quantity;
            }
            $dataArray['quantity'] = $value_3;
        }
        if (array_key_exists('notes', get_object_vars($data)) && null !== ($data->notes ?? null)) {
            $value_4 = $data->notes;
            if (is_string($data->notes)) {
                $value_4 = $data->notes;
            } elseif (is_null($data->notes)) {
                $value_4 = $data->notes;
            }
            $dataArray['notes'] = $value_4;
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
            $dataArray['createdAt'] = $data->createdAt?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('Y-m-d\TH:i:sP');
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
        return [\Lychen\MykoApiSdk\Generated\Model\InoculationJsonld::class => false];
    }
}