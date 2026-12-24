import {
  NOT_UNIQUE_CODE,
  readApiViolations,
} from '@lychen/typescript-api-client/readApiViolations';
import type { MushroomLogBatchItem } from '@lychen/vue-business-myko-api/composables/use-create-mushroom-log-batch/useCreateMushroomLogBatch';

/** Why a log of a batch failed, as the key of its message in the view's i18n. */
const BATCH_FAILURE = {
  /** Not created: the person already has a log with this label. */
  LabelTaken: 'label_taken',
  /** Not created: the API refused it, `detail` says why. */
  Refused: 'refused',
  /** Created, but its inoculation failed: `detail` says why when the API said. */
  NotInoculated: 'not_inoculated',
  /** No answer from the API (network) or an error without words. */
  Failed: 'failed',
} as const;

interface BatchFailure {
  reason: (typeof BATCH_FAILURE)[keyof typeof BATCH_FAILURE];
  /** The API's own words, when it gave some. */
  detail?: string;
}

/** What the recap says of a log the batch could not create or inoculate. */
export function batchFailure(item: MushroomLogBatchItem, error: unknown): BatchFailure {
  const violations = readApiViolations(error);
  const detail = violations.map((violation) => violation.message).join(' ') || undefined;

  if (item.mushroomLogUuid) {
    return { reason: BATCH_FAILURE.NotInoculated, detail };
  }
  if (violations.some((violation) => violation.code === NOT_UNIQUE_CODE)) {
    return { reason: BATCH_FAILURE.LabelTaken };
  }
  return detail ? { reason: BATCH_FAILURE.Refused, detail } : { reason: BATCH_FAILURE.Failed };
}
