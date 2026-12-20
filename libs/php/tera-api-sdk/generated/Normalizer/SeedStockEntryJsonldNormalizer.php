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
class SeedStockEntryJsonldNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld();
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
        if (\array_key_exists('seedStock', $data) && $data['seedStock'] !== null) {
            $value_1 = $data['seedStock'];
            if (is_string($data['seedStock'])) {
                $value_1 = $data['seedStock'];
            } elseif (is_null($data['seedStock'])) {
                $value_1 = $data['seedStock'];
            }
            $object->seedStock = $value_1;
            unset($data['seedStock']);
        }
        elseif (\array_key_exists('seedStock', $data)) {
            $object->seedStock = null;
            unset($data['seedStock']);
        }
        if (\array_key_exists('variety', $data) && $data['variety'] !== null) {
            $value_2 = $data['variety'];
            if (is_string($data['variety'])) {
                $value_2 = $data['variety'];
            } elseif (is_null($data['variety'])) {
                $value_2 = $data['variety'];
            }
            $object->variety = $value_2;
            unset($data['variety']);
        }
        elseif (\array_key_exists('variety', $data)) {
            $object->variety = null;
            unset($data['variety']);
        }
        if (\array_key_exists('quantityInGram', $data) && $data['quantityInGram'] !== null) {
            $value_3 = $data['quantityInGram'];
            if (is_int($data['quantityInGram'])) {
                $value_3 = $data['quantityInGram'];
            } elseif (is_null($data['quantityInGram'])) {
                $value_3 = $data['quantityInGram'];
            }
            $object->quantityInGram = $value_3;
            unset($data['quantityInGram']);
        }
        elseif (\array_key_exists('quantityInGram', $data)) {
            $object->quantityInGram = null;
            unset($data['quantityInGram']);
        }
        if (\array_key_exists('quantityInNumberOfSeed', $data) && $data['quantityInNumberOfSeed'] !== null) {
            $value_4 = $data['quantityInNumberOfSeed'];
            if (is_int($data['quantityInNumberOfSeed'])) {
                $value_4 = $data['quantityInNumberOfSeed'];
            } elseif (is_null($data['quantityInNumberOfSeed'])) {
                $value_4 = $data['quantityInNumberOfSeed'];
            }
            $object->quantityInNumberOfSeed = $value_4;
            unset($data['quantityInNumberOfSeed']);
        }
        elseif (\array_key_exists('quantityInNumberOfSeed', $data)) {
            $object->quantityInNumberOfSeed = null;
            unset($data['quantityInNumberOfSeed']);
        }
        if (\array_key_exists('purchaseDate', $data) && $data['purchaseDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['purchaseDate']);
            if (false === $date) {
                if (is_string($data['purchaseDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['purchaseDate'])) {
                    try {
                        $date = new \DateTime($data['purchaseDate']);
                    } catch (\Exception) {
                        throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['purchaseDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\InvalidDateException($data['purchaseDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->purchaseDate = $date;
            unset($data['purchaseDate']);
        }
        elseif (\array_key_exists('purchaseDate', $data)) {
            $object->purchaseDate = null;
            unset($data['purchaseDate']);
        }
        if (\array_key_exists('publiclyShared', $data) && $data['publiclyShared'] !== null) {
            $value_5 = $data['publiclyShared'];
            if (is_bool($data['publiclyShared'])) {
                $value_5 = $data['publiclyShared'];
            } elseif (is_null($data['publiclyShared'])) {
                $value_5 = $data['publiclyShared'];
            }
            $object->publiclyShared = $value_5;
            unset($data['publiclyShared']);
        }
        elseif (\array_key_exists('publiclyShared', $data)) {
            $object->publiclyShared = null;
            unset($data['publiclyShared']);
        }
        if (\array_key_exists('receivedFromSeedLot', $data) && $data['receivedFromSeedLot'] !== null) {
            $value_6 = $data['receivedFromSeedLot'];
            if (is_string($data['receivedFromSeedLot'])) {
                $value_6 = $data['receivedFromSeedLot'];
            } elseif (is_null($data['receivedFromSeedLot'])) {
                $value_6 = $data['receivedFromSeedLot'];
            }
            $object->receivedFromSeedLot = $value_6;
            unset($data['receivedFromSeedLot']);
        }
        elseif (\array_key_exists('receivedFromSeedLot', $data)) {
            $object->receivedFromSeedLot = null;
            unset($data['receivedFromSeedLot']);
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
        foreach ($data as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_8;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld::class, 'id');
        }
        $dataArray['@id'] = $data->id;
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld::class, 'type');
        }
        $dataArray['@type'] = $data->type;
        if (array_key_exists('seedStock', get_object_vars($data)) && null !== ($data->seedStock ?? null)) {
            $value_1 = $data->seedStock;
            if (is_string($data->seedStock)) {
                $value_1 = $data->seedStock;
            } elseif (is_null($data->seedStock)) {
                $value_1 = $data->seedStock;
            }
            $dataArray['seedStock'] = $value_1;
        }
        if (array_key_exists('variety', get_object_vars($data)) && null !== ($data->variety ?? null)) {
            $value_2 = $data->variety;
            if (is_string($data->variety)) {
                $value_2 = $data->variety;
            } elseif (is_null($data->variety)) {
                $value_2 = $data->variety;
            }
            $dataArray['variety'] = $value_2;
        }
        if (array_key_exists('quantityInGram', get_object_vars($data)) && null !== ($data->quantityInGram ?? null)) {
            $value_3 = $data->quantityInGram;
            if (is_int($data->quantityInGram)) {
                $value_3 = $data->quantityInGram;
            } elseif (is_null($data->quantityInGram)) {
                $value_3 = $data->quantityInGram;
            }
            $dataArray['quantityInGram'] = $value_3;
        }
        if (array_key_exists('quantityInNumberOfSeed', get_object_vars($data)) && null !== ($data->quantityInNumberOfSeed ?? null)) {
            $value_4 = $data->quantityInNumberOfSeed;
            if (is_int($data->quantityInNumberOfSeed)) {
                $value_4 = $data->quantityInNumberOfSeed;
            } elseif (is_null($data->quantityInNumberOfSeed)) {
                $value_4 = $data->quantityInNumberOfSeed;
            }
            $dataArray['quantityInNumberOfSeed'] = $value_4;
        }
        if (array_key_exists('purchaseDate', get_object_vars($data)) && null !== ($data->purchaseDate ?? null)) {
            $dataArray['purchaseDate'] = $data->purchaseDate?->format('000000' === $data->purchaseDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('publiclyShared', get_object_vars($data)) && null !== ($data->publiclyShared ?? null)) {
            $value_5 = $data->publiclyShared;
            if (is_bool($data->publiclyShared)) {
                $value_5 = $data->publiclyShared;
            } elseif (is_null($data->publiclyShared)) {
                $value_5 = $data->publiclyShared;
            }
            $dataArray['publiclyShared'] = $value_5;
        }
        if (array_key_exists('receivedFromSeedLot', get_object_vars($data)) && null !== ($data->receivedFromSeedLot ?? null)) {
            $value_6 = $data->receivedFromSeedLot;
            if (is_string($data->receivedFromSeedLot)) {
                $value_6 = $data->receivedFromSeedLot;
            } elseif (is_null($data->receivedFromSeedLot)) {
                $value_6 = $data->receivedFromSeedLot;
            }
            $dataArray['receivedFromSeedLot'] = $value_6;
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
        foreach ($data->additionalPropertyEntries() as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_8;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld::class => false];
    }
}