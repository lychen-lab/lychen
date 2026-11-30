<?php

namespace Lychen\MykoApiSdk\Generated\Normalizer;

use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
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
        
        \Lychen\MykoApiSdk\Generated\Model\ConstraintViolation::class => \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ConstraintViolationViolationsItem::class => \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ConstraintViolationJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ConstraintViolationJsonldViolationsItem::class => \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\Error::class => \Lychen\MykoApiSdk\Generated\Normalizer\ErrorNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ErrorJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\FungusSpeciesJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchema::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPagination::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearchMappingItem::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraItemBaseSchema::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\StrainStrainPatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class => \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\StrainJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\StrainJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\WoodSpeciesJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\WoodSpeciesJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ZoneZonePatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ZoneZonePost::class => \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ZoneJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\ZoneJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiFungusSpeciesGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiStrainsGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiStrainsGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiWoodSpeciesGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiWoodSpeciesGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiZonesGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiZonesGetResponse200Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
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
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ErrorNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ErrorNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ErrorJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\StrainJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\StrainJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\WoodSpeciesJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\WoodSpeciesJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ZoneJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ZoneJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiStrainsGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiStrainsGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiWoodSpeciesGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiWoodSpeciesGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiZonesGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiZonesGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class => new \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer(),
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