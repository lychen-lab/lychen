<template>
  <section class="flex flex-col gap-6">
    <RouterLink
      :to="{ name: ROUTE_MY_LAND_REQUESTS.name, query: state ? { state } : {} }"
      class="flex items-center gap-1 text-sm text-on-surface/60"
    >
      <IconArrowLeft class="size-4" />
      {{ t('back') }}
    </RouterLink>

    <p
      v-if="query.isError.value && !request"
      role="alert"
      class="text-negative"
    >
      {{ t('load_error') }}
    </p>
    <Skeleton
      v-else-if="!request"
      class="h-96"
    />
    <template v-else>
      <div class="flex flex-col gap-2">
        <div class="flex flex-row items-start justify-between gap-3">
          <h1 class="text-2xl font-bold">{{ request.title }}</h1>
          <LandRequestStateBadge :state="request.place" />
        </div>
        <p
          v-if="state"
          class="text-sm text-on-surface/60"
        >
          {{ t(`state_hint.${state}`) }}
        </p>
      </div>

      <div
        v-if="state === AREA_REQUEST_STATE.Draft && request.rejectionReason"
        role="status"
        class="flex flex-col gap-1 rounded-2xl border border-warning bg-warning/10 p-4"
      >
        <p class="font-semibold">{{ t('rejected_title') }}</p>
        <p
          class="text-sm whitespace-pre-line"
          data-rejection-reason
        >
          {{ request.rejectionReason }}
        </p>
        <p class="text-xs text-on-surface/60">{{ t('rejected_hint') }}</p>
      </div>

      <p class="text-sm leading-relaxed whitespace-pre-line text-on-surface/80">
        {{ request.description }}
      </p>

      <dl class="grid grid-cols-2 gap-2">
        <div
          v-for="detail in details"
          :key="detail.label"
          class="flex flex-col gap-1 rounded-xl bg-surface-container p-3"
        >
          <dt class="text-xs text-on-surface/50">{{ detail.label }}</dt>
          <dd class="text-sm font-medium">{{ detail.value }}</dd>
        </div>
      </dl>

      <div class="flex flex-col gap-2">
        <h2 class="font-semibold">{{ t('activities') }}</h2>
        <p
          v-if="!request.activities?.length"
          class="text-sm text-on-surface/60"
        >
          {{ t('no_activity') }}
        </p>
        <div class="flex flex-wrap gap-2">
          <span
            v-for="code in request.activities"
            :key="code"
            class="rounded-full bg-lime-50 px-3 py-1 text-xs font-medium text-lime-800"
          >
            {{ activityLabel(code) }}
          </span>
        </div>
      </div>

      <p
        v-if="actionError"
        role="alert"
        class="text-sm text-negative"
      >
        {{ actionError }}
      </p>

      <div class="flex flex-row flex-wrap gap-3">
        <template v-if="state === AREA_REQUEST_STATE.Draft">
          <RouterLink :to="{ name: ROUTE_LAND_REQUEST_EDIT.name, params: { uuid: request.uuid } }">
            <Button
              variant="outline"
              :label="t('edit')"
            />
          </RouterLink>
          <Button
            :label="t('submit')"
            :loading="submission.isPending.value"
            :disabled="busy"
            @click="run(submission, request.uuid)"
          />
        </template>
        <ConfirmDialog
          v-if="canArchive"
          :trigger-label="t('archive')"
          :title="t('archive_title', { title: request.title })"
          :description="t('archive_description')"
          :confirm-label="t('archive_confirm')"
          :cancel-label="t('cancel')"
          :loading="archival.isPending.value"
          :disabled="busy"
          @confirm="run(archival, request.uuid)"
        />
        <ConfirmDialog
          v-if="canDelete"
          trigger-variant="ghost"
          :trigger-label="t('delete')"
          :title="t('delete_title', { title: request.title })"
          :description="t('delete_description')"
          :confirm-label="t('delete_confirm')"
          :cancel-label="t('cancel')"
          :loading="deletion.isPending.value"
          :disabled="busy"
          @confirm="remove(request.uuid)"
        />
        <RouterLink
          v-if="state === AREA_REQUEST_STATE.Active"
          :to="{ name: ROUTE_LAND_REQUEST.name, params: { uuid: request.uuid } }"
        >
          <Button
            variant="ghost"
            :label="t('view_public')"
          />
        </RouterLink>
      </div>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { AREA_REQUEST_STATE } from '@lychen/vue-business-espace-core/area-request/immutable/areaRequestState';
import LandRequestStateBadge from '@lychen/vue-business-espace-core/area-request/components/badge/LandRequestStateBadge.vue';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useArchiveAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/archive-area-request';
import { useDeleteAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/delete-area-request';
import { useGetAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/get-area-request';
import { useSubmitAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/submit-area-request';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconArrowLeft from '@lychen/vue-icons/IconArrowLeft.vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import { useActivities } from '@/composables/useActivities';
import { actionErrorKey } from '@/helpers/actionErrorKey';
import { ROUTE_LAND_REQUEST } from '@/views/land-request';
import { ROUTE_LAND_REQUEST_EDIT } from '@/views/land-request-form';
import { ROUTE_MY_LAND_REQUESTS } from '@/views/my-land-requests';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { canArchiveIn, canDeleteIn } from './ownerActions';

const { t, n } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { activityLabel } = useActivities();

const route = useRoute();
const router = useRouter();
const uuid = computed(() => String(route.params.uuid));

// Not live (no Mercure for the requests yet): moderation's decision shows on the next visit. The
// rejection reason comes with the GET of a request sent back to draft.
const query = useGetAreaRequest(uuid, { retry: false });
const request = computed(() => query.data.value);
// Undefined for a state this front does not know yet: no hint, and no action but reading.
const state = computed(() => oneOf(AREA_REQUEST_STATE, request.value?.place));

const submission = useSubmitAreaRequest();
const archival = useArchiveAreaRequest();
const deletion = useDeleteAreaRequest();

const busy = computed(
  () => submission.isPending.value || archival.isPending.value || deletion.isPending.value,
);
const canArchive = computed(() => canArchiveIn(state.value));
const canDelete = computed(() => canDeleteIn(state.value));

function area(value: number | null | undefined): string {
  return value == null ? '–' : n(value, 'square-meter');
}

const details = computed(() => {
  const data = request.value;
  if (!data) {
    return [];
  }
  return [
    { label: t('minimal_surface'), value: area(data.minimalSurfaceRequested) },
    { label: t('city'), value: data.city ?? '–' },
  ];
});

// The last action's failure, worded by what the API answered (`actionErrorKey`).
const lastError = ref<unknown>();
const actionError = computed(() =>
  lastError.value === undefined ? undefined : t(actionErrorKey(readApiStatus(lastError.value))),
);

type Transition = ReturnType<typeof useSubmitAreaRequest>;

function run(transition: Transition, target: string) {
  lastError.value = undefined;
  transition.mutate(target, { onError: (error) => (lastError.value = error) });
}

function remove(target: string) {
  lastError.value = undefined;
  deletion.mutate(target, {
    onSuccess: () => void router.replace({ name: ROUTE_MY_LAND_REQUESTS.name }),
    onError: (error) => (lastError.value = error),
  });
}
</script>
