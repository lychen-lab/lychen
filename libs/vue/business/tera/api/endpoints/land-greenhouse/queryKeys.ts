import type { ApiLandGreenhousesGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

// A list of greenhouses is a land's: its filters stay undefined while the land is not known yet.
export const landGreenhouseKeys = createResourceQueryKeys<
  ApiLandGreenhousesGetCollectionData['query'] | undefined
>('tera', 'land-greenhouse');
