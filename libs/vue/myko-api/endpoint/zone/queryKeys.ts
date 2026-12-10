import type { ApiZonesGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const zoneKeys = createResourceQueryKeys<ApiZonesGetCollectionData['query']>('myko', 'zone');
