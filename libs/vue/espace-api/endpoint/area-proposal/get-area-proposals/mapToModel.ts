import type { ApiAreaProposalsGetCollectionResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toArray,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_STATE,
  type AreaProposal,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import { AREA_TYPE } from '@lychen/typescript-front-model-business/area/AreaType';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toPersonName } from '../../person';
import { type ReadyPhoto, toReadyPhoto } from '../../area-proposal-photo/toReadyPhoto';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<
  AreaProposal,
  'id' | 'title' | 'description' | 'activityCodes'
> & {
  /** Its ready photos, each with its URL. */
  photos: ReadyPhoto[];
};

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiAreaProposalsGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiAreaProposalsGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'area proposal uuid'),
    title: data.title ?? '',
    description: data.description ?? '',
    surfaceToShare: optional(data.surfaceToShare),
    city: optional(data.city),
    altitude: optional(data.altitude),
    postalCode: optional(data.postalCode),
    distance: optional(data.distance),
    areaType: oneOf(AREA_TYPE, data.areaType),
    // The API exposes its workflow's marking: the front only knows a state.
    state: oneOf(AREA_PROPOSAL_STATE, data.place),
    activityCodes: data.activities ?? [],
    photos: toArray(data.photos, toReadyPhoto),
    proposer: toPersonName(data.proposerFirstName, data.proposerLastName),
    createdAt: toDate(data.createdAt),
  };
}
