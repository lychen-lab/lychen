import type { ApiHarvestStatsGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const harvestStatKeys = createResourceQueryKeys<ApiHarvestStatsGetCollectionData['query']>(
  'myko',
  'harvest-stat',
);
