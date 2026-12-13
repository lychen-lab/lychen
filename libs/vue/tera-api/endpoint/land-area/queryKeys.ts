import type { ApiLandAreasGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

// A list of areas is a land's: its filters stay undefined while the land is not known yet.
export const landAreaKeys = createResourceQueryKeys<
  ApiLandAreasGetCollectionData['query'] | undefined
>('tera', 'land-area');
