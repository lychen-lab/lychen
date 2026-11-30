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
class LandMemberJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld();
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
        if (\array_key_exists('joinedAt', $data) && $data['joinedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['joinedAt']);
            if (false === $date) {
                if (is_string($data['joinedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['joinedAt'])) {
                    try {
                        $date = new \DateTime($data['joinedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['joinedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['joinedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->joinedAt = $date;
            unset($data['joinedAt']);
        }
        elseif (\array_key_exists('joinedAt', $data)) {
            $object->joinedAt = null;
            unset($data['joinedAt']);
        }
        if (\array_key_exists('owner', $data) && $data['owner'] !== null) {
            $value = $data['owner'];
            if (is_bool($data['owner'])) {
                $value = $data['owner'];
            } elseif (is_null($data['owner'])) {
                $value = $data['owner'];
            }
            $object->owner = $value;
            unset($data['owner']);
        }
        elseif (\array_key_exists('owner', $data)) {
            $object->owner = null;
            unset($data['owner']);
        }
        if (\array_key_exists('land', $data) && $data['land'] !== null) {
            $value_1 = $data['land'];
            if (is_string($data['land'])) {
                $value_1 = $data['land'];
            } elseif (is_null($data['land'])) {
                $value_1 = $data['land'];
            }
            $object->land = $value_1;
            unset($data['land']);
        }
        elseif (\array_key_exists('land', $data)) {
            $object->land = null;
            unset($data['land']);
        }
        if (\array_key_exists('personGivenName', $data) && $data['personGivenName'] !== null) {
            $value_2 = $data['personGivenName'];
            if (is_string($data['personGivenName'])) {
                $value_2 = $data['personGivenName'];
            } elseif (is_null($data['personGivenName'])) {
                $value_2 = $data['personGivenName'];
            }
            $object->personGivenName = $value_2;
            unset($data['personGivenName']);
        }
        elseif (\array_key_exists('personGivenName', $data)) {
            $object->personGivenName = null;
            unset($data['personGivenName']);
        }
        if (\array_key_exists('personFamilyName', $data) && $data['personFamilyName'] !== null) {
            $value_3 = $data['personFamilyName'];
            if (is_string($data['personFamilyName'])) {
                $value_3 = $data['personFamilyName'];
            } elseif (is_null($data['personFamilyName'])) {
                $value_3 = $data['personFamilyName'];
            }
            $object->personFamilyName = $value_3;
            unset($data['personFamilyName']);
        }
        elseif (\array_key_exists('personFamilyName', $data)) {
            $object->personFamilyName = null;
            unset($data['personFamilyName']);
        }
        if (\array_key_exists('landMemberSetting', $data) && $data['landMemberSetting'] !== null) {
            $value_4 = $data['landMemberSetting'];
            if (is_string($data['landMemberSetting'])) {
                $value_4 = $data['landMemberSetting'];
            } elseif (is_null($data['landMemberSetting'])) {
                $value_4 = $data['landMemberSetting'];
            }
            $object->landMemberSetting = $value_4;
            unset($data['landMemberSetting']);
        }
        elseif (\array_key_exists('landMemberSetting', $data)) {
            $object->landMemberSetting = null;
            unset($data['landMemberSetting']);
        }
        if (\array_key_exists('landRoles', $data)) {
            $values = [];
            foreach ($data['landRoles'] as $value_5) {
                $values[] = $value_5;
            }
            $object->landRoles = $values;
            unset($data['landRoles']);
        }
        if (\array_key_exists('landRoleNames', $data)) {
            $values_1 = [];
            foreach ($data['landRoleNames'] as $value_6) {
                $values_1[] = $value_6;
            }
            $object->landRoleNames = $values_1;
            unset($data['landRoleNames']);
        }
        if (\array_key_exists('permissions', $data)) {
            $values_2 = [];
            foreach ($data['permissions'] as $value_7) {
                $values_2[] = $value_7;
            }
            $object->permissions = $values_2;
            unset($data['permissions']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_8 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_8 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_8 = $data['uuid'];
            }
            $object->uuid = $value_8;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        foreach ($data as $key => $value_9) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_9;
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
        if (array_key_exists('joinedAt', get_object_vars($data)) && null !== ($data->joinedAt ?? null)) {
            $dataArray['joinedAt'] = $data->joinedAt?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('owner', get_object_vars($data)) && null !== ($data->owner ?? null)) {
            $value = $data->owner;
            if (is_bool($data->owner)) {
                $value = $data->owner;
            } elseif (is_null($data->owner)) {
                $value = $data->owner;
            }
            $dataArray['owner'] = $value;
        }
        if (array_key_exists('land', get_object_vars($data)) && null !== ($data->land ?? null)) {
            $value_1 = $data->land;
            if (is_string($data->land)) {
                $value_1 = $data->land;
            } elseif (is_null($data->land)) {
                $value_1 = $data->land;
            }
            $dataArray['land'] = $value_1;
        }
        if (array_key_exists('personGivenName', get_object_vars($data)) && null !== ($data->personGivenName ?? null)) {
            $value_2 = $data->personGivenName;
            if (is_string($data->personGivenName)) {
                $value_2 = $data->personGivenName;
            } elseif (is_null($data->personGivenName)) {
                $value_2 = $data->personGivenName;
            }
            $dataArray['personGivenName'] = $value_2;
        }
        if (array_key_exists('personFamilyName', get_object_vars($data)) && null !== ($data->personFamilyName ?? null)) {
            $value_3 = $data->personFamilyName;
            if (is_string($data->personFamilyName)) {
                $value_3 = $data->personFamilyName;
            } elseif (is_null($data->personFamilyName)) {
                $value_3 = $data->personFamilyName;
            }
            $dataArray['personFamilyName'] = $value_3;
        }
        if (array_key_exists('landMemberSetting', get_object_vars($data)) && null !== ($data->landMemberSetting ?? null)) {
            $value_4 = $data->landMemberSetting;
            if (is_string($data->landMemberSetting)) {
                $value_4 = $data->landMemberSetting;
            } elseif (is_null($data->landMemberSetting)) {
                $value_4 = $data->landMemberSetting;
            }
            $dataArray['landMemberSetting'] = $value_4;
        }
        if (array_key_exists('landRoles', get_object_vars($data)) && null !== ($data->landRoles ?? null)) {
            $values = [];
            foreach ($data->landRoles as $value_5) {
                $values[] = $value_5;
            }
            $dataArray['landRoles'] = $values;
        }
        if (array_key_exists('landRoleNames', get_object_vars($data)) && null !== ($data->landRoleNames ?? null)) {
            $values_1 = [];
            foreach ($data->landRoleNames as $value_6) {
                $values_1[] = $value_6;
            }
            $dataArray['landRoleNames'] = $values_1;
        }
        if (array_key_exists('permissions', get_object_vars($data)) && null !== ($data->permissions ?? null)) {
            $values_2 = [];
            foreach ($data->permissions as $value_7) {
                $values_2[] = $value_7;
            }
            $dataArray['permissions'] = $values_2;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_8 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_8 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_8 = $data->uuid;
            }
            $dataArray['uuid'] = $value_8;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_9) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_9;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld::class => false];
    }
}