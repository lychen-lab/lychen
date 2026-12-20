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
class SeedStockEntrySeedStockEntryPostNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('publiclyShared', $data) && \is_int($data['publiclyShared'])) {
            $data['publiclyShared'] = (bool) $data['publiclyShared'];
        }
        if (\array_key_exists('seedStock', $data)) {
            $object->seedStock = $data['seedStock'];
            unset($data['seedStock']);
        }
        if (\array_key_exists('variety', $data) && $data['variety'] !== null) {
            $value = $data['variety'];
            if (is_string($data['variety'])) {
                $value = $data['variety'];
            } elseif (is_null($data['variety'])) {
                $value = $data['variety'];
            }
            $object->variety = $value;
            unset($data['variety']);
        }
        elseif (\array_key_exists('variety', $data)) {
            $object->variety = null;
            unset($data['variety']);
        }
        if (\array_key_exists('quantityInGram', $data) && $data['quantityInGram'] !== null) {
            $value_1 = $data['quantityInGram'];
            if (is_int($data['quantityInGram'])) {
                $value_1 = $data['quantityInGram'];
            } elseif (is_null($data['quantityInGram'])) {
                $value_1 = $data['quantityInGram'];
            }
            $object->quantityInGram = $value_1;
            unset($data['quantityInGram']);
        }
        elseif (\array_key_exists('quantityInGram', $data)) {
            $object->quantityInGram = null;
            unset($data['quantityInGram']);
        }
        if (\array_key_exists('quantityInNumberOfSeed', $data) && $data['quantityInNumberOfSeed'] !== null) {
            $value_2 = $data['quantityInNumberOfSeed'];
            if (is_int($data['quantityInNumberOfSeed'])) {
                $value_2 = $data['quantityInNumberOfSeed'];
            } elseif (is_null($data['quantityInNumberOfSeed'])) {
                $value_2 = $data['quantityInNumberOfSeed'];
            }
            $object->quantityInNumberOfSeed = $value_2;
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
        if (\array_key_exists('publiclyShared', $data)) {
            $object->publiclyShared = $data['publiclyShared'];
            unset($data['publiclyShared']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('seedStock', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost::class, 'seedStock');
        }
        $dataArray['seedStock'] = $data->seedStock;
        if (array_key_exists('variety', get_object_vars($data)) && null !== ($data->variety ?? null)) {
            $value = $data->variety;
            if (is_string($data->variety)) {
                $value = $data->variety;
            } elseif (is_null($data->variety)) {
                $value = $data->variety;
            }
            $dataArray['variety'] = $value;
        }
        if (array_key_exists('quantityInGram', get_object_vars($data)) && null !== ($data->quantityInGram ?? null)) {
            $value_1 = $data->quantityInGram;
            if (is_int($data->quantityInGram)) {
                $value_1 = $data->quantityInGram;
            } elseif (is_null($data->quantityInGram)) {
                $value_1 = $data->quantityInGram;
            }
            $dataArray['quantityInGram'] = $value_1;
        }
        if (array_key_exists('quantityInNumberOfSeed', get_object_vars($data)) && null !== ($data->quantityInNumberOfSeed ?? null)) {
            $value_2 = $data->quantityInNumberOfSeed;
            if (is_int($data->quantityInNumberOfSeed)) {
                $value_2 = $data->quantityInNumberOfSeed;
            } elseif (is_null($data->quantityInNumberOfSeed)) {
                $value_2 = $data->quantityInNumberOfSeed;
            }
            $dataArray['quantityInNumberOfSeed'] = $value_2;
        }
        if (array_key_exists('purchaseDate', get_object_vars($data)) && null !== ($data->purchaseDate ?? null)) {
            $dataArray['purchaseDate'] = $data->purchaseDate?->format('000000' === $data->purchaseDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('publiclyShared', get_object_vars($data)) && null !== ($data->publiclyShared ?? null) && $data->publiclyShared !== false) {
            $dataArray['publiclyShared'] = $data->publiclyShared;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost::class => false];
    }
}