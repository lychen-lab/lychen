import type { ApiMushroomLogsGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const mushroomLogKeys = createResourceQueryKeys<ApiMushroomLogsGetCollectionData['query']>(
  'myko',
  'mushroom-log',
);
