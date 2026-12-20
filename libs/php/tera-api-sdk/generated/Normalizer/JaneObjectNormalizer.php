<?php

namespace Lychen\TeraApiSdk\Generated\Normalizer;

use Lychen\TeraApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\TeraApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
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
        
        \Lychen\TeraApiSdk\Generated\Model\AddressAddressPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\AddressAddressPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\AddressAddressPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\AddressAddressPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\AddressJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\AddressJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ConstraintViolation::class => \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ConstraintViolationViolationsItem::class => \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ConstraintViolationJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ConstraintViolationJsonldViolationsItem::class => \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\Error::class => \Lychen\TeraApiSdk\Generated\Normalizer\ErrorNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ErrorJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\HydraCollectionBaseSchema::class => \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class => \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPagination::class => \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class => \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearchMappingItem::class => \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\HydraItemBaseSchema::class => \Lychen\TeraApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class => \Lychen\TeraApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandLandPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandLandPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandLandPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandLandPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandApiKeyLandApiKeyPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandApiKeyLandApiKeyPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandApiKeyJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandApiKeyJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandAreaLandAreaPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaLandAreaPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandAreaLandAreaPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaLandAreaPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandAreaJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterLandAreaParameterPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaParameterLandAreaParameterPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandAreaParameterJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaParameterJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingLandAreaSettingPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaSettingLandAreaSettingPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandAreaSettingJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaSettingJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanLandCultivationPlanPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanLandCultivationPlanPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanLandCultivationPlanPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanLandCultivationPlanPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandCultivationPlanJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseLandGreenhousePatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseLandGreenhousePatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseLandGreenhousePost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseLandGreenhousePostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseParameterJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseParameterJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandGreenhouseSettingJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseSettingJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryLandHarvestEntryPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryLandHarvestEntryPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryLandHarvestEntryPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandHarvestEntryJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberLandMemberPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberLandMemberPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationLandMemberInvitationEmailUnicityJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationEmailUnicityJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationLandMemberInvitationPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationLandMemberInvitationPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberInvitationJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberSettingLandMemberSettingPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberSettingLandMemberSettingPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandMemberSettingJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberSettingJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalLandProposalPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandProposalLandProposalPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalLandProposalPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandProposalJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestLandRequestPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandRequestLandRequestPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestLandRequestPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandRequestJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandRoleLandRolePatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleLandRolePatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandRoleLandRolePost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleLandRolePostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandRoleJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandSettingLandSettingPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandSettingLandSettingPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandSettingJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandSettingJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandTaskLandTaskPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskLandTaskPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandTaskLandTaskPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskLandTaskPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\LandTaskJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\PersonApiKeyPersonApiKeyPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\PersonApiKeyPersonApiKeyPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\PersonApiKeyJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\PersonApiKeyJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\PlantJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\PlantJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\SeedStockSeedStockPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockSeedStockPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\SeedStockSeedStockPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockSeedStockPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\SeedStockJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPatchJsonMergePatch::class => \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntrySeedStockEntryPatchJsonMergePatchNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\SeedStockEntrySeedStockEntryPost::class => \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntrySeedStockEntryPostNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\SeedStockEntryJsonld::class => \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntryJsonldNormalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiAddressesGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiAddressesGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandsGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandsGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandApiKeysGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandApiKeysGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandAreasGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandAreasGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandCultivationPlansGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandCultivationPlansGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandGreenhousesGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandGreenhousesGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandHarvestEntriesGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandHarvestEntriesGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandMembersGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMembersGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsByEmailGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsByEmailGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandProposalsGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandProposalsGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandProposalsPublicGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandProposalsPublicGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandRequestsGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRequestsGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandRequestsPublicGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRequestsPublicGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandRolesGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRolesGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiLandTasksGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandTasksGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiPersonApiKeysGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiPersonApiKeysGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiSeedStocksGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiSeedStocksGetResponse200Normalizer::class,
        
        \Lychen\TeraApiSdk\Generated\Model\ApiSeedStockEntriesGetResponse200::class => \Lychen\TeraApiSdk\Generated\Normalizer\ApiSeedStockEntriesGetResponse200Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Lychen\TeraApiSdk\Generated\Normalizer\AddressAddressPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\AddressAddressPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\AddressAddressPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\AddressAddressPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\AddressJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\AddressJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ErrorNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ErrorNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ErrorJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandLandPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandLandPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandLandPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandLandPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandApiKeyLandApiKeyPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandApiKeyLandApiKeyPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandApiKeyJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandApiKeyJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaLandAreaPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaLandAreaPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaLandAreaPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaLandAreaPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaParameterLandAreaParameterPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaParameterLandAreaParameterPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaParameterJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaParameterJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaSettingLandAreaSettingPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaSettingLandAreaSettingPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaSettingJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandAreaSettingJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanLandCultivationPlanPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanLandCultivationPlanPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanLandCultivationPlanPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanLandCultivationPlanPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandCultivationPlanJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseLandGreenhousePatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseLandGreenhousePatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseLandGreenhousePostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseLandGreenhousePostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseParameterJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseParameterJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseSettingJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandGreenhouseSettingJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryLandHarvestEntryPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryLandHarvestEntryPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryLandHarvestEntryPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryLandHarvestEntryPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandHarvestEntryJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberLandMemberPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberLandMemberPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationEmailUnicityJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationEmailUnicityJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationLandMemberInvitationPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberInvitationJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberSettingLandMemberSettingPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberSettingLandMemberSettingPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberSettingJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandMemberSettingJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalLandProposalPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalLandProposalPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalLandProposalPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalLandProposalPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandProposalJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestLandRequestPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestLandRequestPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestLandRequestPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestLandRequestPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandRequestJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleLandRolePatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleLandRolePatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleLandRolePostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleLandRolePostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandRoleJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandSettingLandSettingPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandSettingLandSettingPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandSettingJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandSettingJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskLandTaskPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskLandTaskPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskLandTaskPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskLandTaskPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\LandTaskJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\PersonApiKeyPersonApiKeyPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\PersonApiKeyPersonApiKeyPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\PersonApiKeyJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\PersonApiKeyJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\PlantJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\PlantJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockSeedStockPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockSeedStockPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockSeedStockPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockSeedStockPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntrySeedStockEntryPatchJsonMergePatchNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntrySeedStockEntryPatchJsonMergePatchNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntrySeedStockEntryPostNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntrySeedStockEntryPostNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntryJsonldNormalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\SeedStockEntryJsonldNormalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiAddressesGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiAddressesGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandsGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandsGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandApiKeysGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandApiKeysGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandAreasGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandAreasGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandCultivationPlansGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandCultivationPlansGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandGreenhousesGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandGreenhousesGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandHarvestEntriesGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandHarvestEntriesGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMembersGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMembersGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsByEmailGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsByEmailGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandMemberInvitationsCheckEmailUnicityGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandProposalsGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandProposalsGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandProposalsPublicGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandProposalsPublicGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRequestsGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRequestsGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRequestsPublicGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRequestsPublicGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRolesGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandRolesGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandTasksGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiLandTasksGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiPersonApiKeysGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiPersonApiKeysGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiSeedStocksGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiSeedStocksGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Normalizer\ApiSeedStockEntriesGetResponse200Normalizer::class => new \Lychen\TeraApiSdk\Generated\Normalizer\ApiSeedStockEntriesGetResponse200Normalizer(),
            \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class => new \Lychen\TeraApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer(),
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