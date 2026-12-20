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
class LandGreenhouseJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld();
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
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value_1 = $data['name'];
            if (is_string($data['name'])) {
                $value_1 = $data['name'];
            } elseif (is_null($data['name'])) {
                $value_1 = $data['name'];
            }
            $object->name = $value_1;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('constructionDate', $data) && $data['constructionDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['constructionDate']);
            if (false === $date) {
                if (is_string($data['constructionDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['constructionDate'])) {
                    try {
                        $date = new \DateTime($data['constructionDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['constructionDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['constructionDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->constructionDate = $date;
            unset($data['constructionDate']);
        }
        elseif (\array_key_exists('constructionDate', $data)) {
            $object->constructionDate = null;
            unset($data['constructionDate']);
        }
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value_2 = $data['land'];
            if (is_string($data['land'])) {
                $value_2 = $data['land'];
            } elseif (is_null($data['land'])) {
                $value_2 = $data['land'];
            }
            $object->land = $value_2;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('landGreenhouseParameter', $data) && $data['landGreenhouseParameter'] !== null) {
            $value_3 = $data['landGreenhouseParameter'];
            if (is_string($data['landGreenhouseParameter'])) {
                $value_3 = $data['landGreenhouseParameter'];
            } elseif (is_null($data['landGreenhouseParameter'])) {
                $value_3 = $data['landGreenhouseParameter'];
            }
            $object->landGreenhouseParameter = $value_3;
            unset($data['landGreenhouseParameter']);
        }
        elseif (\array_key_exists('landGreenhouseParameter', $data)) {
            $object->landGreenhouseParameter = null;
            unset($data['landGreenhouseParameter']);
        }
        if (\array_key_exists('landGreenhouseSetting', $data) && $data['landGreenhouseSetting'] !== null) {
            $value_4 = $data['landGreenhouseSetting'];
            if (is_string($data['landGreenhouseSetting'])) {
                $value_4 = $data['landGreenhouseSetting'];
            } elseif (is_null($data['landGreenhouseSetting'])) {
                $value_4 = $data['landGreenhouseSetting'];
            }
            $object->landGreenhouseSetting = $value_4;
            unset($data['landGreenhouseSetting']);
        }
        elseif (\array_key_exists('landGreenhouseSetting', $data)) {
            $object->landGreenhouseSetting = null;
            unset($data['landGreenhouseSetting']);
        }
        if (\array_key_exists('landAreas', $data)) {
            $values = [];
            foreach ($data['landAreas'] as $value_5) {
                $values[] = $value_5;
            }
            $object->landAreas = $values;
            unset($data['landAreas']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_6 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_6 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_6 = $data['uuid'];
            }
            $object->uuid = $value_6;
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
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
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
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
        }
        foreach ($data as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_7;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $value_1 = $data->name;
            if (is_string($data->name)) {
                $value_1 = $data->name;
            } elseif (is_null($data->name)) {
                $value_1 = $data->name;
            }
            $dataArray['name'] = $value_1;
        }
        if (array_key_exists('constructionDate', get_object_vars($data)) && null !== ($data->constructionDate ?? null)) {
            $dataArray['constructionDate'] = $data->constructionDate?->format('000000' === $data->constructionDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value_2 = $data->land;
            if (is_string($data->land)) {
                $value_2 = $data->land;
            } elseif (is_null($data->land)) {
                $value_2 = $data->land;
            }
            $dataArray['land'] = $value_2;
        }
        if (array_key_exists('landGreenhouseParameter', get_object_vars($data)) && null !== ($data->landGreenhouseParameter ?? null)) {
            $value_3 = $data->landGreenhouseParameter;
            if (is_string($data->landGreenhouseParameter)) {
                $value_3 = $data->landGreenhouseParameter;
            } elseif (is_null($data->landGreenhouseParameter)) {
                $value_3 = $data->landGreenhouseParameter;
            }
            $dataArray['landGreenhouseParameter'] = $value_3;
        }
        if (array_key_exists('landGreenhouseSetting', get_object_vars($data)) && null !== ($data->landGreenhouseSetting ?? null)) {
            $value_4 = $data->landGreenhouseSetting;
            if (is_string($data->landGreenhouseSetting)) {
                $value_4 = $data->landGreenhouseSetting;
            } elseif (is_null($data->landGreenhouseSetting)) {
                $value_4 = $data->landGreenhouseSetting;
            }
            $dataArray['landGreenhouseSetting'] = $value_4;
        }
        if (array_key_exists('landAreas', get_object_vars($data)) && null !== ($data->landAreas ?? null)) {
            $values = [];
            foreach ($data->landAreas as $value_5) {
                $values[] = $value_5;
            }
            $dataArray['landAreas'] = $values;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_6 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_6 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_6 = $data->uuid;
            }
            $dataArray['uuid'] = $value_6;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_7;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld::class => false];
    }
}