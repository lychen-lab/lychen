import type { ApiAreaProposalPhotosUuidconfirmPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { oneOf, optional, required } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_PHOTO_CONTENT_TYPE,
  AREA_PROPOSAL_PHOTO_STATE,
  type AreaProposalPhoto,
} from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the photo this endpoint always gives. */
export type Model = WithRequired<AreaProposalPhoto, 'id'>;

/** The photo once its file is checked, ready, as the front's model. */
export function mapToModel(data: ApiAreaProposalPhotosUuidconfirmPatchResponse): Model {
  return {
    id: required(data.uuid, 'area proposal photo uuid'),
    state: oneOf(AREA_PROPOSAL_PHOTO_STATE, data.status),
    contentType: oneOf(AREA_PROPOSAL_PHOTO_CONTENT_TYPE, data.contentType),
    size: optional(data.size),
    position: optional(data.position),
    url: optional(data.url),
    uploadUrl: optional(data.uploadUrl),
  };
}
