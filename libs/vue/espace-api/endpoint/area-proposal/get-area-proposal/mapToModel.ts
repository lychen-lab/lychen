import type { ApiAreaProposalsUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { oneOf, optional, required, toArray, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_STATE,
  COMPENSATION,
  SOIL_TYPE,
  SUN_EXPOSURE,
  type AreaProposal,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import { AREA_TYPE } from '@lychen/typescript-front-model-business/area/AreaType';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toPersonName } from '../../person';
import { type ReadyPhoto, toReadyPhoto } from '../../area-proposal-photo/toReadyPhoto';

/** The fields of the area proposal this endpoint always gives. */
export type Model = WithRequired<
  AreaProposal,
  'id' | 'title' | 'description' | 'activityCodes' | 'rules'
> & {
  /** Its ready photos, each with its URL. */
  photos: ReadyPhoto[];
};

/** The area proposal this endpoint returns, and Mercure pushes, as the front's model. */
export function mapToModel(data: ApiAreaProposalsUuidGetResponse): Model {
  return {
    id: required(data.uuid, 'area proposal uuid'),
    title: data.title ?? '',
    description: data.description ?? '',
    surfaceTotal: optional(data.surfaceTotal),
    surfaceToShare: optional(data.surfaceToShare),
    city: optional(data.city),
    altitude: optional(data.altitude),
    postalCode: optional(data.postalCode),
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
    // The API exposes its workflow's marking: the front only knows a state.
    state: oneOf(AREA_PROPOSAL_STATE, data.place),
    rejectionReason: optional(data.rejectionReason),
    activityCodes: data.activities ?? [],
    photos: toArray(data.photos, toReadyPhoto),
    proposer: toPersonName(data.proposerFirstName, data.proposerLastName),
    mine: optional(data.mine),
    createdAt: toDate(data.createdAt),
    archivedAt: toDate(data.archivedAt),
  };
}
