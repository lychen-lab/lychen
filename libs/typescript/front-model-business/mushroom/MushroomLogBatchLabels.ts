import type { MushroomLogBatchInput } from './MushroomLogBatchInput';

/**
 * The bounds of a batch's numbering, written here only: the labels below and the batch form both
 * read them. The most logs one batch creates is a product choice (the spec's example is 40): it
 * keeps the preview and the creation, which runs one request per log, from running away on a typo.
 * More than 6 digits (`B-000012`) is a typo too.
 */
export const MUSHROOM_LOG_BATCH_NUMBERING_BOUNDS = {
  startNumber: { min: 0, max: Number.MAX_SAFE_INTEGER },
  count: { min: 1, max: 200 },
  digits: { min: 1, max: 6 },
} as const;

/** The part of a batch that makes its labels. */
export type MushroomLogBatchNumbering = Pick<
  MushroomLogBatchInput,
  'prefix' | 'startNumber' | 'count' | 'digits'
>;

function isWithin(value: number, { min, max }: { min: number; max: number }): boolean {
  return Number.isSafeInteger(value) && value >= min && value <= max;
}

/** Whole numbers within `MUSHROOM_LOG_BATCH_NUMBERING_BOUNDS`. The prefix is free (may be empty). */
function isValidNumbering({ startNumber, count, digits }: MushroomLogBatchNumbering): boolean {
  const bounds = MUSHROOM_LOG_BATCH_NUMBERING_BOUNDS;

  return (
    isWithin(startNumber, bounds.startNumber) &&
    isWithin(count, bounds.count) &&
    isWithin(digits, bounds.digits)
  );
}

/**
 * The labels a batch creates, in order: the prefix, then each number from `startNumber`, `count` of
 * them, padded with zeros to `digits` digits (`B-`, 1, 40, 3 gives `B-001` to `B-040`). A number
 * longer than `digits` is never cut (`B-`, 998, 4, 3 gives `B-998`, `B-999`, `B-1000`, `B-1001`).
 *
 * Empty for a numbering out of `MUSHROOM_LOG_BATCH_NUMBERING_BOUNDS`: a form shows no preview until
 * the person has typed one.
 */
export function mushroomLogBatchLabels(numbering: MushroomLogBatchNumbering): string[] {
  if (!isValidNumbering(numbering)) {
    return [];
  }

  const { prefix, startNumber, count, digits } = numbering;

  return Array.from(
    { length: count },
    (_, index) => `${prefix}${String(startNumber + index).padStart(digits, '0')}`,
  );
}
