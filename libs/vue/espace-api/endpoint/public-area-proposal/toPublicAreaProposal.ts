import type { PublicAreaProposalJsonld } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { oneOf, optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_STATE,
  COMPENSATION,
  SOIL_TYPE,
  SUN_EXPOSURE,
  type AreaProposal,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import { AREA_TYPE } from '@lychen/typescript-front-model-business/area/AreaType';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toReadyPhoto, type ReadyPhoto } from '../area-proposal-photo/toReadyPhoto';

/** A published proposal, as anyone reads it: never its proposer. */
export type PublicAreaProposal = WithRequired<
  AreaProposal,
  'id' | 'title' | 'description' | 'activityCodes' | 'state' | 'rules'
> & { photos: ReadyPhoto[] };

/**
 * A proposal of the public reads as the front's model: published, its first photo its only one.
 */
export function toPublicAreaProposal(data: PublicAreaProposalJsonld): PublicAreaProposal {
  return {
    id: required(data.uuid, 'public area proposal uuid'),
    title: data.title ?? '',
    description: data.description ?? '',
    surfaceToShare: optional(data.surfaceToShare),
    city: optional(data.city),
    postalCode: optional(data.postalCode),
    // Rounded by the API to two decimals, about a kilometre.
    latitude: optional(data.latitude),
    longitude: optional(data.longitude),
    distance: optional(data.distance),
    areaType: oneOf(AREA_TYPE, data.areaType),
    waterAccess: optional(data.waterAccess),
    toolsAvailable: optional(data.toolsAvailable),
    storageAvailable: optional(data.storageAvailable),
    accessibleForReducedMobility: optional(data.accessibleForReducedMobility),
    sunExposure: oneOf(SUN_EXPOSURE, data.sunExposure),
    soilType: oneOf(SOIL_TYPE, data.soilType),
    rules: data.rules ?? [],
    compensation: oneOf(COMPENSATION, data.compensation),
    availableFrom: optional(data.availableFrom),
    availableUntil: optional(data.availableUntil),
    // The public reads give the published ones only.
    state: AREA_PROPOSAL_STATE.Published,
    activityCodes: data.activities ?? [],
    photos: data.photo ? [toReadyPhoto(data.photo)] : [],
    createdAt: toDate(data.createdAt),
  };
}
