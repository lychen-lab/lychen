import type { ApiFungusSpeciesGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const fungusSpeciesKeys = createResourceQueryKeys<
  ApiFungusSpeciesGetCollectionData['query']
>('myko', 'fungus-species');
