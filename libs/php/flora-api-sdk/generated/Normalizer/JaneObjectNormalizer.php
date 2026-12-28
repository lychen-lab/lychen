<?php

namespace Lychen\FloraApiSdk\Generated\Normalizer;

use Lychen\FloraApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\FloraApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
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
        
        \Lychen\FloraApiSdk\Generated\Model\CharacteristicCharacteristicPatchJsonMergePatch::class => \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicCharacteristicPatchJsonMergePatchNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\CharacteristicCharacteristicPost::class => \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicCharacteristicPostNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\CharacteristicJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConstraintViolation::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConstraintViolationViolationsItem::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConstraintViolationJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConstraintViolationJsonldViolationsItem::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodPatchConsumptionMethodPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodPatchConsumptionMethodPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ConsumptionMethodJsonldConsumptionMethodPostConsumptionMethodPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodPostConsumptionMethodPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\CultivationJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationPatchCultivationPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationPatchCultivationPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\CultivationJsonldCultivationPostCultivationPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationPostCultivationPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\Error::class => \Lychen\FloraApiSdk\Generated\Normalizer\ErrorNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ErrorJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ExposureJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposureCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposureCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposureGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposureGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposurePatchExposurePatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposurePatchExposurePatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ExposureJsonldExposurePostExposurePostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposurePostExposurePostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\FamilyJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyPatchFamilyPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyPatchFamilyPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\FamilyJsonldFamilyPostFamilyPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyPostFamilyPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\HydraCollectionBaseSchema::class => \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class => \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPagination::class => \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class => \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearchMappingItem::class => \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\HydraItemBaseSchema::class => \Lychen\FloraApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class => \Lychen\FloraApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypeCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypeCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypeGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypeGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypePatchLunarTypePatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypePatchLunarTypePatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\LunarTypeJsonldLunarTypePostLunarTypePostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypePostLunarTypePostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\MaturityJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityPatchMaturityPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityPatchMaturityPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\MaturityJsonldMaturityPostMaturityPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityPostMaturityPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PartJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartPatchPartPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartPatchPartPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PartJsonldPartPostPartPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartPostPartPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantPatchPlantPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantPatchPlantPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantJsonldPlantPostPlantPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantPostPlantPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartPatchPlantPartPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartPatchPlantPartPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\PlantPartJsonldPlantPartPostPlantPartPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartPostPlantPartPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPatchJsonMergePatch::class => \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibrarySeedLibraryPatchJsonMergePatchNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SeedLibrarySeedLibraryPost::class => \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibrarySeedLibraryPostNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SeedLibraryJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibraryJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPatchJsonMergePatch::class => \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotSeedLotPatchJsonMergePatchNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SeedLotSeedLotPost::class => \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotSeedLotPostNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SeedLotWorkflowDefinitionJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotWorkflowDefinitionJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SeedLotJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypeCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypeCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypeGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypeGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypePatchSoilTypePatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypePatchSoilTypePatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SoilTypeJsonldSoilTypePostSoilTypePostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypePostSoilTypePostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonld::class => \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesCollection::class => \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesCollectionNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesGet::class => \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesGetNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesPatchSpeciesPatchOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesPatchSpeciesPatchOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\SpeciesJsonldSpeciesPostSpeciesPostOutput::class => \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesPostSpeciesPostOutputNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\WorkflowTransitionJsonldNoid::class => \Lychen\FloraApiSdk\Generated\Normalizer\WorkflowTransitionJsonldNoidNormalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiCharacteristicsGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiCharacteristicsGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiConsumptionMethodsGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiConsumptionMethodsGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiCultivationsGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiCultivationsGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiExposuresGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiExposuresGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiFamiliesGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiFamiliesGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiLunarTypesGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiLunarTypesGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiMaturitiesGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiMaturitiesGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiPartsGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiPartsGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiPlantsGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiPlantsGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiPlantPartsGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiPlantPartsGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiSeedLibrariesGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiSeedLibrariesGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiSeedLotsGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiSeedLotsGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiSoilTypesGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiSoilTypesGetResponse200Normalizer::class,
        
        \Lychen\FloraApiSdk\Generated\Model\ApiSpeciesGetResponse200::class => \Lychen\FloraApiSdk\Generated\Normalizer\ApiSpeciesGetResponse200Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicCharacteristicPatchJsonMergePatchNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicCharacteristicPatchJsonMergePatchNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicCharacteristicPostNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicCharacteristicPostNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CharacteristicJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodPatchConsumptionMethodPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodPatchConsumptionMethodPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodPostConsumptionMethodPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ConsumptionMethodJsonldConsumptionMethodPostConsumptionMethodPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationPatchCultivationPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationPatchCultivationPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationPostCultivationPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\CultivationJsonldCultivationPostCultivationPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ErrorNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ErrorNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ErrorJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposureCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposureCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposureGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposureGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposurePatchExposurePatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposurePatchExposurePatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposurePostExposurePostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ExposureJsonldExposurePostExposurePostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyPatchFamilyPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyPatchFamilyPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyPostFamilyPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\FamilyJsonldFamilyPostFamilyPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypeCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypeCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypeGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypeGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypePatchLunarTypePatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypePatchLunarTypePatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypePostLunarTypePostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\LunarTypeJsonldLunarTypePostLunarTypePostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityPatchMaturityPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityPatchMaturityPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityPostMaturityPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\MaturityJsonldMaturityPostMaturityPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartPatchPartPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartPatchPartPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartPostPartPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PartJsonldPartPostPartPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantPatchPlantPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantPatchPlantPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantPostPlantPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantJsonldPlantPostPlantPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartPatchPlantPartPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartPatchPlantPartPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartPostPlantPartPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\PlantPartJsonldPlantPartPostPlantPartPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibrarySeedLibraryPatchJsonMergePatchNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibrarySeedLibraryPatchJsonMergePatchNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibrarySeedLibraryPostNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibrarySeedLibraryPostNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibraryJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SeedLibraryJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotSeedLotPatchJsonMergePatchNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotSeedLotPatchJsonMergePatchNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotSeedLotPostNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotSeedLotPostNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotWorkflowDefinitionJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotWorkflowDefinitionJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SeedLotJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypeCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypeCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypeGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypeGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypePatchSoilTypePatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypePatchSoilTypePatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypePostSoilTypePostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SoilTypeJsonldSoilTypePostSoilTypePostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesCollectionNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesCollectionNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesGetNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesGetNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesPatchSpeciesPatchOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesPatchSpeciesPatchOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesPostSpeciesPostOutputNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\SpeciesJsonldSpeciesPostSpeciesPostOutputNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\WorkflowTransitionJsonldNoidNormalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\WorkflowTransitionJsonldNoidNormalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiCharacteristicsGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiCharacteristicsGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiConsumptionMethodsGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiConsumptionMethodsGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiCultivationsGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiCultivationsGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiExposuresGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiExposuresGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiFamiliesGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiFamiliesGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiLunarTypesGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiLunarTypesGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiMaturitiesGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiMaturitiesGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiPartsGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiPartsGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiPlantsGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiPlantsGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiPlantPartsGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiPlantPartsGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiSeedLibrariesGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiSeedLibrariesGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiSeedLotsGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiSeedLotsGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiSoilTypesGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiSoilTypesGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Normalizer\ApiSpeciesGetResponse200Normalizer::class => new \Lychen\FloraApiSdk\Generated\Normalizer\ApiSpeciesGetResponse200Normalizer(),
            \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class => new \Lychen\FloraApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer(),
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