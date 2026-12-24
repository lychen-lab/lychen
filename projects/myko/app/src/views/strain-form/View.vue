<template>
  <section class="flex flex-col gap-6">
    <h1 class="font-lexend text-2xl font-bold">{{ title }}</h1>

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
      <RouterLink :to="{ name: ROUTE_NAME.Strains }">
        <Button
          variant="outline"
          :label="t('back')"
        />
      </RouterLink>
    </div>
    <Skeleton
      v-else-if="!species.data.value || (uuid && !strain.data.value)"
      class="h-64"
    />
    <StrainForm
      v-else
      :fungus-species="species.data.value.member"
      :mode="uuid ? 'edit' : 'create'"
      :initial-values="strain.data.value"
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

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import StrainForm from '@lychen/vue-business-myko-core/strain/forms/StrainForm.vue';
import { useGetFungusSpecies } from '@lychen/vue-business-myko-api/endpoints/fungus-species/get-fungus-species';
import { useCreateStrain } from '@lychen/vue-business-myko-api/endpoints/strain/create-strain';
import { useGetStrain } from '@lychen/vue-business-myko-api/endpoints/strain/get-strain';
import {
  useUpdateStrain,
  type UpdateStrainVariables,
} from '@lychen/vue-business-myko-api/endpoints/strain/update-strain';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const route = useRoute();
const router = useRouter();

// `/strains/new` has no uuid, `/strains/:uuid/edit` has one: the same screen serves both.
const uuid = computed(() =>
  typeof route.params.uuid === 'string' ? route.params.uuid : undefined,
);

const title = computed(() => (uuid.value ? t('edit_title') : t('new_title')));
useTitle(title, { titleTemplate: TITLE_TEMPLATE });

// The form picks the species from the whole reference list. No retries on the strain: an unknown
// one (404) is not worth waiting for.
const species = useGetFungusSpecies({ pagination: false });
const strain = useGetStrain(uuid, { retry: false });
const create = useCreateStrain();
const update = useUpdateStrain();

const loadFailed = computed(
  () =>
    (species.isError.value && !species.data.value) ||
    (uuid.value !== undefined && strain.isError.value && !strain.data.value),
);

// Whatever the API refuses, one sentence: the form's own schema already holds the rules of a strain.
const errorMessage = computed(() =>
  create.error.value || update.error.value ? t('error') : undefined,
);

function save(input: UpdateStrainVariables['input']) {
  function onSuccess() {
    router.push({ name: ROUTE_NAME.Strains });
  }
  if (uuid.value) {
    update.mutate({ uuid: uuid.value, input }, { onSuccess });
  } else {
    create.mutate(input, { onSuccess });
  }
}
</script>
