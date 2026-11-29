export const BULK_ITEM_STATUS = {
  Succeeded: 'succeeded',
  Failed: 'failed',
} as const;

/** What happened to one item: `error` is whatever its task threw, for the screen to translate. */
export type BulkItemResult<Item> =
  | { item: Item; status: typeof BULK_ITEM_STATUS.Succeeded }
  | { item: Item; status: typeof BULK_ITEM_STATUS.Failed; error: unknown };

/** Where a bulk entry stands: what the progress bar and, at the end, the recap say. */
export interface BulkProgress {
  total: number;
  /** Items whose task is over, succeeded or failed. */
  done: number;
  succeeded: number;
  failed: number;
}

function progressOf(total: number, results: readonly BulkItemResult<unknown>[]): BulkProgress {
  const succeeded = results.filter((result) => result.status === BULK_ITEM_STATUS.Succeeded).length;

  return { total, done: results.length, succeeded, failed: results.length - succeeded };
}

/**
 * Runs `task` on every item (the same journal entry on every selected log, the same inoculation on
 * every prepared one), one after the other, and says what happened to each. It never rejects: a
 * task that rejects or throws makes its item `failed` and the others carry on, so that nine logs
 * are saved even when the tenth is refused. The results come back in the order of `items`.
 * `onProgress` is called once at the start, with 0 done, and after each item.
 */
export async function runBulk<Item>(
  items: readonly Item[],
  task: (item: Item) => Promise<unknown> | unknown,
  onProgress?: (progress: BulkProgress) => void,
): Promise<BulkItemResult<Item>[]> {
  const results: BulkItemResult<Item>[] = [];
  onProgress?.(progressOf(items.length, results));

  for (const item of items) {
    try {
      await task(item);
      results.push({ item, status: BULK_ITEM_STATUS.Succeeded });
    } catch (error) {
      results.push({ item, status: BULK_ITEM_STATUS.Failed, error });
    }
    onProgress?.(progressOf(items.length, results));
  }

  return results;
}
