<?php

namespace Lychen\EspaceApiSdk\Generated\Normalizer;

use Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\CheckArray;
use Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\ValidatorTrait;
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
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityCollectionJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityCollectionJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPatchJsonMergePatch::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityPatchJsonMergePatchNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaActivityAreaActivityPost::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityPostNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaActivityJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessageJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchMessageJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchMessagePost::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchMessagePostNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaMatchAreaMatchPost::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchPostNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaMatchCountsJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchCountsJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaMatchJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaMatchMessageJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchMessageJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPatchJsonMergePatch::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPatchJsonMergePatchNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPhotoJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPhotoPost::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPhotoPostNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalPost::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPostNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalAreaProposalRejectJsonMergePatch::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalRejectJsonMergePatchNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalCountsJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalCountsJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalWorkflowDiagramJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalWorkflowDiagramJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalPhotoAreaProposalPhotoMoveJsonMergePatch::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalPhotoAreaProposalPhotoMoveJsonMergePatchNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaProposalPhotoJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalPhotoJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPatchJsonMergePatch::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestPatchJsonMergePatchNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestPost::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestPostNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaRequestAreaRequestRejectJsonMergePatch::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestRejectJsonMergePatchNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaRequestCountsJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestCountsJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaRequestWorkflowDiagramJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestWorkflowDiagramJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\AreaRequestJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationViolationsItem::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationJsonldViolationsItem::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\Error::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ErrorNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchema::class => \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaView::class => \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPagination::class => \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearch::class => \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\HydraCollectionBaseSchemaNoPaginationSearchMappingItem::class => \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\HydraItemBaseSchema::class => \Lychen\EspaceApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\HydraItemBaseSchemaContextOneOf1::class => \Lychen\EspaceApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\MercureSubscriptionJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\MercureSubscriptionJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\PhotoJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\PhotoJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\PhotoJsonldNoid::class => \Lychen\EspaceApiSdk\Generated\Normalizer\PhotoJsonldNoidNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\PublicAreaProposalJsonld::class => \Lychen\EspaceApiSdk\Generated\Normalizer\PublicAreaProposalJsonldNormalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ApiAreaActivitiesGetResponse200::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaActivitiesGetResponse200Normalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ApiAreaMatchesGetResponse200::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaMatchesGetResponse200Normalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ApiAreaMatchMessagesGetResponse200::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaMatchMessagesGetResponse200Normalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ApiAreaProposalsGetResponse200::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaProposalsGetResponse200Normalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ApiAreaRequestsGetResponse200::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaRequestsGetResponse200Normalizer::class,
        
        \Lychen\EspaceApiSdk\Generated\Model\ApiPublicAreaProposalsGetResponse200::class => \Lychen\EspaceApiSdk\Generated\Normalizer\ApiPublicAreaProposalsGetResponse200Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityCollectionJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityCollectionJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityPatchJsonMergePatchNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityPatchJsonMergePatchNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityPostNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityAreaActivityPostNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaActivityJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchMessageJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchMessageJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchMessagePostNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchMessagePostNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchPostNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchAreaMatchPostNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchCountsJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchCountsJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchMessageJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaMatchMessageJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPatchJsonMergePatchNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPatchJsonMergePatchNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPhotoJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPhotoJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPhotoPostNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPhotoPostNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPostNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalPostNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalRejectJsonMergePatchNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalAreaProposalRejectJsonMergePatchNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalCountsJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalCountsJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalWorkflowDiagramJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalWorkflowDiagramJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalPhotoAreaProposalPhotoMoveJsonMergePatchNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalPhotoAreaProposalPhotoMoveJsonMergePatchNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalPhotoJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaProposalPhotoJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestPatchJsonMergePatchNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestPatchJsonMergePatchNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestPostNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestPostNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestRejectJsonMergePatchNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestAreaRequestRejectJsonMergePatchNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestCountsJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestCountsJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestWorkflowDiagramJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestWorkflowDiagramJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\AreaRequestJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationViolationsItemNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ConstraintViolationJsonldViolationsItemNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ErrorNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ErrorNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ErrorJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ErrorJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaViewNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\HydraCollectionBaseSchemaNoPaginationSearchMappingItemNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\HydraItemBaseSchemaNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\HydraItemBaseSchemaContextOneOf1Normalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\MercureSubscriptionJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\MercureSubscriptionJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\PhotoJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\PhotoJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\PhotoJsonldNoidNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\PhotoJsonldNoidNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\PublicAreaProposalJsonldNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\PublicAreaProposalJsonldNormalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaActivitiesGetResponse200Normalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaActivitiesGetResponse200Normalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaMatchesGetResponse200Normalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaMatchesGetResponse200Normalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaMatchMessagesGetResponse200Normalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaMatchMessagesGetResponse200Normalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaProposalsGetResponse200Normalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaProposalsGetResponse200Normalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaRequestsGetResponse200Normalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ApiAreaRequestsGetResponse200Normalizer(),
            \Lychen\EspaceApiSdk\Generated\Normalizer\ApiPublicAreaProposalsGetResponse200Normalizer::class => new \Lychen\EspaceApiSdk\Generated\Normalizer\ApiPublicAreaProposalsGetResponse200Normalizer(),
            \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer::class => new \Lychen\EspaceApiSdk\Generated\Runtime\Normalizer\ReferenceNormalizer(),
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