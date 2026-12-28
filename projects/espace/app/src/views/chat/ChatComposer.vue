<template>
  <Form
    :form="form"
    class="flex flex-row items-end gap-2"
  >
    <FormField
      v-slot="{ field }"
      name="content"
    >
      <FormItem class="flex-1">
        <FormLabel class="sr-only">{{ t('composer.label') }}</FormLabel>
        <FormControl>
          <textarea
            :name="field.name"
            :value="field.state.value"
            :placeholder="t('composer.placeholder')"
            :maxlength="AREA_MATCH_MESSAGE_MAX_LENGTH"
            rows="2"
            :class="[
              'flex max-h-40 w-full resize-y px-3 py-2 text-sm placeholder:text-on-surface/40',
              PRESETS.FocusOutline,
              PRESETS.InputField,
            ]"
            @input="field.handleChange(($event.target as HTMLTextAreaElement).value)"
            @keydown.enter.ctrl.prevent="submit"
            @keydown.enter.meta.prevent="submit"
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>
    <Button
      type="submit"
      :aria-label="t('composer.send')"
      :loading="isSending"
      data-send
    >
      <template #icon>
        <IconSendHorizontal class="size-4" />
      </template>
    </Button>
  </Form>
</template>

<script lang="ts" setup>
import { useForm } from '@tanstack/vue-form';
import { ref } from 'vue';
import * as z from 'zod';
import { AREA_MATCH_MESSAGE_MAX_LENGTH } from '@lychen/typescript-espace/area-match/areaMatchRules';
import { Button } from '@lychen/vue-components-core/button';
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import { PRESETS } from '@lychen/vue-components-core/utils/Preset';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconSendHorizontal from '@lychen/vue-icons/IconSendHorizontal.vue';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/**
 * The message box of a conversation: it emits the message, trimmed, one at a time, and empties
 * itself at once for the next one. A message that did not go comes back, before what was typed
 * since.
 */
const emit = defineEmits<{
  (e: 'send', content: string, done: (sent: boolean) => void): void;
}>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const schema = z.object({
  content: z
    .string()
    .trim()
    .min(1, t('composer.required'))
    .max(
      AREA_MATCH_MESSAGE_MAX_LENGTH,
      t('composer.too_long', { max: AREA_MATCH_MESSAGE_MAX_LENGTH }),
    ),
});

// From the press to the screen's answer: TanStack Form lets a second submission through.
const isSending = ref(false);

const form = useForm({
  defaultValues: { content: '' },
  validators: { onSubmit: schema },
  // TanStack Form gives the values as typed, not the schema's output: parse them to trim.
  onSubmit({ value }) {
    if (isSending.value) {
      return;
    }
    isSending.value = true;
    const { content } = schema.parse(value);
    form.reset();
    emit('send', content, (sent) => {
      isSending.value = false;
      if (!sent) {
        const typedSince = form.state.values.content;
        form.setFieldValue('content', typedSince ? `${content}\n${typedSince}` : content);
      }
    });
  },
});

/** The keyboard's way to send. A key held down repeats, which is no second message. */
function submit(event: KeyboardEvent) {
  if (!event.repeat && !isSending.value) {
    void form.handleSubmit();
  }
}
</script>
