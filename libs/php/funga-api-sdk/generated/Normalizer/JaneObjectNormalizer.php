<?php

namespace Lychen\FungaApiSdk\Generated\Normalizer;

use Lychen\FungaApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\FungaApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \Lychen\FungaApiSdk\Generated\Model\Error::class => \Lychen\FungaApiSdk\Generated\Normalizer\ErrorNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\ErrorJsonld::class => \Lychen\FungaApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\FungusSpeciesJsonld::class => \Lychen\FungaApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\HydraCollectionBaseSchema::class => \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class => \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPagination::class => \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class => \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearchMappingItem::class => \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\HydraItemBaseSchema::class => \Lychen\FungaApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class => \Lychen\FungaApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class,
        
        \Lychen\FungaApiSdk\Generated\Model\ApiFungusSpeciesGetResponse200::class => \Lychen\FungaApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Lychen\FungaApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
        $this->normalizersCache = [];
    }
    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        $this->denormalizer = $denormalizer;
        $this->normalizersCache = [];
    }
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = match ($normalizerClass) {
            \Lychen\FungaApiSdk\Generated\Normalizer\ErrorNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\ErrorNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\ErrorJsonldNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer(),
            \Lychen\FungaApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer::class => new \Lychen\FungaApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer(),
            \Lychen\FungaApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class => new \Lychen\FungaApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}