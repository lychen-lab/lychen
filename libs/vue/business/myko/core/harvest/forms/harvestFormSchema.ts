import * as z from 'zod';

import {
  optionalText,
  pastDay,
  positiveInteger,
  type Translate,
} from '../../common/forms/fields/fieldSchemas';

/** The weight, a whole number of grams of 1 or more, the day, not after today, and notes. */
export function harvestFormSchema(t: Translate) {
  return z.object({
    weightGrams: positiveInteger({ required: t('weight_required'), invalid: t('weight_invalid') }),
    harvestedAt: pastDay({ required: t('day_required'), inFuture: t('day_in_future') }),
    notes: optionalText,
  });
}
