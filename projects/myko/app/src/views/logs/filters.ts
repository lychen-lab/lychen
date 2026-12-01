import type { LocationQuery } from 'vue-router';

/**
 * What narrows the list of logs, named as the API names its filters (`GET /api/mushroom_logs`),
 * so that the URL carries them as they are.
 */
export interface LogFilters {
  /** Part of the label. */
  label?: string;
  zone?: string;
  state?: string;
  woodSpecies?: string;
  /** The species of the fungus of the log's strain. */
  'inoculation.strain.fungusSpecies'?: string;
}

export type LogFilterKey = keyof LogFilters;

/** The filters the sheet holds: every one but the search by label, which has its own field. */
export const SHEET_FILTER_KEYS = [
  'zone',
  'state',
  'woodSpecies',
  'inoculation.strain.fungusSpecies',
] as const satisfies readonly LogFilterKey[];

export const LOG_FILTER_KEYS = ['label', ...SHEET_FILTER_KEYS] as const;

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
