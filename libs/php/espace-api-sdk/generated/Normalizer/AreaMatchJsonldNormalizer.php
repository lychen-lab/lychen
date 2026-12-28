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
class AreaMatchJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld();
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
        if (\array_key_exists('proposalId', $data) && $data['proposalId'] !== null) {
            $value_1 = $data['proposalId'];
            if (is_string($data['proposalId'])) {
                $value_1 = $data['proposalId'];
            } elseif (is_null($data['proposalId'])) {
                $value_1 = $data['proposalId'];
            }
            $object->proposalId = $value_1;
            unset($data['proposalId']);
        }
        elseif (\array_key_exists('proposalId', $data)) {
            $object->proposalId = null;
            unset($data['proposalId']);
        }
        if (\array_key_exists('proposalTitle', $data) && $data['proposalTitle'] !== null) {
            $value_2 = $data['proposalTitle'];
            if (is_string($data['proposalTitle'])) {
                $value_2 = $data['proposalTitle'];
            } elseif (is_null($data['proposalTitle'])) {
                $value_2 = $data['proposalTitle'];
            }
            $object->proposalTitle = $value_2;
            unset($data['proposalTitle']);
        }
        elseif (\array_key_exists('proposalTitle', $data)) {
            $object->proposalTitle = null;
            unset($data['proposalTitle']);
        }
        if (\array_key_exists('proposalCity', $data) && $data['proposalCity'] !== null) {
            $value_3 = $data['proposalCity'];
            if (is_string($data['proposalCity'])) {
                $value_3 = $data['proposalCity'];
            } elseif (is_null($data['proposalCity'])) {
                $value_3 = $data['proposalCity'];
            }
            $object->proposalCity = $value_3;
            unset($data['proposalCity']);
        }
        elseif (\array_key_exists('proposalCity', $data)) {
            $object->proposalCity = null;
            unset($data['proposalCity']);
        }
        if (\array_key_exists('requestId', $data) && $data['requestId'] !== null) {
            $value_4 = $data['requestId'];
            if (is_string($data['requestId'])) {
                $value_4 = $data['requestId'];
            } elseif (is_null($data['requestId'])) {
                $value_4 = $data['requestId'];
            }
            $object->requestId = $value_4;
            unset($data['requestId']);
        }
        elseif (\array_key_exists('requestId', $data)) {
            $object->requestId = null;
            unset($data['requestId']);
        }
        if (\array_key_exists('introduction', $data) && $data['introduction'] !== null) {
            $value_5 = $data['introduction'];
            if (is_string($data['introduction'])) {
                $value_5 = $data['introduction'];
            } elseif (is_null($data['introduction'])) {
                $value_5 = $data['introduction'];
            }
            $object->introduction = $value_5;
            unset($data['introduction']);
        }
        elseif (\array_key_exists('introduction', $data)) {
            $object->introduction = null;
            unset($data['introduction']);
        }
        if (\array_key_exists('respondBy', $data) && $data['respondBy'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['respondBy']);
            if (false === $date) {
                if (is_string($data['respondBy']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['respondBy'])) {
                    try {
                        $date = new \DateTime($data['respondBy']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['respondBy'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['respondBy'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->respondBy = $date;
            unset($data['respondBy']);
        }
        elseif (\array_key_exists('respondBy', $data)) {
            $object->respondBy = null;
            unset($data['respondBy']);
        }
        if (\array_key_exists('answeredAt', $data) && $data['answeredAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['answeredAt']);
            if (false === $date_1) {
                if (is_string($data['answeredAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['answeredAt'])) {
                    try {
                        $date_1 = new \DateTime($data['answeredAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['answeredAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['answeredAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->answeredAt = $date_1;
            unset($data['answeredAt']);
        }
        elseif (\array_key_exists('answeredAt', $data)) {
            $object->answeredAt = null;
            unset($data['answeredAt']);
        }
        if (\array_key_exists('endedAt', $data) && $data['endedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['endedAt']);
            if (false === $date_2) {
                if (is_string($data['endedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['endedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['endedAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['endedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['endedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->endedAt = $date_2;
            unset($data['endedAt']);
        }
        elseif (\array_key_exists('endedAt', $data)) {
            $object->endedAt = null;
            unset($data['endedAt']);
        }
        if (\array_key_exists('requesterFirstName', $data) && $data['requesterFirstName'] !== null) {
            $value_6 = $data['requesterFirstName'];
            if (is_string($data['requesterFirstName'])) {
                $value_6 = $data['requesterFirstName'];
            } elseif (is_null($data['requesterFirstName'])) {
                $value_6 = $data['requesterFirstName'];
            }
            $object->requesterFirstName = $value_6;
            unset($data['requesterFirstName']);
        }
        elseif (\array_key_exists('requesterFirstName', $data)) {
            $object->requesterFirstName = null;
            unset($data['requesterFirstName']);
        }
        if (\array_key_exists('ownerFirstName', $data) && $data['ownerFirstName'] !== null) {
            $value_7 = $data['ownerFirstName'];
            if (is_string($data['ownerFirstName'])) {
                $value_7 = $data['ownerFirstName'];
            } elseif (is_null($data['ownerFirstName'])) {
                $value_7 = $data['ownerFirstName'];
            }
            $object->ownerFirstName = $value_7;
            unset($data['ownerFirstName']);
        }
        elseif (\array_key_exists('ownerFirstName', $data)) {
            $object->ownerFirstName = null;
            unset($data['ownerFirstName']);
        }
        if (\array_key_exists('lastMessage', $data) && $data['lastMessage'] !== null) {
            $value_8 = $data['lastMessage'];
            if (is_string($data['lastMessage'])) {
                $value_8 = $data['lastMessage'];
            } elseif (is_null($data['lastMessage'])) {
                $value_8 = $data['lastMessage'];
            }
            $object->lastMessage = $value_8;
            unset($data['lastMessage']);
        }
        elseif (\array_key_exists('lastMessage', $data)) {
            $object->lastMessage = null;
            unset($data['lastMessage']);
        }
        if (\array_key_exists('lastMessageAt', $data) && $data['lastMessageAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastMessageAt']);
            if (false === $date_3) {
                if (is_string($data['lastMessageAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastMessageAt'])) {
                    try {
                        $date_3 = new \DateTime($data['lastMessageAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['lastMessageAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['lastMessageAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastMessageAt = $date_3;
            unset($data['lastMessageAt']);
        }
        elseif (\array_key_exists('lastMessageAt', $data)) {
            $object->lastMessageAt = null;
            unset($data['lastMessageAt']);
        }
        if (\array_key_exists('myRole', $data) && $data['myRole'] !== null) {
            $value_9 = $data['myRole'];
            if (is_string($data['myRole'])) {
                $value_9 = $data['myRole'];
            } elseif (is_null($data['myRole'])) {
                $value_9 = $data['myRole'];
            }
            $object->myRole = $value_9;
            unset($data['myRole']);
        }
        elseif (\array_key_exists('myRole', $data)) {
            $object->myRole = null;
            unset($data['myRole']);
        }
        if (\array_key_exists('unreadMessages', $data) && $data['unreadMessages'] !== null) {
            $value_10 = $data['unreadMessages'];
            if (is_int($data['unreadMessages'])) {
                $value_10 = $data['unreadMessages'];
            } elseif (is_null($data['unreadMessages'])) {
                $value_10 = $data['unreadMessages'];
            }
            $object->unreadMessages = $value_10;
            unset($data['unreadMessages']);
        }
        elseif (\array_key_exists('unreadMessages', $data)) {
            $object->unreadMessages = null;
            unset($data['unreadMessages']);
        }
        if (\array_key_exists('uuid', $data) && $data['uuid'] !== null) {
            $value_11 = $data['uuid'];
            if (is_string($data['uuid'])) {
                $value_11 = $data['uuid'];
            } elseif (is_null($data['uuid'])) {
                $value_11 = $data['uuid'];
            }
            $object->uuid = $value_11;
            unset($data['uuid']);
        }
        elseif (\array_key_exists('uuid', $data)) {
            $object->uuid = null;
            unset($data['uuid']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_4) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_4 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_4;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('place', $data) && $data['place'] !== null) {
            $value_12 = $data['place'];
            if (is_string($data['place'])) {
                $value_12 = $data['place'];
            } elseif (is_null($data['place'])) {
                $value_12 = $data['place'];
            }
            $object->place = $value_12;
            unset($data['place']);
        }
        elseif (\array_key_exists('place', $data)) {
            $object->place = null;
            unset($data['place']);
        }
        foreach ($data as $key => $value_13) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_13;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('proposalId', get_object_vars($data)) && null !== ($data->proposalId ?? null)) {
            $value_1 = $data->proposalId;
            if (is_string($data->proposalId)) {
                $value_1 = $data->proposalId;
            } elseif (is_null($data->proposalId)) {
                $value_1 = $data->proposalId;
            }
            $dataArray['proposalId'] = $value_1;
        }
        if (array_key_exists('proposalTitle', get_object_vars($data)) && null !== ($data->proposalTitle ?? null)) {
            $value_2 = $data->proposalTitle;
            if (is_string($data->proposalTitle)) {
                $value_2 = $data->proposalTitle;
            } elseif (is_null($data->proposalTitle)) {
                $value_2 = $data->proposalTitle;
            }
            $dataArray['proposalTitle'] = $value_2;
        }
        if (array_key_exists('proposalCity', get_object_vars($data)) && null !== ($data->proposalCity ?? null)) {
            $value_3 = $data->proposalCity;
            if (is_string($data->proposalCity)) {
                $value_3 = $data->proposalCity;
            } elseif (is_null($data->proposalCity)) {
                $value_3 = $data->proposalCity;
            }
            $dataArray['proposalCity'] = $value_3;
        }
        if (array_key_exists('requestId', get_object_vars($data)) && null !== ($data->requestId ?? null)) {
            $value_4 = $data->requestId;
            if (is_string($data->requestId)) {
                $value_4 = $data->requestId;
            } elseif (is_null($data->requestId)) {
                $value_4 = $data->requestId;
            }
            $dataArray['requestId'] = $value_4;
        }
        if (array_key_exists('introduction', get_object_vars($data)) && null !== ($data->introduction ?? null)) {
            $value_5 = $data->introduction;
            if (is_string($data->introduction)) {
                $value_5 = $data->introduction;
            } elseif (is_null($data->introduction)) {
                $value_5 = $data->introduction;
            }
            $dataArray['introduction'] = $value_5;
        }
        if (array_key_exists('respondBy', get_object_vars($data)) && null !== ($data->respondBy ?? null)) {
            $dataArray['respondBy'] = $data->respondBy?->format('000000' === $data->respondBy?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('answeredAt', get_object_vars($data)) && null !== ($data->answeredAt ?? null)) {
            $dataArray['answeredAt'] = $data->answeredAt?->format('000000' === $data->answeredAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('endedAt', get_object_vars($data)) && null !== ($data->endedAt ?? null)) {
            $dataArray['endedAt'] = $data->endedAt?->format('000000' === $data->endedAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('requesterFirstName', get_object_vars($data)) && null !== ($data->requesterFirstName ?? null)) {
            $value_6 = $data->requesterFirstName;
            if (is_string($data->requesterFirstName)) {
                $value_6 = $data->requesterFirstName;
            } elseif (is_null($data->requesterFirstName)) {
                $value_6 = $data->requesterFirstName;
            }
            $dataArray['requesterFirstName'] = $value_6;
        }
        if (array_key_exists('ownerFirstName', get_object_vars($data)) && null !== ($data->ownerFirstName ?? null)) {
            $value_7 = $data->ownerFirstName;
            if (is_string($data->ownerFirstName)) {
                $value_7 = $data->ownerFirstName;
            } elseif (is_null($data->ownerFirstName)) {
                $value_7 = $data->ownerFirstName;
            }
            $dataArray['ownerFirstName'] = $value_7;
        }
        if (array_key_exists('lastMessage', get_object_vars($data)) && null !== ($data->lastMessage ?? null)) {
            $value_8 = $data->lastMessage;
            if (is_string($data->lastMessage)) {
                $value_8 = $data->lastMessage;
            } elseif (is_null($data->lastMessage)) {
                $value_8 = $data->lastMessage;
            }
            $dataArray['lastMessage'] = $value_8;
        }
        if (array_key_exists('lastMessageAt', get_object_vars($data)) && null !== ($data->lastMessageAt ?? null)) {
            $dataArray['lastMessageAt'] = $data->lastMessageAt?->format('000000' === $data->lastMessageAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('myRole', get_object_vars($data)) && null !== ($data->myRole ?? null)) {
            $value_9 = $data->myRole;
            if (is_string($data->myRole)) {
                $value_9 = $data->myRole;
            } elseif (is_null($data->myRole)) {
                $value_9 = $data->myRole;
            }
            $dataArray['myRole'] = $value_9;
        }
        if (array_key_exists('unreadMessages', get_object_vars($data)) && null !== ($data->unreadMessages ?? null)) {
            $value_10 = $data->unreadMessages;
            if (is_int($data->unreadMessages)) {
                $value_10 = $data->unreadMessages;
            } elseif (is_null($data->unreadMessages)) {
                $value_10 = $data->unreadMessages;
            }
            $dataArray['unreadMessages'] = $value_10;
        }
        if (array_key_exists('uuid', get_object_vars($data)) && null !== ($data->uuid ?? null)) {
            $value_11 = $data->uuid;
            if (is_string($data->uuid)) {
                $value_11 = $data->uuid;
            } elseif (is_null($data->uuid)) {
                $value_11 = $data->uuid;
            }
            $dataArray['uuid'] = $value_11;
        }
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('place', get_object_vars($data)) && null !== ($data->place ?? null)) {
            $value_12 = $data->place;
            if (is_string($data->place)) {
                $value_12 = $data->place;
            } elseif (is_null($data->place)) {
                $value_12 = $data->place;
            }
            $dataArray['place'] = $value_12;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_13) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_13;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld::class => false];
    }
}