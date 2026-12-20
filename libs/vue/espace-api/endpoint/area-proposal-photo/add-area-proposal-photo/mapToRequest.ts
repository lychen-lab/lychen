import type { ApiAreaProposalsUuidphotosPostData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { AreaProposalPhotoAddInput } from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';

/** The photo about to be uploaded, as `POST /api/area_proposals/{uuid}/photos` takes it. */
export function mapToRequest(
  proposalId: string,
  input: AreaProposalPhotoAddInput,
): Omit<ApiAreaProposalsUuidphotosPostData, 'url'> {
  return {
    path: { uuid: proposalId },
    body: { contentType: input.contentType, size: input.size },
  };
}
