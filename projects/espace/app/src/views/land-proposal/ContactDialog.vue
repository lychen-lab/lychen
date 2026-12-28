<template>
  <Dialog
    :open="open"
    @update:open="emit('update:open', $event)"
  >
    <!-- Not closed while the request is on its way: on an error, the message is still there. -->
    <DialogContent
      class="max-w-[calc(100%-2rem)] rounded-3xl sm:max-w-lg"
      @escape-key-down="request.isPending.value && $event.preventDefault()"
      @interact-outside="request.isPending.value && $event.preventDefault()"
    >
      <DialogHeader>
        <DialogTitle>{{
          t('contact.title', { name: ownerName ?? t('contact.owner') })
        }}</DialogTitle>
        <DialogDescription>{{
          t('contact.description', { name: ownerName ?? t('contact.owner') })
        }}</DialogDescription>
      </DialogHeader>

      <Form
        :form="form"
        class="flex flex-col gap-4"
      >
        <FormField
          v-slot="{ field }"
          name="introduction"
        >
          <FormItem>
            <FormLabel>{{ t('contact.introduction') }}</FormLabel>
            <FormControl>
              <textarea
                :name="field.name"
                :value="field.state.value"
                :placeholder="t('contact.placeholder')"
                :maxlength="AREA_MATCH_INTRODUCTION_LENGTH.max"
                rows="6"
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

        <p
          v-if="failure"
          role="alert"
          class="text-sm text-negative"
        >
          {{ t(`contact.error.${failure}`) }}
          <RouterLink
            v-if="failure === 'already'"
            :to="{ name: ROUTE_CHATS.name, query: { tab: 'sent' } }"
            class="font-medium underline"
          >
            {{ t('contact.see_messages') }}
          </RouterLink>
        </p>

        <DialogFooter class="flex flex-row justify-end gap-2">
          <Button
            type="button"
            variant="ghost"
            :disabled="request.isPending.value"
            :label="t('contact.cancel')"
            @click="emit('update:open', false)"
          />
          <Button
            type="submit"
            :loading="request.isPending.value"
            :label="t('contact.send')"
            data-send-request
          />
        </DialogFooter>
      </Form>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import { useForm } from '@tanstack/vue-form';
import { ref, watch } from 'vue';
import { RouterLink, useRouter } from 'vue-router';
import * as z from 'zod';
import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { AREA_MATCH_INTRODUCTION_LENGTH } from '@lychen/typescript-espace/area-match/areaMatchRules';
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
import { useRequestAreaMatch } from '@lychen/vue-business-espace-api/endpoints/area-match/request-area-match';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { ROUTE_CHAT } from '@/views/chat';
import { ROUTE_CHATS } from '@/views/chats';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/**
 * Asks the owner of a published proposal for a contact, with the first words they read before
 * answering, then opens the conversation.
 */
const {
  open,
  proposalUuid,
  ownerName = undefined,
} = defineProps<{
  open: boolean;
  proposalUuid: string;
  ownerName?: string | null;
}>();

const emit = defineEmits<{ (e: 'update:open', value: boolean): void }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const router = useRouter();
const request = useRequestAreaMatch();

/**
 * Why it failed: a contact already going on (409), too many requests today (429), a proposal no
 * longer published (422), or anything else.
 */
const failure = ref<'already' | 'too_many' | 'unavailable' | 'error'>();

const { min, max } = AREA_MATCH_INTRODUCTION_LENGTH;
const schema = z.object({
  introduction: z
    .string()
    .trim()
    .min(min, t('contact.too_short', { min }))
    .max(max, t('contact.too_long', { max })),
});

const form = useForm({
  defaultValues: { introduction: '' },
  validators: { onChange: schema, onSubmit: schema },
  async onSubmit({ value }) {
    failure.value = undefined;
    try {
      // Awaited: the dialog may be gone before the answer, and with it mutate()'s callbacks.
      const match = await request.mutateAsync({
        proposal: proposalUuid,
        introduction: schema.parse(value).introduction,
      });
      emit('update:open', false);
      await router.push({ name: ROUTE_CHAT.name, params: { uuid: match.uuid } });
    } catch (error) {
      const status = readApiStatus(error);
      failure.value =
        status === 409
          ? 'already'
          : status === 429
            ? 'too_many'
            : status === 422
              ? 'unavailable'
              : 'error';
    }
  },
});

// Every opening starts from an empty message.
watch(
  () => open,
  (isOpen) => {
    if (isOpen) {
      form.reset();
      failure.value = undefined;
    }
  },
);
</script>
