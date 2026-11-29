import type { AnyFieldApi } from '@tanstack/vue-form';

/**
 * A `<FormField>`'s own validators, TanStack Form's (`onChange`, `onBlur`, `onChangeAsync`…): a
 * function that gives the error, or a Standard Schema such as zod's.
 */
export type FormFieldValidators = NonNullable<AnyFieldApi['options']['validators']>;
