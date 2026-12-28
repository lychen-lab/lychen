<template>
  <section class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-3">
      <h1 class="font-lexend text-2xl font-bold">{{ title }}</h1>
      <LogDeleteDialog
        v-if="log.data.value"
        :log="log.data.value"
        @deleted="router.push({ name: ROUTE_NAME.Logs })"
      />
    </div>

    <div
      v-if="loadFailed"
      class="flex flex-col items-start gap-3"
    >
      <p
        role="alert"
        class="text-negative"
      >
        {{ t('load_error') }}
      </p>
      <RouterLink
        :to="{ name: ROUTE_NAME.Logs }"
        class="inline-flex min-h-11 items-center underline"
      >
        {{ t('back') }}
      </RouterLink>
    </div>
    <Skeleton
      v-else-if="!zones.data.value || !woodSpecies.data.value || (uuid && !log.data.value)"
      class="h-96"
    />
    <MushroomLogForm
      v-else
      :zones="zones.data.value.member"
      :wood-species="woodSpecies.data.value.member"
      :mode="uuid ? 'edit' : 'create'"
      :initial-values="log.data.value"
      :submitting="create.isPending.value || update.isPending.value"
      :error-message="errorMessage"
      :field-errors="fieldErrors"
      @submit="save"
    />
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import { useTitle } from '@vueuse/core';

import {
  NOT_UNIQUE_CODE,
  readApiFieldErrors,
} from '@lychen/typescript-api-client/readApiViolations';
import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogForm from '@lychen/vue-business-myko-core/mushroom-log/forms/log/MushroomLogForm.vue';
import {
  useCreateMushroomLog,
  type CreateMushroomLogVariables,
} from '@lychen/vue-business-myko-api/endpoints/mushroom-log/create-mushroom-log';
import { useGetMushroomLog } from '@lychen/vue-business-myko-api/endpoints/mushroom-log/get-mushroom-log';
import { useUpdateMushroomLog } from '@lychen/vue-business-myko-api/endpoints/mushroom-log/update-mushroom-log';
import { useGetWoodSpecies } from '@lychen/vue-business-myko-api/endpoints/wood-species/get-wood-species';
import { useGetZones } from '@lychen/vue-business-myko-api/endpoints/zone/get-zones';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';
import LogDeleteDialog from './LogDeleteDialog.vue';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const route = useRoute();
const router = useRouter();

// `/logs/new` has no uuid, `/logs/:uuid/edit` has one: the same screen serves both.
const uuid = computed(() =>
  typeof route.params.uuid === 'string' ? route.params.uuid : undefined,
);

const title = computed(() => (uuid.value ? t('edit_title') : t('new_title')));
useTitle(title, { titleTemplate: TITLE_TEMPLATE });

// The form picks the zone and the wood among whole lists, which are short. No retries on the log:
// an unknown one (404) is not worth waiting for.
const zones = useGetZones({ pagination: false });
const woodSpecies = useGetWoodSpecies({ pagination: false });
const log = useGetMushroomLog(uuid, { retry: false });
const create = useCreateMushroomLog();
const update = useUpdateMushroomLog();

const loadFailed = computed(
  () =>
    [zones, woodSpecies].some((query) => query.isError.value && !query.data.value) ||
    (uuid.value !== undefined && log.isError.value && !log.data.value),
);

const saveError = computed(() => create.error.value ?? update.error.value);

// What the API refused shows on its fields (a label already used, say), and a sentence above the
// button says so: the person may not see the field from there.
const fieldErrors = computed(() =>
  readApiFieldErrors(saveError.value, { [NOT_UNIQUE_CODE]: t('label_taken') }),
);
const errorMessage = computed(() => {
  if (!saveError.value) {
    return undefined;
  }
  return Object.keys(fieldErrors.value).length > 0 ? t('error_fields') : t('error');
});

function save(input: CreateMushroomLogVariables) {
  // An edit goes back to the log's page, a new log to the list. The form leaves the history, so
  // that going back does not reopen it.
  function onSuccess() {
    router.replace(
      uuid.value
        ? { name: ROUTE_NAME.LogDetail, params: { uuid: uuid.value } }
        : { name: ROUTE_NAME.Logs },
    );
  }
  if (uuid.value) {
    update.mutate({ uuid: uuid.value, input }, { onSuccess });
  } else {
    create.mutate(input, { onSuccess });
  }
}
</script>
