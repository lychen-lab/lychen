<template>
  <Form
    :form="form"
    class="flex flex-col gap-4"
  >
    <FormField
      v-slot="{ field }"
      name="kind"
    >
      <FormItem>
        <FormLabel>{{ t('kind_label') }}</FormLabel>
        <FormControl>
          <ToggleGroup
            type="single"
            variant="outline"
            size="lg"
            class="flex-wrap justify-start gap-2"
            :aria-label="t('kind_label')"
            :model-value="field.state.value"
            @update:model-value="field.handleChange"
          >
            <ToggleGroupItem
              v-for="kind in JOURNAL_ENTRY_FORM_KINDS"
              :key="kind"
              :value="kind"
            >
              <JournalEntryKindIcon :kind="kind" />
              {{ journalEntryKindLabel(kind) }}
            </ToggleGroupItem>
          </ToggleGroup>
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <FormFieldTextarea
      name="text"
      :label="isJournalEntryTextRequired(selectedKind) ? t('text_label') : t('text_label_optional')"
    />
    <FormFieldText
      name="occurredAt"
      type="datetime-local"
      :label="t('occurred_at_label')"
    />

    <p
      v-if="errorMessage"
      role="alert"
      class="text-sm text-negative"
    >
      {{ errorMessage }}
    </p>

    <Button
      type="submit"
      class="w-full"
      :label="t('submit')"
      :loading="submitting"
    />
  </Form>
</template>

<script lang="ts" setup>
import { useForm } from '@tanstack/vue-form';
import type * as z from 'zod';

import { toDateTimeInputValue } from '@lychen/typescript-myko/form/dayInput';
import { Button } from '@lychen/vue-components-core/button';
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import { ToggleGroup, ToggleGroupItem } from '@lychen/vue-components-core/toggle-group';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import type { FormValues } from '../../common/forms/fields/fieldSchemas';
import { useMushroomLabels } from '../../mushroom-log/i18n/useMushroomLabels';
import FormFieldText from '../../common/forms/fields/FormFieldText.vue';
import FormFieldTextarea from '../../common/forms/fields/FormFieldTextarea.vue';
import JournalEntryKindIcon from '../components/kind-icon/JournalEntryKindIcon.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import {
  JOURNAL_ENTRY_FORM_KINDS,
  isJournalEntryTextRequired,
  journalEntryFormSchema,
} from './journalEntryFormSchema';

/**
 * The form to write a journal entry: the kind as chips (a soaking is two taps: the chip, then the
 * button), a text (required for a note and an observation) and the moment (now by default). It
 * emits the entry (`journalEntryFormSchema`); the screen adds the log and owns the request (`submitting`,
 * `errorMessage`).
 */
defineProps<{
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{
  submit: [input: z.output<ReturnType<typeof journalEntryFormSchema>>];
}>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { journalEntryKindLabel } = useMushroomLabels();

const schema = journalEntryFormSchema(t);

const defaultValues: FormValues<typeof schema> = {
  kind: undefined,
  text: '',
  occurredAt: toDateTimeInputValue(new Date()),
};

const form = useForm({
  defaultValues,
  validators: { onChange: schema },
  onSubmit: ({ value }) => emit('submit', schema.parse(value)),
});

const selectedKind = form.useSelector((state) => state.values.kind);
</script>
