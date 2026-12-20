import type { ApiAreaProposalsUuidphotosPostResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { oneOf, optional, required } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_PHOTO_CONTENT_TYPE,
  AREA_PROPOSAL_PHOTO_STATE,
  type AreaProposalPhoto,
} from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the photo this endpoint always gives. */
export type Model = WithRequired<AreaProposalPhoto, 'id' | 'uploadUrl'>;

/** The photo just added, pending, with the URL to upload its file to, as the front's model. */
export function mapToModel(data: ApiAreaProposalsUuidphotosPostResponse): Model {
  return {
    id: required(data.uuid, 'area proposal photo uuid'),
    state: oneOf(AREA_PROPOSAL_PHOTO_STATE, data.status),
    contentType: oneOf(AREA_PROPOSAL_PHOTO_CONTENT_TYPE, data.contentType),
    size: optional(data.size),
    position: optional(data.position),
    url: optional(data.url),
    uploadUrl: required(data.uploadUrl, 'area proposal photo upload url'),
  };
}
