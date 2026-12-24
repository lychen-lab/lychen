import type { ApiWoodSpeciesGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const woodSpeciesKeys = createResourceQueryKeys<ApiWoodSpeciesGetCollectionData['query']>(
  'myko',
  'wood-species',
);
