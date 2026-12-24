import type { ApiInoculationsGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const inoculationKeys = createResourceQueryKeys<ApiInoculationsGetCollectionData['query']>(
  'myko',
  'inoculation',
);
