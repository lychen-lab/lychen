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
        
        \Lychen\MykoApiSdk\Generated\Model\HarvestHarvestPatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\HarvestHarvestPatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HarvestHarvestPost::class => \Lychen\MykoApiSdk\Generated\Normalizer\HarvestHarvestPostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HarvestJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\HarvestJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HarvestStatJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\HarvestStatJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchema::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPagination::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearchMappingItem::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraItemBaseSchema::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class => \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\InoculationInoculationPatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\InoculationInoculationPost::class => \Lychen\MykoApiSdk\Generated\Normalizer\InoculationInoculationPostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\InoculationJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\InoculationJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\JournalEntryJournalEntryPatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJournalEntryPatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\JournalEntryJournalEntryPost::class => \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJournalEntryPostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\JournalEntryJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogMushroomLogPatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\MushroomLogMushroomLogPost::class => \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogMushroomLogPostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\MushroomLogJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\StrainStrainPatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\StrainStrainPost::class => \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\StrainJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\StrainJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\WoodSpeciesJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\WoodSpeciesJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ZoneZonePatchJsonMergePatch::class => \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePatchJsonMergePatchNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ZoneZonePost::class => \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePostNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ZoneJsonld::class => \Lychen\MykoApiSdk\Generated\Normalizer\ZoneJsonldNormalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiFungusSpeciesGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiHarvestsGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiHarvestsGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiHarvestStatsGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiHarvestStatsGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiInoculationsGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiInoculationsGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiJournalEntriesGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiJournalEntriesGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiMushroomLogsGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiMushroomLogsGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiStrainsGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiStrainsGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiWoodSpeciesGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiWoodSpeciesGetResponse200Normalizer::class,
        
        \Lychen\MykoApiSdk\Generated\Model\ApiZonesGetResponse200::class => \Lychen\MykoApiSdk\Generated\Normalizer\ApiZonesGetResponse200Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Lychen\MykoApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ErrorNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ErrorNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ErrorJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\FungusSpeciesJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HarvestHarvestPatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HarvestHarvestPatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HarvestHarvestPostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HarvestHarvestPostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HarvestJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HarvestJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HarvestStatJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HarvestStatJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\InoculationInoculationPatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\InoculationInoculationPatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\InoculationInoculationPostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\InoculationInoculationPostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\InoculationJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\InoculationJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJournalEntryPatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJournalEntryPatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJournalEntryPostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJournalEntryPostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\JournalEntryJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogMushroomLogPatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogMushroomLogPatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogMushroomLogPostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogMushroomLogPostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\MushroomLogJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\StrainStrainPostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\StrainJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\StrainJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\WoodSpeciesJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\WoodSpeciesJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePatchJsonMergePatchNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePatchJsonMergePatchNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePostNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ZoneZonePostNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ZoneJsonldNormalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ZoneJsonldNormalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiFungusSpeciesGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiHarvestsGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiHarvestsGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiHarvestStatsGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiHarvestStatsGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiInoculationsGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiInoculationsGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiJournalEntriesGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiJournalEntriesGetResponse200Normalizer(),
            \Lychen\MykoApiSdk\Generated\Normalizer\ApiMushroomLogsGetResponse200Normalizer::class => new \Lychen\MykoApiSdk\Generated\Normalizer\ApiMushroomLogsGetResponse200Normalizer(),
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