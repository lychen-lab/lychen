import * as z from 'zod';

/** The longest title and city, as the API takes them. */
export const LAND_REQUEST_TEXT_MAX_LENGTH = 255;

/** A form's own `t`, which words the messages of its schema. */
export type Translate = (key: string, values?: Record<string, unknown>) => string;

function requiredText(message: string) {
  return z.string({ error: message }).trim().min(1, message);
}

/**
 * The rules of a request, those of the API (`AreaRequestPost`): a title and a city of at most
 * `LAND_REQUEST_TEXT_MAX_LENGTH` characters, a description, a whole positive minimal surface in
 * m², and the codes of the activities it is for. Its output is the body to send, of a creation as of
 * an edit.
 */
export function landRequestFormSchema(t: Translate) {
  const tooLong = t('too_long', { max: LAND_REQUEST_TEXT_MAX_LENGTH });

  return z.object({
    title: requiredText(t('title_required')).max(LAND_REQUEST_TEXT_MAX_LENGTH, tooLong),
    description: requiredText(t('description_required')),
    minimalSurfaceRequested: z
      .number({ error: t('minimal_surface_required') })
      .int(t('surface_invalid'))
      .min(1, t('surface_invalid')),
    city: requiredText(t('city_required')).max(LAND_REQUEST_TEXT_MAX_LENGTH, tooLong),
    activities: z.array(z.string()).default([]),
  });
}

/** What the form gives once it is valid: the body the API takes. */
export type LandRequestFormOutput = z.output<ReturnType<typeof landRequestFormSchema>>;

/** The values of the form's fields as they are typed, any of them still blank. */
export type LandRequestFormValues = Partial<z.input<ReturnType<typeof landRequestFormSchema>>>;
