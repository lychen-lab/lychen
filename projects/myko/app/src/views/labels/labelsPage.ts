import type { LocationQuery } from 'vue-router';

import {
  LABEL_SHEET_SIZE,
  type LabelSheetSize,
} from '@lychen/typescript-myko/labels/labelSheetLayout';

/** What the URL asks the labels for: the logs of a zone, or the ones picked in the list. */
export interface LabelsQuery {
  zone?: string;
  /** The uuids of the logs picked in the list (`?logs=<uuid>,<uuid>`). */
  logUuids?: string[];
  size: LabelSheetSize;
}

/** A missing, empty or repeated parameter is no choice; an unknown size is the standard one. */
export function readLabelsQuery(query: LocationQuery): LabelsQuery {
  const { zone, logs, size } = query;
  const logUuids = typeof logs === 'string' ? logs.split(',').filter(Boolean) : [];

  return {
    zone: typeof zone === 'string' && zone !== '' ? zone : undefined,
    logUuids: logUuids.length > 0 ? logUuids : undefined,
    size:
      Object.values(LABEL_SHEET_SIZE).find((known) => known === size) ?? LABEL_SHEET_SIZE.Standard,
  };
}

export function hasLabelsTarget(query: Pick<LabelsQuery, 'zone' | 'logUuids'>): boolean {
  return query.zone !== undefined || query.logUuids !== undefined;
}

type LabelLog = { uuid: string; label: string };

export type LabelsPageState =
  | { kind: 'no_origin' }
  | { kind: 'choose' }
  | { kind: 'empty' }
  | { kind: 'ready'; origin: string; logs: LabelLog[] };

/**
 * What the labels screen shows. Without an origin to write in the QR codes (a production build
 * without `VITE_MYKO_APP_URL`) there is nothing to print: no sheet, and the screen says why, as a
 * label printed with a wrong address is for good. The origin is never guessed here.
 */
export function labelsPageState(
  origin: string | undefined,
  query: Pick<LabelsQuery, 'zone' | 'logUuids'>,
  logs: readonly LabelLog[],
): LabelsPageState {
  if (origin === undefined) {
    return { kind: 'no_origin' };
  }

  if (!hasLabelsTarget(query)) {
    return { kind: 'choose' };
  }

  // The logs of the zone, or among them the picked ones: what the API no longer gives is left out.
  const uuids = query.logUuids;
  const printed = uuids ? logs.filter((log) => uuids.includes(log.uuid)) : [...logs];

  return printed.length === 0 ? { kind: 'empty' } : { kind: 'ready', origin, logs: printed };
}
