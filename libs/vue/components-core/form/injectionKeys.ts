import type { AnyFieldApi, AnyFormApi } from '@tanstack/vue-form';
import type { InjectionKey } from 'vue';

/** The id of a `<FormItem>`, which its label, control, description and message are named after. */
export const FORM_ITEM_INJECTION_KEY = Symbol() as InjectionKey<string>;

/** The TanStack form of a `<Form>`, which its `<FormField>`s register to. */
export const FORM_INJECTION_KEY = Symbol() as InjectionKey<AnyFormApi>;

/** The TanStack field of a `<FormField>`, which its label, control and message read. */
export const FORM_FIELD_INJECTION_KEY = Symbol() as InjectionKey<AnyFieldApi>;
