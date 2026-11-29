<template>
  <FormField
    v-slot="{ field }"
    name="title"
    :validators="{ onChange: fieldSchema }"
  >
    <FormItem>
      <FormLabel>{{ t('property.title.label') }}</FormLabel>
      <FormControl>
        <Input
          type="text"
          :placeholder="t('property.title.placeholder')"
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
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land-task';
import * as z from 'zod';

import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const fieldSchema = z.string().min(2).max(250);
</script>
