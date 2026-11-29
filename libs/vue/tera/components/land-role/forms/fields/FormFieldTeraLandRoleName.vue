<template>
  <FormField
    v-slot="{ field }"
    name="name"
    :validators="{ onChange: fieldSchema }"
  >
    <FormItem>
      <FormLabel>{{ t('property.name.label') }}</FormLabel>
      <FormControl>
        <Input
          type="text"
          :placeholder="t('property.name.placeholder')"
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
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import { Input } from '@lychen/vue-components-core/input';
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land-role';
import * as z from 'zod';

import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const fieldSchema = z.string().min(2).max(40);
</script>
