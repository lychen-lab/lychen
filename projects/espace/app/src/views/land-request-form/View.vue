<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-col gap-1">
      <h1 class="text-2xl font-bold">{{ uuid ? t('edit_title') : t('new_title') }}</h1>
      <p
        v-if="!uuid"
        class="text-sm text-on-surface/60"
      >
        {{ t('new_hint') }}
      </p>
    </div>

    <div
      v-if="uuid && request.isError.value && !request.data.value"
      class="flex flex-col items-start gap-3"
    >
      <p
        role="alert"
        class="text-negative"
      >
        {{ t('load_error') }}
      </p>
      <RouterLink :to="{ name: ROUTE_MY_LAND_REQUESTS.name }">
        <Button
          variant="outline"
          :label="t('back_to_list')"
        />
      </RouterLink>
    </div>
    <Skeleton
      v-else-if="uuid && !request.data.value"
      class="h-96"
    />
    <div
      v-else-if="request.data.value && request.data.value.place !== AREA_REQUEST_STATE.Draft"
      class="flex flex-col items-start gap-3"
    >
      <p role="alert">{{ conflict ? t('conflict') : t('not_editable') }}</p>
      <RouterLink :to="{ name: ROUTE_MY_LAND_REQUEST.name, params: { uuid } }">
        <Button
          variant="outline"
          :label="t('back')"
        />
      </RouterLink>
    </div>
    <LandRequestForm
      v-else
      :key="uuid ?? 'new'"
      :mode="uuid ? 'edit' : 'create'"
      :initial-values="request.data.value"
      :activity-choices="activities"
      :activities-loading="activitiesLoading"
      :submitting="create.isPending.value || update.isPending.value"
      :error-message="errorMessage"
      :field-errors="fieldErrors"
      @submit="save"
    />
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { readApiFieldErrors } from '@lychen/typescript-api-client/readApiViolations';
import { AREA_REQUEST_STATE } from '@lychen/vue-business-espace-core/area-request/immutable/areaRequestState';
import LandRequestForm from '@lychen/vue-business-espace-core/area-request/forms/LandRequestForm.vue';
import type { LandRequestFormOutput } from '@lychen/vue-business-espace-core/area-request/forms/landRequestFormSchema';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useCreateAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/create-area-request';
import { useGetAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/get-area-request';
import { useUpdateAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/update-area-request';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useActivities } from '@/composables/useActivities';
import { ROUTE_MY_LAND_REQUEST } from '@/views/my-land-request';
import { ROUTE_MY_LAND_REQUESTS } from '@/views/my-land-requests';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { toFormFieldErrors } from './toFormFieldErrors';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const route = useRoute();
const router = useRouter();

// `/my-land-requests/new` has no uuid, `/my-land-requests/:uuid/edit` has one: the same screen
// serves both.
const uuid = computed(() =>
  typeof route.params.uuid === 'string' ? route.params.uuid : undefined,
);

// No retries: an unknown request (404) is not worth waiting for. Not live (no Mercure for the
// requests yet): a request moved out of draft elsewhere is refused on save (409), and the form
// then gives way to the reason it can no longer be edited.
const request = useGetAreaRequest(uuid, { retry: false });
// The activities with their labels in the person's language (`useActivities`).
const { activities, isPending: activitiesLoading } = useActivities();

const create = useCreateAreaRequest();
const update = useUpdateAreaRequest();
const saveError = computed(() => create.error.value ?? update.error.value);

// The edit's 409: the request is no longer a draft. Its upkeep refetches it, and the screen
// says why the form went away.
const conflict = computed(() => readApiStatus(saveError.value) === 409);

// A 422's violations show under their fields, a sentence above the button says so.
const fieldErrors = computed(() => toFormFieldErrors(readApiFieldErrors(saveError.value)));
const errorMessage = computed(() => {
  if (!saveError.value) {
    return undefined;
  }
  return Object.keys(fieldErrors.value).length > 0 ? t('error_fields') : t('error');
});

function save(body: LandRequestFormOutput) {
  const edited = uuid.value;
  if (edited) {
    update.mutate(
      { uuid: edited, body },
      {
        // As after a creation, the form leaves the history: back goes where the edit started.
        onSuccess: () =>
          void router.replace({ name: ROUTE_MY_LAND_REQUEST.name, params: { uuid: edited } }),
      },
    );
    return;
  }
  create.mutate(body, {
    // The form leaves the history: back from the new draft goes to the list.
    onSuccess: (created) =>
      void router.replace({ name: ROUTE_MY_LAND_REQUEST.name, params: { uuid: created.uuid } }),
  });
}
</script>
