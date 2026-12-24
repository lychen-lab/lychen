import { describe, expect, it } from 'vitest';

import { LABEL_SHEET_SIZE } from '@lychen/typescript-myko/labels/labelSheetLayout';

import { labelsPageState, readLabelsQuery } from './labelsPage';

const LOGS = [
  { uuid: 'a', label: 'B-001' },
  { uuid: 'b', label: 'B-002' },
  { uuid: 'c', label: 'B-003' },
];

describe('readLabelsQuery', () => {
  it('reads a zone, the picked logs and the size', () => {
    expect(readLabelsQuery({ zone: 'z1', logs: 'a,b', size: 'compact' })).toEqual({
      zone: 'z1',
      logUuids: ['a', 'b'],
      size: LABEL_SHEET_SIZE.Compact,
    });
  });

  it.each([
    [{}],
    [{ zone: '', logs: '', size: 'huge' }],
    [{ zone: ['z1', 'z2'], logs: [], size: ['compact'] }],
  ])('takes a missing, empty or unknown value for no choice: %j', (query) => {
    expect(readLabelsQuery(query)).toEqual({
      zone: undefined,
      logUuids: undefined,
      size: LABEL_SHEET_SIZE.Standard,
    });
  });
});

describe('labelsPageState', () => {
  const ORIGIN = 'https://myko.example';

  it('refuses to print without an origin, even when logs are asked for', () => {
    expect(labelsPageState(undefined, { zone: 'z1' }, LOGS)).toEqual({ kind: 'no_origin' });
    expect(labelsPageState(undefined, { logUuids: ['a'] }, LOGS)).toEqual({ kind: 'no_origin' });
  });

  it('asks to choose a zone or logs when none is asked for', () => {
    expect(labelsPageState(ORIGIN, {}, LOGS)).toEqual({ kind: 'choose' });
  });

  it('prints every log of a zone, in order', () => {
    expect(labelsPageState(ORIGIN, { zone: 'z1' }, LOGS)).toEqual({
      kind: 'ready',
      origin: ORIGIN,
      logs: LOGS,
    });
  });

  it('prints the picked logs only, leaving out the ones the API does not give', () => {
    expect(labelsPageState(ORIGIN, { logUuids: ['c', 'gone', 'a'] }, LOGS)).toEqual({
      kind: 'ready',
      origin: ORIGIN,
      logs: [LOGS[0], LOGS[2]],
    });
  });

  it('is empty when a zone has no log, or none of the picked ones is left', () => {
    expect(labelsPageState(ORIGIN, { zone: 'z1' }, [])).toEqual({ kind: 'empty' });
    expect(labelsPageState(ORIGIN, { logUuids: ['gone'] }, LOGS)).toEqual({ kind: 'empty' });
  });
});
