<template>
  <FormField
    v-slot="{ field }"
    :name="name"
  >
    <FormItem>
      <FormLabel>{{ label }}</FormLabel>
      <NumberField
        :model-value="field.state.value"
        :locale="locale"
        :format-options="{ useGrouping: false }"
        disable-wheel-change
        @update:model-value="field.handleChange"
      >
        <NumberFieldContent>
          <FormControl>
            <NumberFieldInput @blur="field.handleBlur" />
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
 * A field for a number, empty for none. It only reads it, in the person's language (`250,0` is 250,
 * `12,5` is 12.5): whether it is whole, and its bounds, are the form's schema's, with its messages.
 */
defineProps<{ name: string; label: string }>();

const { locale } = useI18nExtended();
</script>
