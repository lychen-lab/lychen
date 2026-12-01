<template>
  <div class="flex flex-col gap-2">
    <div class="flex flex-wrap gap-2">
      <Button
        v-for="(action, index) in actions"
        :key="action"
        :variant="index === 0 ? 'default' : 'outline'"
        :label="t(`action_${action}`)"
        :loading="action === LOG_ACTION.StartFruiting && startFruiting.isPending.value"
        @click="choose(action)"
      />
    </div>
    <p
      v-if="startFruiting.isError.value"
      role="alert"
      class="text-sm text-negative"
    >
      {{ t('save_error') }}
    </p>
  </div>

  <Sheet v-model:open="open">
    <SheetContent
      side="bottom"
      class="flex max-h-dvh flex-col gap-4 overflow-y-auto rounded-t-2xl bg-surface"
    >
      <template #header>
        <SheetTitle>{{ sheet && t(`sheet_${sheet}`) }}</SheetTitle>
      </template>
      <SheetDescription class="sr-only">
        {{ t('sheet_description', { label: log.label }) }}
      </SheetDescription>

      <MushroomLogHarvestForm
        v-if="sheet === LOG_ACTION.Harvest"
        :submitting="submitting"
        :error-message="errorMessage"
        @submit="saveHarvest"
      />
      <MushroomLogJournalEntryForm
        v-else-if="sheet === LOG_ACTION.Journal"
        :submitting="submitting"
        :error-message="errorMessage"
        @submit="saveJournalEntry"
      />
      <MushroomLogInoculationForm
        v-else-if="sheet === LOG_ACTION.Inoculate"
        :strains="strains.data.value?.member ?? []"
        :submitting="submitting"
        :error-message="errorMessage"
        @submit="saveInoculation"
      />
      <template v-else-if="sheet === LOG_ACTION.Retire">
        <p>{{ t('retire_description', { label: log.label }) }}</p>
        <p
          v-if="errorMessage"
          role="alert"
          class="text-sm text-negative"
        >
          {{ errorMessage }}
        </p>
        <div class="flex gap-2">
          <SheetClose as-child>
            <Button
              variant="outline"
              class="flex-1"
              :label="t('cancel')"
            />
          </SheetClose>
          <Button
            variant="negative"
            class="flex-1"
            :label="t('confirm_retire')"
            :loading="submitting"
            @click="retire.mutate(log.id, { onSuccess: () => done(t('retired')) })"
          />
        </div>
      </template>
    </SheetContent>
  </Sheet>
</template>

<script lang="ts" setup>
import { computed, ref } from 'vue';

import type { HarvestInput } from '@lychen/typescript-front-model-business/mushroom/Harvest';
import type { InoculationInput } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import type { JournalEntryInput } from '@lychen/typescript-front-model-business/mushroom/JournalEntry';
import type { MushroomLog } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { Button } from '@lychen/vue-components-core/button';
import {
  Sheet,
  SheetClose,
  SheetContent,
  SheetDescription,
  SheetTitle,
} from '@lychen/vue-components-core/sheet';
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogHarvestForm from '@lychen/vue-myko/components/mushroom-log-harvest-form/MushroomLogHarvestForm.vue';
import MushroomLogInoculationForm from '@lychen/vue-myko/components/mushroom-log-inoculation-form/MushroomLogInoculationForm.vue';
import MushroomLogJournalEntryForm from '@lychen/vue-myko/components/mushroom-log-journal-entry-form/MushroomLogJournalEntryForm.vue';
import { useCreateHarvest } from '@lychen/vue-myko-api/endpoint/harvest/create-harvest';
import { useCreateInoculation } from '@lychen/vue-myko-api/endpoint/inoculation/create-inoculation';
import { useCreateJournalEntry } from '@lychen/vue-myko-api/endpoint/journal-entry/create-journal-entry';
import { useRetireMushroomLog } from '@lychen/vue-myko-api/endpoint/mushroom-log/retire-mushroom-log';
import { useStartFruitingMushroomLog } from '@lychen/vue-myko-api/endpoint/mushroom-log/start-fruiting-mushroom-log';
import { useGetStrains } from '@lychen/vue-myko-api/endpoint/strain/get-strains';

import { readApiViolations } from '@/api/readApiViolations';

import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { LOG_ACTION, logActionsFor, type LogAction } from './logActions';

/**
 * The quick entries of a log's page: the actions its state allows, as buttons. Most open a sheet
 * that rises from the bottom, "elle fructifie" is one tap. The log's page, its totals and its
 * timeline update by themselves, as every endpoint refetches what it changes.
 */
const props = defineProps<{ log: WithRequired<MushroomLog, 'id' | 'label'> }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const actions = computed(() => logActionsFor(props.log.state));

// The strains are the ones the page has already loaded.
const strains = useGetStrains({ pagination: false });

const journalEntry = useCreateJournalEntry();
const harvest = useCreateHarvest();
const inoculation = useCreateInoculation();
const retire = useRetireMushroomLog();
const startFruiting = useStartFruitingMushroomLog();

// `sheet` stays set after the sheet closes, so that the title does not blank out while it slides
// away. Its content is unmounted, though: every form opens empty.
const open = ref(false);
const sheet = ref<Exclude<LogAction, typeof LOG_ACTION.StartFruiting>>();

const mutations = {
  [LOG_ACTION.Journal]: journalEntry,
  [LOG_ACTION.Harvest]: harvest,
  [LOG_ACTION.Inoculate]: inoculation,
  [LOG_ACTION.Retire]: retire,
};
const current = computed(() => (sheet.value ? mutations[sheet.value] : undefined));
const submitting = computed(() => current.value?.isPending.value ?? false);
// What the API refused (the log was retired from another device, say) is said in its words: trying
// again would not change it. Any other failure is worth another try.
const errorMessage = computed(() => {
  const error = current.value?.error.value;
  return error ? (readApiViolations(error)[0]?.message ?? t('save_error')) : undefined;
});

function choose(action: LogAction) {
  startFruiting.reset();
  if (action === LOG_ACTION.StartFruiting) {
    startFruiting.mutate(props.log.id, {
      onSuccess: () => toast({ title: t('started_fruiting'), variant: 'positive' }),
    });
    return;
  }
  mutations[action].reset();
  sheet.value = action;
  open.value = true;
}

function done(message: string) {
  open.value = false;
  toast({ title: message, variant: 'positive' });
}

function saveJournalEntry(input: JournalEntryInput) {
  journalEntry.mutate(
    { mushroomLogId: props.log.id, input },
    { onSuccess: () => done(t('journal_saved')) },
  );
}

function saveHarvest(input: HarvestInput) {
  harvest.mutate(
    { mushroomLogId: props.log.id, input },
    { onSuccess: () => done(t('harvest_saved')) },
  );
}

function saveInoculation(input: InoculationInput) {
  inoculation.mutate(
    { mushroomLogId: props.log.id, input },
    { onSuccess: () => done(t('inoculation_saved')) },
  );
}
</script>
