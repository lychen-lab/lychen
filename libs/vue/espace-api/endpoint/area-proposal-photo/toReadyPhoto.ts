import type { PhotoJsonld } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { required } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_PHOTO_STATE,
  type AreaProposalPhoto,
} from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** A ready photo, as an area proposal's `photos` give it. */
export type ReadyPhoto = WithRequired<AreaProposalPhoto, 'id' | 'url' | 'state'>;

/** One of an area proposal's `photos`, which are all ready, as the front's model. */
export function toReadyPhoto(data: PhotoJsonld): ReadyPhoto {
  return {
    id: required(data.id, 'area proposal photo id'),
    url: required(data.url, 'area proposal photo url'),
    state: AREA_PROPOSAL_PHOTO_STATE.Ready,
  };
}
