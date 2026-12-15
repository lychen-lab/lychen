import type { ApiAreaProposalsUuidrejectPatchData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { AreaProposalRejectInput } from '@lychen/typescript-front-model-business/area/AreaProposal';

export interface RejectAreaProposalVariables {
  id: string;
  input: AreaProposalRejectInput;
}

/** The request, from the front's input: the reason moderation gives the owner. */
export function mapToRequest({
  id,
  input,
}: RejectAreaProposalVariables): Omit<ApiAreaProposalsUuidrejectPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: { rejectionReason: input.rejectionReason },
  };
}
