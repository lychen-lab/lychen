import * as z from 'zod';

import { INOCULATION_METHOD } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';

import {
  optionalPositiveInteger,
  optionalText,
  pastDay,
  requiredChoice,
  type Translate,
} from '../form-field/fieldSchemas';

/**
 * The fields of an inoculation, for one log and for a whole batch: the strain, the method, the day
 * (an earlier day is fine, not after today), an optional quantity and notes. That the strain is the
 * person's own only the API knows. Its messages are the inoculation form's (`InoculationFields`).
 */
export function inoculationFormSchema(t: Translate) {
  return z.object({
    strain: requiredChoice(t('strain_required')),
    method: z.enum(INOCULATION_METHOD),
    inoculatedAt: pastDay({ required: t('day_required'), inFuture: t('day_in_future') }),
    quantity: optionalPositiveInteger(t('quantity_invalid')),
    notes: optionalText,
  });
}

/** Where the fields start: the strain given (the last one used, say), dowels and today. */
export function inoculationFormInitialValues(
  strainId?: string,
): z.input<ReturnType<typeof inoculationFormSchema>> {
  return {
    strain: strainId ?? '',
    method: INOCULATION_METHOD.Dowels,
    inoculatedAt: toDayInputValue(new Date()),
    quantity: undefined,
    notes: '',
  };
}
