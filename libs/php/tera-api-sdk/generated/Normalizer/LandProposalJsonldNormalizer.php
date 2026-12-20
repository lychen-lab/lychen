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
class LandProposalJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld();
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
        if (\array_key_exists('description', $data)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data['description'] as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $object->description = $values;
            unset($data['description']);
        }
        if (\array_key_exists('soilType', $data)) {
            $object->soilType = $data['soilType'];
            unset($data['soilType']);
        }
        if (\array_key_exists('orientation', $data)) {
            $object->orientation = $data['orientation'];
            unset($data['orientation']);
        }
        if (\array_key_exists('hasParking', $data) && $data['hasParking'] !== null) {
            $value_3 = $data['hasParking'];
            if (is_bool($data['hasParking'])) {
                $value_3 = $data['hasParking'];
            } elseif (is_null($data['hasParking'])) {
                $value_3 = $data['hasParking'];
            }
            $object->hasParking = $value_3;
            unset($data['hasParking']);
        }
        elseif (\array_key_exists('hasParking', $data)) {
            $object->hasParking = null;
            unset($data['hasParking']);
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
        if (\array_key_exists('hasShed', $data) && $data['hasShed'] !== null) {
            $value_5 = $data['hasShed'];
            if (is_bool($data['hasShed'])) {
                $value_5 = $data['hasShed'];
            } elseif (is_null($data['hasShed'])) {
                $value_5 = $data['hasShed'];
            }
            $object->hasShed = $value_5;
            unset($data['hasShed']);
        }
        elseif (\array_key_exists('hasShed', $data)) {
            $object->hasShed = null;
            unset($data['hasShed']);
        }
        if (\array_key_exists('hasWaterPoint', $data) && $data['hasWaterPoint'] !== null) {
            $value_6 = $data['hasWaterPoint'];
            if (is_bool($data['hasWaterPoint'])) {
                $value_6 = $data['hasWaterPoint'];
            } elseif (is_null($data['hasWaterPoint'])) {
                $value_6 = $data['hasWaterPoint'];
            }
            $object->hasWaterPoint = $value_6;
            unset($data['hasWaterPoint']);
        }
        elseif (\array_key_exists('hasWaterPoint', $data)) {
            $object->hasWaterPoint = null;
            unset($data['hasWaterPoint']);
        }
        if (\array_key_exists('hasIndependentAccess', $data) && $data['hasIndependentAccess'] !== null) {
            $value_7 = $data['hasIndependentAccess'];
            if (is_bool($data['hasIndependentAccess'])) {
                $value_7 = $data['hasIndependentAccess'];
            } elseif (is_null($data['hasIndependentAccess'])) {
                $value_7 = $data['hasIndependentAccess'];
            }
            $object->hasIndependentAccess = $value_7;
            unset($data['hasIndependentAccess']);
        }
        elseif (\array_key_exists('hasIndependentAccess', $data)) {
            $object->hasIndependentAccess = null;
            unset($data['hasIndependentAccess']);
        }
        if (\array_key_exists('gardenState', $data) && $data['gardenState'] !== null) {
            $value_8 = $data['gardenState'];
            if (is_string($data['gardenState'])) {
                $value_8 = $data['gardenState'];
            } elseif (is_null($data['gardenState'])) {
                $value_8 = $data['gardenState'];
            }
            $object->gardenState = $value_8;
            unset($data['gardenState']);
        }
        elseif (\array_key_exists('gardenState', $data)) {
            $object->gardenState = null;
            unset($data['gardenState']);
        }
        if (\array_key_exists('preferredInteractionMode', $data)) {
            $object->preferredInteractionMode = $data['preferredInteractionMode'];
            unset($data['preferredInteractionMode']);
        }
        if (\array_key_exists('gardeningLevel', $data)) {
            $object->gardeningLevel = $data['gardeningLevel'];
            unset($data['gardeningLevel']);
        }
        if (\array_key_exists('lookingForGardenerLevel', $data)) {
            $object->lookingForGardenerLevel = $data['lookingForGardenerLevel'];
            unset($data['lookingForGardenerLevel']);
        }
        if (\array_key_exists('gardenTotalSurface', $data) && $data['gardenTotalSurface'] !== null) {
            $value_9 = $data['gardenTotalSurface'];
            if (is_int($data['gardenTotalSurface'])) {
                $value_9 = $data['gardenTotalSurface'];
            } elseif (is_null($data['gardenTotalSurface'])) {
                $value_9 = $data['gardenTotalSurface'];
            }
            $object->gardenTotalSurface = $value_9;
            unset($data['gardenTotalSurface']);
        }
        elseif (\array_key_exists('gardenTotalSurface', $data)) {
            $object->gardenTotalSurface = null;
            unset($data['gardenTotalSurface']);
        }
        if (\array_key_exists('foodSecurityParticipation', $data) && $data['foodSecurityParticipation'] !== null) {
            $value_10 = $data['foodSecurityParticipation'];
            if (is_bool($data['foodSecurityParticipation'])) {
                $value_10 = $data['foodSecurityParticipation'];
            } elseif (is_null($data['foodSecurityParticipation'])) {
                $value_10 = $data['foodSecurityParticipation'];
            }
            $object->foodSecurityParticipation = $value_10;
            unset($data['foodSecurityParticipation']);
        }
        elseif (\array_key_exists('foodSecurityParticipation', $data)) {
            $object->foodSecurityParticipation = null;
            unset($data['foodSecurityParticipation']);
        }
        if (\array_key_exists('sharingConditions', $data)) {
            $values_1 = [];
            foreach ($data['sharingConditions'] as $value_11) {
                $values_1[] = $value_11;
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
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value_12 = $data['land'];
            if (is_string($data['land'])) {
                $value_12 = $data['land'];
            } elseif (is_null($data['land'])) {
                $value_12 = $data['land'];
            }
            $object->land = $value_12;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('landName', $data) && $data['landName'] !== null) {
            $value_13 = $data['landName'];
            if (is_string($data['landName'])) {
                $value_13 = $data['landName'];
            } elseif (is_null($data['landName'])) {
                $value_13 = $data['landName'];
            }
            $object->landName = $value_13;
            unset($data['landName']);
        }
        elseif (\array_key_exists('landName', $data)) {
            $object->landName = null;
            unset($data['landName']);
        }
        if (\array_key_exists('landSurface', $data) && $data['landSurface'] !== null) {
            $value_14 = $data['landSurface'];
            if (is_int($data['landSurface'])) {
                $value_14 = $data['landSurface'];
            } elseif (is_null($data['landSurface'])) {
                $value_14 = $data['landSurface'];
            }
            $object->landSurface = $value_14;
            unset($data['landSurface']);
        }
        elseif (\array_key_exists('landSurface', $data)) {
            $object->landSurface = null;
            unset($data['landSurface']);
        }
        if (\array_key_exists('landAltitude', $data) && $data['landAltitude'] !== null) {
            $value_15 = $data['landAltitude'];
            if (is_int($data['landAltitude'])) {
                $value_15 = $data['landAltitude'];
            } elseif (is_null($data['landAltitude'])) {
                $value_15 = $data['landAltitude'];
            }
            $object->landAltitude = $value_15;
            unset($data['landAltitude']);
        }
        elseif (\array_key_exists('landAltitude', $data)) {
            $object->landAltitude = null;
            unset($data['landAltitude']);
        }
        if (\array_key_exists('landCity', $data) && $data['landCity'] !== null) {
            $value_16 = $data['landCity'];
            if (is_string($data['landCity'])) {
                $value_16 = $data['landCity'];
            } elseif (is_null($data['landCity'])) {
                $value_16 = $data['landCity'];
            }
            $object->landCity = $value_16;
            unset($data['landCity']);
        }
        elseif (\array_key_exists('landCity', $data)) {
            $object->landCity = null;
            unset($data['landCity']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_17 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_17 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_17 = $data['uuid'];
            }
            $object->uuid = $value_17;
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
        foreach ($data as $key_1 => $value_18) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_18;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld::class, 'type');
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
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $values = new \Lychen\TeraApiSdk\Generated\Runtime\JsonObject();
            foreach ($data->description as $key => $value_2) {
                $values[$key] = $value_2;
            }
            $dataArray['description'] = $values;
        }
        if (array_key_exists('soilType', get_object_vars($data)) && null !== ($data->soilType ?? null)) {
            $dataArray['soilType'] = $data->soilType;
        }
        if (array_key_exists('orientation', get_object_vars($data)) && null !== ($data->orientation ?? null)) {
            $dataArray['orientation'] = $data->orientation;
        }
        if (array_key_exists('hasParking', get_object_vars($data)) && null !== ($data->hasParking ?? null)) {
            $value_3 = $data->hasParking;
            if (is_bool($data->hasParking)) {
                $value_3 = $data->hasParking;
            } elseif (is_null($data->hasParking)) {
                $value_3 = $data->hasParking;
            }
            $dataArray['hasParking'] = $value_3;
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
        if (array_key_exists('hasShed', get_object_vars($data)) && null !== ($data->hasShed ?? null)) {
            $value_5 = $data->hasShed;
            if (is_bool($data->hasShed)) {
                $value_5 = $data->hasShed;
            } elseif (is_null($data->hasShed)) {
                $value_5 = $data->hasShed;
            }
            $dataArray['hasShed'] = $value_5;
        }
        if (array_key_exists('hasWaterPoint', get_object_vars($data)) && null !== ($data->hasWaterPoint ?? null)) {
            $value_6 = $data->hasWaterPoint;
            if (is_bool($data->hasWaterPoint)) {
                $value_6 = $data->hasWaterPoint;
            } elseif (is_null($data->hasWaterPoint)) {
                $value_6 = $data->hasWaterPoint;
            }
            $dataArray['hasWaterPoint'] = $value_6;
        }
        if (array_key_exists('hasIndependentAccess', get_object_vars($data)) && null !== ($data->hasIndependentAccess ?? null)) {
            $value_7 = $data->hasIndependentAccess;
            if (is_bool($data->hasIndependentAccess)) {
                $value_7 = $data->hasIndependentAccess;
            } elseif (is_null($data->hasIndependentAccess)) {
                $value_7 = $data->hasIndependentAccess;
            }
            $dataArray['hasIndependentAccess'] = $value_7;
        }
        if (array_key_exists('gardenState', get_object_vars($data)) && null !== ($data->gardenState ?? null)) {
            $value_8 = $data->gardenState;
            if (is_string($data->gardenState)) {
                $value_8 = $data->gardenState;
            } elseif (is_null($data->gardenState)) {
                $value_8 = $data->gardenState;
            }
            $dataArray['gardenState'] = $value_8;
        }
        if (array_key_exists('preferredInteractionMode', get_object_vars($data)) && null !== ($data->preferredInteractionMode ?? null)) {
            $dataArray['preferredInteractionMode'] = $data->preferredInteractionMode;
        }
        if (array_key_exists('gardeningLevel', get_object_vars($data)) && null !== ($data->gardeningLevel ?? null)) {
            $dataArray['gardeningLevel'] = $data->gardeningLevel;
        }
        if (array_key_exists('lookingForGardenerLevel', get_object_vars($data)) && null !== ($data->lookingForGardenerLevel ?? null)) {
            $dataArray['lookingForGardenerLevel'] = $data->lookingForGardenerLevel;
        }
        if (array_key_exists('gardenTotalSurface', get_object_vars($data)) && null !== ($data->gardenTotalSurface ?? null)) {
            $value_9 = $data->gardenTotalSurface;
            if (is_int($data->gardenTotalSurface)) {
                $value_9 = $data->gardenTotalSurface;
            } elseif (is_null($data->gardenTotalSurface)) {
                $value_9 = $data->gardenTotalSurface;
            }
            $dataArray['gardenTotalSurface'] = $value_9;
        }
        if (array_key_exists('foodSecurityParticipation', get_object_vars($data)) && null !== ($data->foodSecurityParticipation ?? null)) {
            $value_10 = $data->foodSecurityParticipation;
            if (is_bool($data->foodSecurityParticipation)) {
                $value_10 = $data->foodSecurityParticipation;
            } elseif (is_null($data->foodSecurityParticipation)) {
                $value_10 = $data->foodSecurityParticipation;
            }
            $dataArray['foodSecurityParticipation'] = $value_10;
        }
        if (array_key_exists('sharingConditions', get_object_vars($data)) && null !== ($data->sharingConditions ?? null)) {
            $values_1 = [];
            foreach ($data->sharingConditions as $value_11) {
                $values_1[] = $value_11;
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
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value_12 = $data->land;
            if (is_string($data->land)) {
                $value_12 = $data->land;
            } elseif (is_null($data->land)) {
                $value_12 = $data->land;
            }
            $dataArray['land'] = $value_12;
        }
        if (array_key_exists('landName', get_object_vars($data)) && null !== ($data->landName ?? null)) {
            $value_13 = $data->landName;
            if (is_string($data->landName)) {
                $value_13 = $data->landName;
            } elseif (is_null($data->landName)) {
                $value_13 = $data->landName;
            }
            $dataArray['landName'] = $value_13;
        }
        if (array_key_exists('landSurface', get_object_vars($data)) && null !== ($data->landSurface ?? null)) {
            $value_14 = $data->landSurface;
            if (is_int($data->landSurface)) {
                $value_14 = $data->landSurface;
            } elseif (is_null($data->landSurface)) {
                $value_14 = $data->landSurface;
            }
            $dataArray['landSurface'] = $value_14;
        }
        if (array_key_exists('landAltitude', get_object_vars($data)) && null !== ($data->landAltitude ?? null)) {
            $value_15 = $data->landAltitude;
            if (is_int($data->landAltitude)) {
                $value_15 = $data->landAltitude;
            } elseif (is_null($data->landAltitude)) {
                $value_15 = $data->landAltitude;
            }
            $dataArray['landAltitude'] = $value_15;
        }
        if (array_key_exists('landCity', get_object_vars($data)) && null !== ($data->landCity ?? null)) {
            $value_16 = $data->landCity;
            if (is_string($data->landCity)) {
                $value_16 = $data->landCity;
            } elseif (is_null($data->landCity)) {
                $value_16 = $data->landCity;
            }
            $dataArray['landCity'] = $value_16;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_17 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_17 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_17 = $data->uuid;
            }
            $dataArray['uuid'] = $value_17;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt?->format('000000' === $data->updatedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_18) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_18;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld::class => false];
    }
}