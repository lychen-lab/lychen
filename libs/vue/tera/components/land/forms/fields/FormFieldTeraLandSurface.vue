<template>
  <FormField
    v-slot="{ field }"
    name="surface"
    :validators="{ onChange: fieldSchema }"
  >
    <FormItem>
      <FormLabel>{{ t('property.surface.label') }}</FormLabel>
      <NumberField
        :min="1"
        :model-value="field.state.value"
        @update:model-value="field.handleChange"
      >
        <NumberFieldContent>
          <NumberFieldDecrement />
          <FormControl>
            <NumberFieldInput @blur="field.handleBlur" />
          </FormControl>
          <NumberFieldIncrement />
        </NumberFieldContent>
      </NumberField>
      <FormDescription>{{ t('property.surface.description') }}</FormDescription>
      <FormMessage />
    </FormItem>
  </FormField>
</template>

<script lang="ts" setup>
import {
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
  FormDescription,
} from '@lychen/vue-components-core/form';
import {
  NumberField,
  NumberFieldContent,
  NumberFieldDecrement,
  NumberFieldIncrement,
} from '@lychen/vue-components-core/number-field';
import NumberFieldInput from '@lychen/vue-components-core/number-field/NumberFieldInput.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land';
import * as z from 'zod';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const fieldSchema = z.number().min(1);
</script>
