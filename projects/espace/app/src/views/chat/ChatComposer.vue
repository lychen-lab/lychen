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
            @keydown.enter.ctrl.prevent="form.handleSubmit()"
            @keydown.enter.meta.prevent="form.handleSubmit()"
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>
    <Button
      type="submit"
      :aria-label="t('composer.send')"
      :loading="isPending"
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
 * The message box of a conversation: it emits the message, trimmed, and resolves the promise the
 * screen gives back before it empties itself, so that a message that did not go stays there.
 */
const { isPending } = defineProps<{ isPending: boolean }>();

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

const form = useForm({
  defaultValues: { content: '' },
  validators: { onSubmit: schema },
  // TanStack Form gives the values as typed, not the schema's output: parse them to trim.
  onSubmit: ({ value }) =>
    new Promise<void>((resolve) =>
      emit('send', schema.parse(value).content, (sent) => {
        if (sent) {
          form.reset();
        }
        resolve();
      }),
    ),
});
</script>
