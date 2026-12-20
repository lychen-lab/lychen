import type { ApiAreaProposalsUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { oneOf, optional, required, toArray, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_STATE,
  type AreaProposal,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toPersonName } from '../../person';
import { toReadyPhoto } from '../../area-proposal-photo/toReadyPhoto';

/** The fields of the area proposal this endpoint always gives. */
export type Model = WithRequired<AreaProposal, 'id' | 'title' | 'description' | 'activityCodes'>;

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
    // The API exposes its workflow's marking: the front only knows a state.
    state: oneOf(AREA_PROPOSAL_STATE, data.place),
    rejectionReason: optional(data.rejectionReason),
    activityCodes: data.activities ?? [],
    photos: toArray(data.photos, toReadyPhoto),
    proposer: toPersonName(data.proposerFirstName, data.proposerLastName),
    createdAt: toDate(data.createdAt),
    archivedAt: toDate(data.archivedAt),
  };
}
