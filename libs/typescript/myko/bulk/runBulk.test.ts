import { describe, expect, it } from 'vitest';

import { BULK_ITEM_STATUS, bulkProgress, runBulk, type BulkProgress } from './runBulk';

describe('runBulk', () => {
  it('marks a rejected or throwing task as failed, with its error, and carries on with the others', async () => {
    const refused = new Error('422');
    const crashed = new Error('boom');

    const results = await runBulk(['a', 'b', 'c', 'd'], (label) => {
      if (label === 'b') {
        return Promise.reject(refused);
      }
      if (label === 'c') {
        throw crashed;
      }

      return Promise.resolve();
    });

    expect(results).toEqual([
      { item: 'a', status: BULK_ITEM_STATUS.Succeeded },
      { item: 'b', status: BULK_ITEM_STATUS.Failed, error: refused },
      { item: 'c', status: BULK_ITEM_STATUS.Failed, error: crashed },
      { item: 'd', status: BULK_ITEM_STATUS.Succeeded },
    ]);
  });

  it('reports the progress at the start and after each item', async () => {
    const reports: BulkProgress[] = [];

    await runBulk(
      [1, 2, 3],
      async (value) => {
        if (value === 2) {
          throw new Error('refused');
        }
      },
      (progress) => reports.push(progress),
    );

    expect(reports).toEqual([
      { total: 3, done: 0, succeeded: 0, failed: 0 },
      { total: 3, done: 1, succeeded: 1, failed: 0 },
      { total: 3, done: 2, succeeded: 1, failed: 1 },
      { total: 3, done: 3, succeeded: 2, failed: 1 },
    ]);
  });

  it('gives an empty result for no items', async () => {
    expect(await runBulk([], () => undefined)).toEqual([]);
  });
});

describe('bulkProgress', () => {
  it('counts what is over, and what succeeded or failed', () => {
    expect(
      bulkProgress(5, [
        { status: BULK_ITEM_STATUS.Succeeded },
        { status: BULK_ITEM_STATUS.Failed },
        { status: BULK_ITEM_STATUS.Succeeded },
      ]),
    ).toEqual({ total: 5, done: 3, succeeded: 2, failed: 1 });
  });
});
