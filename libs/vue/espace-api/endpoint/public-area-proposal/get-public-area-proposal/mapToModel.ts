import type { ApiPublicareaProposalsUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { toPublicAreaProposal, type PublicAreaProposal } from '../toPublicAreaProposal';

/** The fields of the proposal this endpoint always gives. */
export type Model = PublicAreaProposal;

/** The published proposal this endpoint returns, as the front's model. */
export function mapToModel(data: ApiPublicareaProposalsUuidGetResponse): Model {
  return toPublicAreaProposal(data);
}
