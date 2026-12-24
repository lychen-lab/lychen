import type {
  ApiAreaProposalsGetCollectionData,
  ApiAreaProposalsplaceCountsGetData,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

const keys = createResourceQueryKeys<ApiAreaProposalsGetCollectionData['query']>(
  'espace',
  'area-proposal',
);

export const areaProposalKeys = {
  ...keys,
  /**
   * The counts by state of the lists these filters select. Under `lists()`, so that whatever
   * refetches the lists (a mutation's upkeep, a live list) refetches them too.
   */
  stateCounts: (filters: ApiAreaProposalsplaceCountsGetData['query']) =>
    [...keys.lists(), 'state-counts', filters] as const,
};
