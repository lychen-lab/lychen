import type { ApiAreaRequestsplaceCountsGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { required } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_REQUEST_STATE,
  type AreaRequestState,
} from '@lychen/typescript-front-model-business/area/AreaRequest';
import type { AreaRequestStateCounts } from '@lychen/typescript-front-model-business/area/AreaRequestStateCounts';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the counts this endpoint always gives. */
export type Model = WithRequired<AreaRequestStateCounts, 'byState' | 'total'>;

/**
 * The counts this endpoint returns, as the front's model. The API counts its workflow's places,
 * only those a request stands in: the front knows a state, and gives the others 0.
 */
export function mapToModel(data: ApiAreaRequestsplaceCountsGetResponse): Model {
  const counts = data.counts ?? {};

  return {
    byState: {
      [AREA_REQUEST_STATE.Draft]: countOf(counts, AREA_REQUEST_STATE.Draft),
      [AREA_REQUEST_STATE.PendingValidation]: countOf(counts, AREA_REQUEST_STATE.PendingValidation),
      [AREA_REQUEST_STATE.Active]: countOf(counts, AREA_REQUEST_STATE.Active),
      [AREA_REQUEST_STATE.Archived]: countOf(counts, AREA_REQUEST_STATE.Archived),
    },
    total: required(data.total, 'area request counts total'),
  };
}

function countOf(counts: Readonly<Record<string, number>>, state: AreaRequestState): number {
  return counts[state] ?? 0;
}
