import type { ApiStrainsGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const strainKeys = createResourceQueryKeys<ApiStrainsGetCollectionData['query']>(
  'myko',
  'strain',
);
