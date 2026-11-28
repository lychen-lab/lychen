import * as z from 'zod';

import { MUSHROOM_LOG_BATCH_NUMBERING_BOUNDS as BOUNDS } from '@lychen/typescript-front-model-business/mushroom/MushroomLogBatchLabels';

import { optionalChoice, requiredChoice, type Translate } from '../form-field/fieldSchemas';
import type { inoculationFormSchema } from '../mushroom-log-inoculation-form/inoculationFormSchema';

function wholeNumber(bounds: { min: number; max: number }, required: string, invalid: string) {
  return z
    .number({ error: required })
    .int(invalid)
    .min(bounds.min, invalid)
    .max(bounds.max, invalid);
}

/**
 * The numbering of the labels (`mushroomLogBatchLabels`, within its bounds; the prefix is free and
 * may be empty), the zone, required, a wood species and an inoculation for the whole batch, both
 * optional. That the labels are free among the person's logs only the API knows.
 */
export function mushroomLogBatchFormSchema(
  t: Translate,
  inoculation: ReturnType<typeof inoculationFormSchema>,
) {
  return z.object({
    prefix: z.string(),
    startNumber: wholeNumber(BOUNDS.startNumber, t('start_invalid'), t('start_invalid')),
    count: wholeNumber(
      BOUNDS.count,
      t('count_required'),
      t('count_invalid', { max: BOUNDS.count.max }),
    ),
    digits: wholeNumber(
      BOUNDS.digits,
      t('digits_invalid', { max: BOUNDS.digits.max }),
      t('digits_invalid', { max: BOUNDS.digits.max }),
    ),
    zone: requiredChoice(t('zone_required')),
    woodSpecies: optionalChoice,
    inoculation: inoculation.optional(),
  });
}
