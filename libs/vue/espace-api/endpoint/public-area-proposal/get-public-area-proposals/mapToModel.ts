import type { ApiPublicareaProposalsGetCollectionResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { toCollection } from '@lychen/typescript-api-mapping/mapping';
import { toPublicAreaProposal, type PublicAreaProposal } from '../toPublicAreaProposal';

/** The fields of each member of the page this endpoint always gives. */
export type Member = PublicAreaProposal;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiPublicareaProposalsGetCollectionResponse): Collection<Member> {
  return toCollection(data, toPublicAreaProposal);
}
