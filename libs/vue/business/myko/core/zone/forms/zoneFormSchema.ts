import * as z from 'zod';

import { optionalText, requiredText, type Translate } from '../../common/forms/fields/fieldSchemas';

/** The longest name of a zone, as the API takes it. */
export const ZONE_NAME_MAX_LENGTH = 255;

/** A name, required and at most `ZONE_NAME_MAX_LENGTH` characters, and an optional description. */
export function zoneFormSchema(t: Translate) {
  return z.object({
    name: requiredText(t('name_required')).max(
      ZONE_NAME_MAX_LENGTH,
      t('name_too_long', { max: ZONE_NAME_MAX_LENGTH }),
    ),
    description: optionalText,
  });
}
