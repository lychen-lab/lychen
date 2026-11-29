<template>
  <FormField
    v-slot="{ field }"
    :name="name"
    :validators="{ onChange: fieldSchema, ...validators }"
  >
    <FormItem>
      <FormLabel>{{ label || t('label') }}</FormLabel>
      <FormControl>
        <Input
          type="text"
          :placeholder="placeholder || t('placeholder')"
          :name="field.name"
          :model-value="field.state.value"
          @update:model-value="field.handleChange"
          @blur="field.handleBlur"
        />
      </FormControl>
      <FormMessage />
    </FormItem>
  </FormField>
</template>

<script lang="ts" setup>
import {
  FormControl,
  FormField,
  type FormFieldValidators,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import { Input } from '@lychen/vue-components-core/input';
import * as z from 'zod';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { messages, TRANSLATION_KEY } from './i18n';

const fieldSchema = z.string().email();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

/**
 * An email field of the `<Form>` around it. Its own check is the address' shape; `validators` adds
 * the form's (TanStack Form's `onChangeAsync`, to ask the API whether the address is free, say).
 */
withDefaults(
  defineProps<{
    label?: string;
    placeholder?: string;
    name?: string;
    validators?: FormFieldValidators;
  }>(),
  {
    label: undefined,
    placeholder: undefined,
    name: 'email',
    validators: undefined,
  },
);
</script>
