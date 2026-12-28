<template>
  <Dialog
    :open="open"
    @update:open="emit('update:open', $event)"
  >
    <!-- Not closed while the rejection is on its way: on an error, the reason is still there. -->
    <DialogContent
      class="max-w-[calc(100%-2rem)] rounded-3xl sm:max-w-lg"
      @escape-key-down="isPending && $event.preventDefault()"
      @interact-outside="isPending && $event.preventDefault()"
    >
      <DialogHeader>
        <DialogTitle>{{ t('reject.title') }}</DialogTitle>
        <DialogDescription>{{ t('reject.description') }}</DialogDescription>
      </DialogHeader>

      <Form
        :form="form"
        class="flex flex-col gap-4"
      >
        <FormField
          v-slot="{ field }"
          name="rejectionReason"
        >
          <FormItem>
            <FormLabel>{{ t('reject.reason') }}</FormLabel>
            <FormControl>
              <textarea
                :name="field.name"
                :value="field.state.value"
                :placeholder="t('reject.reason_placeholder')"
                rows="5"
                :class="[
                  'flex w-full resize-y px-3 py-2 text-sm placeholder:text-on-surface/40',
                  PRESETS.FocusOutline,
                  PRESETS.InputField,
                ]"
                @input="field.handleChange(($event.target as HTMLTextAreaElement).value)"
                @blur="field.handleBlur"
              />
            </FormControl>
            <FormMessage />
          </FormItem>
        </FormField>

        <DialogFooter class="flex flex-row justify-end gap-2">
          <Button
            type="button"
            variant="ghost"
            :disabled="isPending"
            @click="emit('update:open', false)"
          >
            {{ t('reject.cancel') }}
          </Button>
          <Button
            type="submit"
            variant="negative"
            :loading="isPending"
          >
            {{ t('reject.confirm') }}
          </Button>
        </DialogFooter>
      </Form>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import { useForm } from '@tanstack/vue-form';
import { watch } from 'vue';
import * as z from 'zod';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { Button } from '@lychen/vue-components-core/button';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@lychen/vue-components-core/dialog';
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import { PRESETS } from '@lychen/vue-components-core/utils/Preset';
import { MESSAGES, TRANSLATION_KEY } from '@/views/moderation/i18n';

/**
 * Asks for the reason of a rejection, which the API requires and the owner reads on their
 * draft. It emits the reason, trimmed; the screen closes it once the rejection is through.
 */
const { open, isPending } = defineProps<{
  open: boolean;
  isPending: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:open', value: boolean): void;
  (e: 'submit', rejectionReason: string): void;
}>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const schema = z.object({
  rejectionReason: z.string().trim().min(1, t('reject.reason_required')),
});

const form = useForm({
  defaultValues: { rejectionReason: '' },
  validators: { onChange: schema, onSubmit: schema },
  // TanStack Form gives the values as typed, not the schema's output: parse them to trim.
  onSubmit: ({ value }) => emit('submit', schema.parse(value).rejectionReason),
});

// Every opening starts from an empty reason.
watch(
  () => open,
  (isOpen) => {
    if (isOpen) {
      form.reset();
    }
  },
);
</script>
