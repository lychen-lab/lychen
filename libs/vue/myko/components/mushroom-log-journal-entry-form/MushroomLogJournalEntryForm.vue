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

import type { JournalEntryInput } from '@lychen/typescript-front-model-business/mushroom/JournalEntry';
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

import type { FormValues } from '../form-field/fieldSchemas';
import { useMushroomLabels } from '../../composables/use-mushroom-labels/useMushroomLabels';
import FormFieldText from '../form-field/FormFieldText.vue';
import FormFieldTextarea from '../form-field/FormFieldTextarea.vue';
import JournalEntryKindIcon from '../journal-entry-kind-icon/JournalEntryKindIcon.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import {
  JOURNAL_ENTRY_FORM_KINDS,
  isJournalEntryTextRequired,
  journalEntryFormSchema,
} from './journalEntryFormSchema';

/**
 * The form to write a journal entry: the kind as chips (a soaking is two taps: the chip, then the
 * button), a text (required for a note and an observation) and the moment (now by default). It
 * emits the `JournalEntryInput`; the screen adds the log, owns the request (`submitting`,
 * `errorMessage`) and calls `reset()` once the entry is saved.
 */
const props = defineProps<{
  /** A kind already chosen when the form opens. */
  initialKind?: JournalEntryInput['kind'];
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: JournalEntryInput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { journalEntryKindLabel } = useMushroomLabels();

const schema = journalEntryFormSchema(t);

function startValues(): FormValues<typeof schema> {
  return { kind: props.initialKind, text: '', occurredAt: toDateTimeInputValue(new Date()) };
}

const form = useForm({
  defaultValues: startValues(),
  validators: { onChange: schema },
  onSubmit: ({ value }) => emit('submit', schema.parse(value)),
});

const selectedKind = form.useSelector((state) => state.values.kind);

defineExpose({ reset: () => form.reset(startValues()) });
</script>
