import type { LocationQuery } from 'vue-router';

import type { MushroomLogFilters } from '@lychen/vue-business-myko-api/endpoints/mushroom-log/get-mushroom-logs';

/**
 * What narrows the list of logs, named as the API names its filters (`GET /api/mushroom_logs`),
 * so that the URL carries them as they are. The SDK's own query type checks the names.
 */
export type LogFilters = Pick<
  NonNullable<MushroomLogFilters>,
  'label' | 'zone' | 'state' | 'woodSpecies' | 'inoculation.strain.fungusSpecies'
>;

export type LogFilterKey = keyof LogFilters;

/** The filters the sheet holds: every one but the search by label, which has its own field. */
export const SHEET_FILTER_KEYS = [
  'zone',
  'state',
  'woodSpecies',
  'inoculation.strain.fungusSpecies',
] as const satisfies readonly LogFilterKey[];

const LOG_FILTER_KEYS = ['label', ...SHEET_FILTER_KEYS] as const;

/** The filters in a URL's query: a missing, empty or repeated parameter is no filter. */
export function readLogFilters(query: LocationQuery): LogFilters {
  const filters: LogFilters = {};
  for (const key of LOG_FILTER_KEYS) {
    const value = query[key];
    if (typeof value === 'string' && value !== '') {
      filters[key] = value;
    }
  }
  return filters;
}
