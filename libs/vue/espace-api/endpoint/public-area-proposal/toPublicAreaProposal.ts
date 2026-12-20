import type { PublicAreaProposalJsonld } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_STATE,
  type AreaProposal,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toReadyPhoto, type ReadyPhoto } from '../area-proposal-photo/toReadyPhoto';

/** A published proposal, as anyone reads it: never its proposer. */
export type PublicAreaProposal = WithRequired<
  AreaProposal,
  'id' | 'title' | 'description' | 'activityCodes' | 'state'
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
    // The public reads give the published ones only.
    state: AREA_PROPOSAL_STATE.Published,
    activityCodes: data.activities ?? [],
    photos: data.photo ? [toReadyPhoto(data.photo)] : [],
    createdAt: toDate(data.createdAt),
  };
}
