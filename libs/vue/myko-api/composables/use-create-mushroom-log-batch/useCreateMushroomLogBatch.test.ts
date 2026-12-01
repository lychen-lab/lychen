import { INOCULATION_METHOD } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import type { MushroomLogBatchInput } from '@lychen/typescript-front-model-business/mushroom/MushroomLogBatchInput';
import type { BulkProgress } from '@lychen/typescript-myko/bulk/runBulk';
import type {
  ApiInoculationsPostData,
  ApiMushroomLogsPostData,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { QueryClient, QueryObserver, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope, watch } from 'vue';
import { mushroomLogKeys } from '../../endpoint/mushroom-log/queryKeys';
import { useCreateMushroomLogBatch } from './useCreateMushroomLogBatch';

const api = vi.hoisted(() => ({ apiMushroomLogsPost: vi.fn(), apiInoculationsPost: vi.fn() }));
vi.mock('../../client/useMykoApi', () => ({ useMykoApi: () => ({ api }) }));

const batch: MushroomLogBatchInput = {
  prefix: 'B-',
  startNumber: 9,
  count: 3,
  digits: 3,
  zone: { id: 'zone' },
  woodSpecies: { id: 'oak' },
};
const inoculation = {
  strain: { id: 'strain' },
  inoculatedAt: new Date(2026, 2, 12),
  method: INOCULATION_METHOD.Dowels,
};

/** What the API was asked to write, in order. */
let requests: unknown[];
/** What it refuses: the label of a log, or the id of the log to inoculate. */
let refused: Record<string, Error>;

function answer<Body extends object>(body: Body, key: string, created: object) {
  requests.push(body);
  return refused[key] ? Promise.reject(refused[key]) : Promise.resolve({ data: created });
}

function setup() {
  const queryClient = new QueryClient();
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const scope = effectScope();
  const { mutation, progress } = app.runWithContext(() =>
    scope.run(() => useCreateMushroomLogBatch()),
  )!;

  return { queryClient, mutation, progress };
}

beforeEach(() => {
  requests = [];
  refused = {};
  api.apiMushroomLogsPost.mockImplementation(({ body }: ApiMushroomLogsPostData) =>
    answer(body, body.label, {
      ...body,
      uuid: `id of ${body.label}`,
      totalHarvestedGrams: 0,
      harvestCount: 0,
    }),
  );
  api.apiInoculationsPost.mockImplementation(({ body }: ApiInoculationsPostData) =>
    answer(body, body.mushroomLog, { ...body, uuid: `inoculation of ${body.mushroomLog}` }),
  );
});

describe('useCreateMushroomLogBatch', () => {
  it('creates the logs in order, in the zone and wood of the batch', async () => {
    const results = await setup().mutation.mutateAsync(batch);

    expect(requests).toEqual([
      { label: 'B-009', zone: 'zone', woodSpecies: 'oak' },
      { label: 'B-010', zone: 'zone', woodSpecies: 'oak' },
      { label: 'B-011', zone: 'zone', woodSpecies: 'oak' },
    ]);
    expect(results.map(({ item, status }) => [item.label, status])).toEqual([
      ['B-009', 'succeeded'],
      ['B-010', 'succeeded'],
      ['B-011', 'succeeded'],
    ]);
  });

  it('inoculates each log once it is created, before the next one', async () => {
    await setup().mutation.mutateAsync({ ...batch, count: 2, inoculation });

    const sent = { strain: 'strain', inoculatedAt: '2026-03-12', method: 'dowels' };
    expect(requests).toEqual([
      { label: 'B-009', zone: 'zone', woodSpecies: 'oak' },
      { mushroomLog: 'id of B-009', ...sent },
      { label: 'B-010', zone: 'zone', woodSpecies: 'oak' },
      { mushroomLog: 'id of B-010', ...sent },
    ]);
  });

  it('carries on after an error, and tells a log not created from one not inoculated', async () => {
    const taken = new Error('422: label already used');
    const notInoculated = new Error('422: strain');
    refused = { 'B-009': taken, 'id of B-010': notInoculated };

    const results = await setup().mutation.mutateAsync({ ...batch, inoculation });

    expect(results).toEqual([
      { item: { label: 'B-009' }, status: 'failed', error: taken },
      {
        item: { label: 'B-010', mushroomLogId: 'id of B-010' },
        status: 'failed',
        error: notInoculated,
      },
      { item: { label: 'B-011', mushroomLogId: 'id of B-011' }, status: 'succeeded' },
    ]);
    // The log that was not created is not inoculated: 3 logs and 2 inoculations.
    expect(requests).toHaveLength(5);
  });

  it('reports its progress as it goes', async () => {
    refused = { 'B-010': new Error('refused') };
    const { mutation, progress } = setup();
    const reports: (BulkProgress | undefined)[] = [];
    watch(progress, (current) => reports.push(current), { immediate: true, flush: 'sync' });

    await mutation.mutateAsync(batch);

    expect(reports).toEqual([
      undefined,
      { total: 3, done: 0, succeeded: 0, failed: 0 },
      { total: 3, done: 1, succeeded: 1, failed: 0 },
      { total: 3, done: 2, succeeded: 1, failed: 1 },
      { total: 3, done: 3, succeeded: 2, failed: 1 },
    ]);
  });

  it('refetches the lists once, when the whole batch is done', async () => {
    const { queryClient, mutation } = setup();
    const requestsAtFetch: number[] = [];
    const list = new QueryObserver(queryClient, {
      queryKey: mushroomLogKeys.list({}),
      queryFn: () => requestsAtFetch.push(requests.length),
    });
    list.subscribe(() => {});
    await vi.waitFor(() => expect(requestsAtFetch).toEqual([0]));

    await mutation.mutateAsync({ ...batch, inoculation });

    expect(requestsAtFetch).toEqual([0, 6]);
    list.destroy();
  });
});
