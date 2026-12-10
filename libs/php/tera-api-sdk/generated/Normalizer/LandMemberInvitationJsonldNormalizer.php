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
class LandMemberInvitationJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld();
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
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
            unset($data['state']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $value = $data['email'];
            if (is_string($data['email'])) {
                $value = $data['email'];
            } elseif (is_null($data['email'])) {
                $value = $data['email'];
            }
            $object->email = $value;
            unset($data['email']);
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
            unset($data['email']);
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
        if (\array_key_exists('landName', $data) && $data['landName'] !== null) {
            $value_2 = $data['landName'];
            if (is_string($data['landName'])) {
                $value_2 = $data['landName'];
            } elseif (is_null($data['landName'])) {
                $value_2 = $data['landName'];
            }
            $object->landName = $value_2;
            unset($data['landName']);
        }
        elseif (\array_key_exists('landName', $data)) {
            $object->landName = null;
            unset($data['landName']);
        }
        if (\array_key_exists('landRoles', $data)) {
            $values = [];
            foreach ($data['landRoles'] as $value_3) {
                $values[] = $value_3;
            }
            $object->landRoles = $values;
            unset($data['landRoles']);
        }
        if (\array_key_exists('landRoleNames', $data)) {
            $values_1 = [];
            foreach ($data['landRoleNames'] as $value_4) {
                $values_1[] = $value_4;
            }
            $object->landRoleNames = $values_1;
            unset($data['landRoleNames']);
        }
        if (\array_key_exists('acceptedAt', $data) && $data['acceptedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['acceptedAt']);
            if (false === $date) {
                if (is_string($data['acceptedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['acceptedAt'])) {
                    try {
                        $date = new \DateTime($data['acceptedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['acceptedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['acceptedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->acceptedAt = $date;
            unset($data['acceptedAt']);
        }
        elseif (\array_key_exists('acceptedAt', $data)) {
            $object->acceptedAt = null;
            unset($data['acceptedAt']);
        }
        if (\array_key_exists('refusedAt', $data) && $data['refusedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['refusedAt']);
            if (false === $date_1) {
                if (is_string($data['refusedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['refusedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['refusedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['refusedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['refusedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->refusedAt = $date_1;
            unset($data['refusedAt']);
        }
        elseif (\array_key_exists('refusedAt', $data)) {
            $object->refusedAt = null;
            unset($data['refusedAt']);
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
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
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
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $dataArray['state'] = $data->state;
        }
        if (array_key_exists('email', get_object_vars($data)) && null !== ($data->email ?? null)) {
            $value = $data->email;
            if (is_string($data->email)) {
                $value = $data->email;
            } elseif (is_null($data->email)) {
                $value = $data->email;
            }
            $dataArray['email'] = $value;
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
        if (array_key_exists('landName', get_object_vars($data)) && null !== ($data->landName ?? null)) {
            $value_2 = $data->landName;
            if (is_string($data->landName)) {
                $value_2 = $data->landName;
            } elseif (is_null($data->landName)) {
                $value_2 = $data->landName;
            }
            $dataArray['landName'] = $value_2;
        }
        if (array_key_exists('landRoles', get_object_vars($data)) && null !== ($data->landRoles ?? null)) {
            $values = [];
            foreach ($data->landRoles as $value_3) {
                $values[] = $value_3;
            }
            $dataArray['landRoles'] = $values;
        }
        if (array_key_exists('landRoleNames', get_object_vars($data)) && null !== ($data->landRoleNames ?? null)) {
            $values_1 = [];
            foreach ($data->landRoleNames as $value_4) {
                $values_1[] = $value_4;
            }
            $dataArray['landRoleNames'] = $values_1;
        }
        if (array_key_exists('acceptedAt', get_object_vars($data)) && null !== ($data->acceptedAt ?? null)) {
            $dataArray['acceptedAt'] = $data->acceptedAt?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('refusedAt', get_object_vars($data)) && null !== ($data->refusedAt ?? null)) {
            $dataArray['refusedAt'] = $data->refusedAt?->format('Y-m-d\TH:i:sP');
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
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld::class => false];
    }
}