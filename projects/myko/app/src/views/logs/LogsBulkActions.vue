<template>
  <div class="flex gap-2">
    <Button
      v-for="bulkAction in BULK_ACTIONS"
      :key="bulkAction"
      variant="outline"
      size="sm"
      class="flex-1"
      :label="t(`bulk_${bulkAction}`)"
      :disabled="logs.length === 0"
      @click="choose(bulkAction)"
    />
    <Button
      variant="outline"
      size="sm"
      class="flex-1"
      :label="t('bulk_labels')"
      :disabled="logs.length === 0"
      @click="printLabels"
    />

    <Sheet
      :open="open"
      @update:open="(value) => !value && close()"
    >
      <SheetContent
        side="bottom"
        class="flex max-h-dvh flex-col gap-4 overflow-y-auto rounded-t-2xl bg-surface text-base"
      >
        <template #header>
          <SheetTitle>{{ action && t(`bulk_title_${action}`) }}</SheetTitle>
        </template>
        <SheetDescription class="sr-only">{{ t('bulk_description') }}</SheetDescription>

        <!-- Once the entry is over: what was written, what was left out, and each log that failed. -->
        <template v-if="results">
          <p
            role="status"
            class="text-lg font-medium"
          >
            {{ t('bulk_succeeded', { count: succeeded }, succeeded) }}
          </p>
          <p v-if="ignored.length > 0">{{ ignoredText }}</p>
          <p
            v-if="failures.length > 0"
            role="alert"
            class="text-negative"
          >
            {{ t('bulk_failed', { labels: failures.join(', ') }) }}
          </p>
          <Button
            :label="t('done')"
            @click="close"
          />
        </template>
        <div
          v-else-if="running"
          class="flex flex-col gap-2"
        >
          <!-- The shared Progress takes a percentage. -->
          <Progress :model-value="progress ? (progress.done / progress.total) * 100 : 0" />
          <p
            role="status"
            class="text-sm text-on-surface/70"
          >
            {{ t('bulk_progress', { done: progress?.done ?? 0, total: progress?.total ?? 0 }) }}
          </p>
        </div>
        <template v-else>
          <p v-if="targets.length > 0">
            {{ t(`bulk_scope_${action}`, { count: targets.length }, targets.length) }}
          </p>
          <p v-if="ignored.length > 0">{{ ignoredText }}</p>
          <MushroomLogJournalEntryForm
            v-if="action === BULK_ACTION.Journal"
            @submit="(input) => journalEntry.mutate({ logs: targets, input })"
          />
          <template v-else-if="action === BULK_ACTION.Inoculate">
            <p
              v-if="targets.length === 0"
              class="text-on-surface/70"
            >
              {{ t('bulk_inoculate_none') }}
            </p>
            <MushroomLogInoculationForm
              v-else
              :strains="strains.data.value?.member ?? []"
              @submit="(input) => inoculation.mutate({ logs: targets, input })"
            />
          </template>
        </template>
      </SheetContent>
    </Sheet>
  </div>
</template>

<script lang="ts" setup>
import { computed, ref, shallowRef } from 'vue';
import { useRouter } from 'vue-router';

import type { MushroomLog } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { BULK_ITEM_STATUS } from '@lychen/typescript-myko/bulk/runBulk';
import { Button } from '@lychen/vue-components-core/button';
import { Progress } from '@lychen/vue-components-core/progress';
import {
  Sheet,
  SheetContent,
  SheetDescription,
  SheetTitle,
} from '@lychen/vue-components-core/sheet';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogInoculationForm from '@lychen/vue-myko/components/mushroom-log-inoculation-form/MushroomLogInoculationForm.vue';
import MushroomLogJournalEntryForm from '@lychen/vue-myko/components/mushroom-log-journal-entry-form/MushroomLogJournalEntryForm.vue';
import { useBulkMushroomLogEntry } from '@lychen/vue-myko-api/composables/use-bulk-mushroom-log-entry/useBulkMushroomLogEntry';
import { useGetStrains } from '@lychen/vue-myko-api/endpoint/strain/get-strains';

import { ROUTE_NAME } from '@/router/routeNames';

import { BULK_ACTION, bulkTargets, type BulkAction } from './bulkTargets';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

type Log = WithRequired<MushroomLog, 'id' | 'label'>;

/**
 * The same entry on every selected log, from a sheet that rises from the bottom: a journal entry,
 * or an inoculation of the prepared ones. It shows the progress, then what was written, what was
 * left out and each log that failed; closing that recap says the entry is done. A third button
 * sends the selection to the labels screen.
 */
const props = defineProps<{ logs: Log[] }>();

const emit = defineEmits<{ done: [] }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const router = useRouter();

const BULK_ACTIONS = Object.values(BULK_ACTION);

// The strains are the ones the list has already loaded.
const strains = useGetStrains({ pagination: false });
const { journalEntry, inoculation, progress } = useBulkMushroomLogEntry();
const mutations = { [BULK_ACTION.Journal]: journalEntry, [BULK_ACTION.Inoculate]: inoculation };

// `action` stays set after the sheet closes, so that its title does not blank out while it slides
// away. Its content is unmounted, though: every form opens empty.
const open = ref(false);
const action = ref<BulkAction>();

const current = computed(() => (action.value ? mutations[action.value] : undefined));
const running = computed(() => current.value?.isPending.value ?? false);
const results = computed(() => current.value?.data.value);

// Fixed when the sheet opens: the entry changes the logs, and the list is refetched before the
// recap shows, so the logs it inoculated would read as left out.
const reach = shallowRef<{ targets: Log[]; ignored: Log[] }>({ targets: [], ignored: [] });
const targets = computed(() => reach.value.targets);
const ignored = computed(() => reach.value.ignored);
const ignoredText = computed(() =>
  t('bulk_ignored', { labels: ignored.value.map((log) => log.label).join(', ') }),
);

const succeeded = computed(
  () => results.value?.filter((result) => result.status === BULK_ITEM_STATUS.Succeeded).length ?? 0,
);
const failures = computed(() =>
  (results.value ?? []).flatMap((result) =>
    result.status === BULK_ITEM_STATUS.Failed ? [result.item.label] : [],
  ),
);

function choose(chosen: BulkAction) {
  mutations[chosen].reset();
  reach.value = bulkTargets(chosen, props.logs);
  action.value = chosen;
  open.value = true;
}

// The labels screen takes the selection from the URL and prints it.
function printLabels() {
  router.push({
    name: ROUTE_NAME.Labels,
    query: { logs: props.logs.map((log) => log.id).join(',') },
  });
}

// Not while it runs: the entry goes on in the background, and its recap would be lost.
function close() {
  if (running.value) {
    return;
  }
  open.value = false;
  if (results.value) {
    emit('done');
  }
}
</script>
