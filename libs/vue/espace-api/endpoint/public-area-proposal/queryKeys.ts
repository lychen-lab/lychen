import type { ApiPublicareaProposalsGetCollectionData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

/** Apart from `area-proposal`'s: the same proposals, but the published ones only, as anyone reads them. */
export const publicAreaProposalKeys = createResourceQueryKeys<
  ApiPublicareaProposalsGetCollectionData['query']
>('espace', 'public-area-proposal');
