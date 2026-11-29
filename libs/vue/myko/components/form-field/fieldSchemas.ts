import * as z from 'zod';

import {
  fromDateTimeInputValue,
  fromDayInputValue,
  toDayInputValue,
} from '@lychen/typescript-myko/form/dayInput';

/**
 * The pieces the forms' zod schemas are made of, so that each rule is written once. A field left
 * blank gives `undefined`, whatever it holds (a text, a number, a day, a choice), and its key stays
 * in the input: an edit knows what was cleared, and the endpoint's mapper sends the API its "none".
 * Messages are already translated: a form builds its schema with its own `t`.
 */

/**
 * The values of a form's fields, as they are typed: what its schema reads (`z.input`), any of them
 * still blank (a number not entered yet). The schema is TanStack Form's validator of the form
 * (`useForm`'s `validators.onChange`): it checks the fields as they are typed. TanStack Form keeps
 * the values as they are and never gives the schema's output: `onSubmit` parses them with the
 * schema to give the input (a `Date`, an `{ id }`), which the check has just let through.
 */
export type FormValues<Schema extends z.ZodType> = Partial<z.input<Schema>>;

/** A form's own `t`, which words the messages of its schema. */
export type Translate = (key: string, values?: Record<string, unknown>) => string;

/** A text to write: trimmed, not blank. */
export function requiredText(message: string) {
  return z.string({ error: message }).trim().min(1, message);
}

/** A text that may be left blank: trimmed, `undefined` when blank. */
export const optionalText = z
  .string()
  .trim()
  .optional()
  .transform((text) => text || undefined);

/** A choice from a list (a zone, a strain), held by its id and given as the `{ id }` sent. */
export function requiredChoice(message: string) {
  return z
    .string({ error: message })
    .min(1, message)
    .transform((id) => ({ id }));
}

/** A choice that may be left out (the wood species): `undefined` for none. */
export const optionalChoice = z
  .string()
  .nullish()
  .transform((id) => (id ? { id } : undefined));

/** A whole number of 1 or more (a weight in grams). */
export function positiveInteger(messages: { required: string; invalid: string }) {
  return z.number({ error: messages.required }).int(messages.invalid).min(1, messages.invalid);
}

/** A whole number of 1 or more that may be left blank (a quantity of dowels, a diameter). */
export function optionalPositiveInteger(message: string) {
  return z.number({ error: message }).int(message).min(1, message).optional();
}

/**
 * A day of a `type="date"` field (`2026-03-12`), required and not after today, as the local
 * midnight it names (never through `toISOString()`).
 */
export function pastDay(messages: { required: string; inFuture: string }) {
  return z
    .string({ error: messages.required })
    .refine((value) => fromDayInputValue(value) !== undefined, messages.required)
    .refine((value) => value <= toDayInputValue(new Date()), messages.inFuture)
    .transform((value) => fromDayInputValue(value) as Date);
}

/** A day of a `type="date"` field that may be left blank. */
export const optionalDay = z
  .string()
  .optional()
  .transform((value) => (value ? fromDayInputValue(value) : undefined));

/** A moment of a `type="datetime-local"` field (`2026-03-12T08:05`) that may be left blank. */
export const optionalMoment = z
  .string()
  .optional()
  .transform((value) => (value ? fromDateTimeInputValue(value) : undefined));
