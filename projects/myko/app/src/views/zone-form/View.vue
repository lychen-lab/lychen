<template>
  <section class="flex flex-col gap-6">
    <h1 class="font-lexend text-2xl font-bold">{{ title }}</h1>

    <div
      v-if="uuid && zone.isError.value"
      class="flex flex-col items-start gap-3"
    >
      <p
        role="alert"
        class="text-negative"
      >
        {{ t('load_error') }}
      </p>
      <RouterLink :to="{ name: ROUTE_NAME.Zones }">
        <Button
          variant="outline"
          :label="t('back')"
        />
      </RouterLink>
    </div>
    <Skeleton
      v-else-if="uuid && !zone.data.value"
      class="h-48"
    />
    <ZoneForm
      v-else
      :mode="uuid ? 'edit' : 'create'"
      :initial-values="zone.data.value"
      :submitting="create.isPending.value || update.isPending.value"
      :error-message="errorMessage"
      @submit="save"
    />
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import { useTitle } from '@vueuse/core';

import type { ZoneInput } from '@lychen/typescript-front-model-business/mushroom/Zone';
import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import ZoneForm from '@lychen/vue-myko/components/zone-form/ZoneForm.vue';
import { useCreateZone } from '@lychen/vue-myko-api/endpoint/zone/create-zone';
import { useGetZone } from '@lychen/vue-myko-api/endpoint/zone/get-zone';
import { useUpdateZone } from '@lychen/vue-myko-api/endpoint/zone/update-zone';

import { readApiRefusal } from '@/api/readApiRefusal';
import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const route = useRoute();
const router = useRouter();

// `/zones/new` has no uuid, `/zones/:uuid/edit` has one: the same screen serves both.
const uuid = computed(() =>
  typeof route.params.uuid === 'string' ? route.params.uuid : undefined,
);

const title = computed(() => (uuid.value ? t('edit_title') : t('new_title')));
useTitle(title, { titleTemplate: TITLE_TEMPLATE });

const zone = useGetZone(uuid);
const create = useCreateZone();
const update = useUpdateZone();

// A refusal of the input (422) says what to fix; any other failure gets one sentence.
const errorMessage = computed(() => {
  const error = create.error.value ?? update.error.value;
  if (!error) {
    return undefined;
  }
  const { status, detail } = readApiRefusal(error);
  return status === 422 && detail ? detail : t('error');
});

function save(input: ZoneInput) {
  function onSuccess() {
    router.push({ name: ROUTE_NAME.Zones });
  }
  if (uuid.value) {
    update.mutate({ id: uuid.value, input }, { onSuccess });
  } else {
    create.mutate(input, { onSuccess });
  }
}
</script>
