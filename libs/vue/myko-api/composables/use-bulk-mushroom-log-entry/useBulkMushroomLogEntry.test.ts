import { INOCULATION_METHOD } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { journalEntryKeys } from '../../endpoint/journal-entry/queryKeys';
import { mushroomLogKeys } from '../../endpoint/mushroom-log/queryKeys';
import { useBulkMushroomLogEntry } from './useBulkMushroomLogEntry';

const api = vi.hoisted(() => ({ apiJournalEntriesPost: vi.fn(), apiInoculationsPost: vi.fn() }));
vi.mock('../../client/useMykoApi', () => ({ useMykoApi: () => ({ api }) }));

const logs = [
  { id: 'log-9', label: 'B-009' },
  { id: 'log-10', label: 'B-010' },
  { id: 'log-11', label: 'B-011' },
];

function setup() {
  const queryClient = new QueryClient();
  const invalidate = vi.spyOn(queryClient, 'invalidateQueries');
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const bulk = app.runWithContext(() => effectScope().run(() => useBulkMushroomLogEntry()))!;

  return { ...bulk, invalidate };
}

/** The logs the API was asked to write on, in order. */
let written: string[];
/** The logs it refuses. */
let refused: string[];

function answer(body: { mushroomLog: string }, created: object) {
  written.push(body.mushroomLog);
  return refused.includes(body.mushroomLog)
    ? Promise.reject(new Error('refused'))
    : Promise.resolve({ data: { ...body, uuid: `of ${body.mushroomLog}`, ...created } });
}

beforeEach(() => {
  written = [];
  refused = [];
  api.apiJournalEntriesPost.mockImplementation(({ body }) =>
    answer(body, { occurredAt: '2026-05-02T07:30:00+00:00' }),
  );
  api.apiInoculationsPost.mockImplementation(({ body }) => answer(body, {}));
});

describe('useBulkMushroomLogEntry', () => {
  it('writes the same journal entry on every log, one after the other', async () => {
    const { journalEntry } = setup();

    const results = await journalEntry.mutateAsync({ logs, input: { kind: 'soaking' } });

    expect(written).toEqual(['log-9', 'log-10', 'log-11']);
    expect(api.apiJournalEntriesPost.mock.calls.map(([{ body }]) => body.kind)).toEqual([
      'soaking',
      'soaking',
      'soaking',
    ]);
    expect(results.map(({ item, status }) => [item.label, status])).toEqual([
      ['B-009', 'succeeded'],
      ['B-010', 'succeeded'],
      ['B-011', 'succeeded'],
    ]);
  });

  it('carries on past a log the API refuses, and says which one failed', async () => {
    const { inoculation, progress } = setup();
    refused = ['log-10'];

    const results = await inoculation.mutateAsync({
      logs,
      input: {
        strain: { id: 'strain' },
        inoculatedAt: new Date(2026, 2, 12),
        method: INOCULATION_METHOD.Dowels,
      },
    });

    expect(written).toEqual(['log-9', 'log-10', 'log-11']);
    expect(results.map(({ item, status }) => [item.label, status])).toEqual([
      ['B-009', 'succeeded'],
      ['B-010', 'failed'],
      ['B-011', 'succeeded'],
    ]);
    expect(progress.value).toEqual({ total: 3, done: 3, succeeded: 2, failed: 1 });
  });

  it('refetches once for the whole entry, not once per log', async () => {
    const { journalEntry, invalidate } = setup();

    await journalEntry.mutateAsync({ logs, input: { kind: 'watering' } });

    expect(
      invalidate.mock.calls.map(([filters]) => (filters as { queryKey: unknown }).queryKey),
    ).toEqual([mushroomLogKeys.lists(), mushroomLogKeys.details(), journalEntryKeys.lists()]);
  });
});
