import type { ApiHarvestsGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const harvestKeys = createResourceQueryKeys<ApiHarvestsGetCollectionData['query']>(
  'myko',
  'harvest',
);
