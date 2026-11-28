<template>
  <FormField
    v-slot="{ value, handleChange }"
    :name="name"
  >
    <FormItem>
      <FormLabel>{{ label }}</FormLabel>
      <NumberField
        :model-value="value"
        :locale="locale"
        :format-options="{ maximumFractionDigits: 0, useGrouping: false }"
        @update:model-value="handleChange"
      >
        <NumberFieldContent>
          <FormControl>
            <NumberFieldInput />
          </FormControl>
        </NumberFieldContent>
      </NumberField>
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
} from '@lychen/vue-components-core/form';
import {
  NumberField,
  NumberFieldContent,
  NumberFieldInput,
} from '@lychen/vue-components-core/number-field';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

/**
 * A field for a whole number, empty for none. It only reads the number (in the person's language,
 * so `250,0` is 250): its bounds and its messages are the form's schema's.
 */
defineProps<{ name: string; label: string }>();

const { locale } = useI18nExtended();
</script>
