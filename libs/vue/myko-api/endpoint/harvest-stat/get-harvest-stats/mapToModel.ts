import type { ApiHarvestStatsGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { optional, required, toArray } from '@lychen/typescript-api-mapping/mapping';
import type { HarvestStat } from '@lychen/typescript-front-model-business/mushroom/HarvestStat';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/**
 * The fields of each group this endpoint always gives. `id` and `label` are missing for the group
 * of the harvests with no strain or no wood species.
 */
export type Member = WithRequired<HarvestStat, 'totalGrams' | 'harvestCount'>;

/** The groups this endpoint returns, in the order the API gives them, as the front's model. */
export function mapToModel(data: ApiHarvestStatsGetCollectionResponse): Member[] {
  return toArray(data.member, (item) => ({
    id: optional(item.key),
    label: optional(item.label),
    totalGrams: required(item.totalGrams, 'harvest stat total'),
    harvestCount: required(item.harvestCount, 'harvest stat count'),
  }));
}
