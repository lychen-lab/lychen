import type { AreaMatchJsonld } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { oneOf, optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_MATCH_ROLE,
  AREA_MATCH_STATE,
  type AreaMatch,
} from '@lychen/typescript-front-model-business/area/AreaMatch';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toPersonName } from '../person';

/** The fields of a contact every endpoint of the resource gives. */
export type AreaMatchModel = WithRequired<AreaMatch, 'id' | 'proposal' | 'introduction'>;

/** A contact as espace-api gives it, whichever its operation, as the front's model. */
export function toAreaMatch(data: AreaMatchJsonld): AreaMatchModel {
  return {
    id: required(data.uuid, 'area match uuid'),
    // The API exposes its workflow's marking: the front only knows a state.
    state: oneOf(AREA_MATCH_STATE, data.place),
    proposal: {
      id: required(data.proposalId, 'area match proposal id'),
      title: optional(data.proposalTitle),
      city: optional(data.proposalCity),
    },
    requestId: optional(data.requestId),
    introduction: data.introduction ?? '',
    requester: toPersonName(data.requesterFirstName, undefined),
    owner: toPersonName(data.ownerFirstName, undefined),
    myRole: oneOf(AREA_MATCH_ROLE, data.myRole),
    unreadMessages: optional(data.unreadMessages),
    lastMessage: optional(data.lastMessage),
    lastMessageAt: toDate(data.lastMessageAt),
    respondBy: toDate(data.respondBy),
    answeredAt: toDate(data.answeredAt),
    endedAt: toDate(data.endedAt),
    createdAt: toDate(data.createdAt),
  };
}
