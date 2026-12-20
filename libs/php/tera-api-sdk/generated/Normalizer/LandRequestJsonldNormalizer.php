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
class LandRequestJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld();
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
        if (\array_key_exists('message', $data)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data['message'] as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $object->message = $values;
            unset($data['message']);
        }
        if (\array_key_exists('minimumSurfaceWanted', $data) && $data['minimumSurfaceWanted'] !== null) {
            $value_3 = $data['minimumSurfaceWanted'];
            if (is_int($data['minimumSurfaceWanted'])) {
                $value_3 = $data['minimumSurfaceWanted'];
            } elseif (is_null($data['minimumSurfaceWanted'])) {
                $value_3 = $data['minimumSurfaceWanted'];
            }
            $object->minimumSurfaceWanted = $value_3;
            unset($data['minimumSurfaceWanted']);
        }
        elseif (\array_key_exists('minimumSurfaceWanted', $data)) {
            $object->minimumSurfaceWanted = null;
            unset($data['minimumSurfaceWanted']);
        }
        if (\array_key_exists('gardeningLevel', $data)) {
            $object->gardeningLevel = $data['gardeningLevel'];
            unset($data['gardeningLevel']);
        }
        if (\array_key_exists('hasTools', $data) && $data['hasTools'] !== null) {
            $value_4 = $data['hasTools'];
            if (is_bool($data['hasTools'])) {
                $value_4 = $data['hasTools'];
            } elseif (is_null($data['hasTools'])) {
                $value_4 = $data['hasTools'];
            }
            $object->hasTools = $value_4;
            unset($data['hasTools']);
        }
        elseif (\array_key_exists('hasTools', $data)) {
            $object->hasTools = null;
            unset($data['hasTools']);
        }
        if (\array_key_exists('preferredInteractionMode', $data)) {
            $object->preferredInteractionMode = $data['preferredInteractionMode'];
            unset($data['preferredInteractionMode']);
        }
        if (\array_key_exists('supportsLocalFoodSecurity', $data) && $data['supportsLocalFoodSecurity'] !== null) {
            $value_5 = $data['supportsLocalFoodSecurity'];
            if (is_bool($data['supportsLocalFoodSecurity'])) {
                $value_5 = $data['supportsLocalFoodSecurity'];
            } elseif (is_null($data['supportsLocalFoodSecurity'])) {
                $value_5 = $data['supportsLocalFoodSecurity'];
            }
            $object->supportsLocalFoodSecurity = $value_5;
            unset($data['supportsLocalFoodSecurity']);
        }
        elseif (\array_key_exists('supportsLocalFoodSecurity', $data)) {
            $object->supportsLocalFoodSecurity = null;
            unset($data['supportsLocalFoodSecurity']);
        }
        if (\array_key_exists('sharingConditions', $data)) {
            $values_1 = [];
            foreach ($data['sharingConditions'] as $value_6) {
                $values_1[] = $value_6;
            }
            $object->sharingConditions = $values_1;
            unset($data['sharingConditions']);
        }
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
            unset($data['state']);
        }
        if (\array_key_exists('publishedAt', $data) && $data['publishedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['publishedAt']);
            if (false === $date) {
                if (is_string($data['publishedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['publishedAt'])) {
                    try {
                        $date = new \DateTime($data['publishedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['publishedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['publishedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->publishedAt = $date;
            unset($data['publishedAt']);
        }
        elseif (\array_key_exists('publishedAt', $data)) {
            $object->publishedAt = null;
            unset($data['publishedAt']);
        }
        if (\array_key_exists('archivedAt', $data) && $data['archivedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['archivedAt']);
            if (false === $date_1) {
                if (is_string($data['archivedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['archivedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['archivedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['archivedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['archivedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->archivedAt = $date_1;
            unset($data['archivedAt']);
        }
        elseif (\array_key_exists('archivedAt', $data)) {
            $object->archivedAt = null;
            unset($data['archivedAt']);
        }
        if (\array_key_exists('expirationDate', $data) && $data['expirationDate'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['expirationDate']);
            if (false === $date_2) {
                if (is_string($data['expirationDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['expirationDate'])) {
                    try {
                        $date_2 = new \DateTime($data['expirationDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expirationDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['expirationDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->expirationDate = $date_2;
            unset($data['expirationDate']);
        }
        elseif (\array_key_exists('expirationDate', $data)) {
            $object->expirationDate = null;
            unset($data['expirationDate']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_7 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_7 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_7 = $data['uuid'];
            }
            $object->uuid = $value_7;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_3) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_3 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_3;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_4) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_4 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_4;
            unset($data['updatedAt']);
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
            unset($data['updatedAt']);
        }
        foreach ($data as $key_1 => $value_8) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_8;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld::class, 'type');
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
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data->message as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $dataArray['message'] = $values;
        }
        if (array_key_exists('minimumSurfaceWanted', get_object_vars($data)) && null !== ($data->minimumSurfaceWanted ?? null)) {
            $value_3 = $data->minimumSurfaceWanted;
            if (is_int($data->minimumSurfaceWanted)) {
                $value_3 = $data->minimumSurfaceWanted;
            } elseif (is_null($data->minimumSurfaceWanted)) {
                $value_3 = $data->minimumSurfaceWanted;
            }
            $dataArray['minimumSurfaceWanted'] = $value_3;
        }
        if (array_key_exists('gardeningLevel', get_object_vars($data)) && null !== ($data->gardeningLevel ?? null)) {
            $dataArray['gardeningLevel'] = $data->gardeningLevel;
        }
        if (array_key_exists('hasTools', get_object_vars($data)) && null !== ($data->hasTools ?? null)) {
            $value_4 = $data->hasTools;
            if (is_bool($data->hasTools)) {
                $value_4 = $data->hasTools;
            } elseif (is_null($data->hasTools)) {
                $value_4 = $data->hasTools;
            }
            $dataArray['hasTools'] = $value_4;
        }
        if (array_key_exists('preferredInteractionMode', get_object_vars($data)) && null !== ($data->preferredInteractionMode ?? null)) {
            $dataArray['preferredInteractionMode'] = $data->preferredInteractionMode;
        }
        if (array_key_exists('supportsLocalFoodSecurity', get_object_vars($data)) && null !== ($data->supportsLocalFoodSecurity ?? null)) {
            $value_5 = $data->supportsLocalFoodSecurity;
            if (is_bool($data->supportsLocalFoodSecurity)) {
                $value_5 = $data->supportsLocalFoodSecurity;
            } elseif (is_null($data->supportsLocalFoodSecurity)) {
                $value_5 = $data->supportsLocalFoodSecurity;
            }
            $dataArray['supportsLocalFoodSecurity'] = $value_5;
        }
        if (array_key_exists('sharingConditions', get_object_vars($data)) && null !== ($data->sharingConditions ?? null)) {
            $values_1 = [];
            foreach ($data->sharingConditions as $value_6) {
                $values_1[] = $value_6;
            }
            $dataArray['sharingConditions'] = $values_1;
        }
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $dataArray['state'] = $data->state;
        }
        if (array_key_exists('publishedAt', get_object_vars($data)) && null !== ($data->publishedAt ?? null)) {
            $dataArray['publishedAt'] = $data->publishedAt?->format('000000' === $data->publishedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('archivedAt', get_object_vars($data)) && null !== ($data->archivedAt ?? null)) {
            $dataArray['archivedAt'] = $data->archivedAt?->format('000000' === $data->archivedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('expirationDate', get_object_vars($data)) && null !== ($data->expirationDate ?? null)) {
            $dataArray['expirationDate'] = $data->expirationDate?->format('000000' === $data->expirationDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_7 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_7 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_7 = $data->uuid;
            }
            $dataArray['uuid'] = $value_7;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_8) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_8;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld::class => false];
    }
}