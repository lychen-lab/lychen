import type { LocationQuery } from 'vue-router';

import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { HARVEST_STAT_GROUP_BY } from '@lychen/vue-business-myko-core/harvest-stat/immutable/harvestStatGroupBy';
import { fromDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { HARVEST_PERIOD, type HarvestPeriod } from '@lychen/typescript-myko/harvest/harvestPeriod';
import type { HarvestStatFilters } from '@lychen/vue-business-myko-api/endpoints/harvest-stat/get-harvest-stats';

/**
 * What the statistics are grouped by and the period they cover: all of it lives in the URL.
 * `from` and `to` are the first and last days (`YYYY-MM-DD`) of a custom period. The SDK's own
 * query type checks the names the API takes.
 */
export type StatsFilters = Pick<HarvestStatFilters, 'groupBy' | 'from' | 'to'> & {
  period: HarvestPeriod;
};

function text(value: LocationQuery[string] | undefined): string | undefined {
  return typeof value === 'string' ? value : undefined;
}

function day(value: LocationQuery[string] | undefined): string | undefined {
  const found = text(value);
  return found && fromDayInputValue(found) ? found : undefined;
}

/**
 * The filters in a URL's query. What is missing or makes no sense (an unknown grouping, a
 * repeated parameter, a day that does not exist) gives the default: by strain, this season.
 */
export function readStatsFilters(query: LocationQuery): StatsFilters {
  return {
    groupBy: oneOf(HARVEST_STAT_GROUP_BY, text(query.groupBy)) ?? HARVEST_STAT_GROUP_BY.Strain,
    period: oneOf(HARVEST_PERIOD, text(query.period)) ?? HARVEST_PERIOD.Season,
    from: day(query.from),
    to: day(query.to),
  };
}
