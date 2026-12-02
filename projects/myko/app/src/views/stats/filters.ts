import type { LocationQuery } from 'vue-router';

import { oneOf } from '@lychen/typescript-api-mapping/mapping';
import {
  HARVEST_STAT_GROUP_BY,
  type HarvestStatGroupBy,
} from '@lychen/typescript-front-model-business/mushroom/HarvestStat';
import { fromDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { HARVEST_PERIOD, type HarvestPeriod } from '@lychen/typescript-myko/harvest/harvestPeriod';

/** What the statistics are grouped by and the period they cover: all of it lives in the URL. */
export interface StatsFilters {
  groupBy: HarvestStatGroupBy;
  period: HarvestPeriod;
  /** The first and last days (`YYYY-MM-DD`) of a custom period. */
  from?: string;
  to?: string;
}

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
