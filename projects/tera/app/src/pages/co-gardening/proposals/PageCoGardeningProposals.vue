<template>
  <section>
    <BaseHeading variant="h1">
      {{ t('title') }}
    </BaseHeading>
    <GridTeraLandProposal
      :status="status"
      :land-proposals="landProposals?.member"
    />
  </section>
</template>

<script lang="ts" setup>
import { BaseHeading } from '@lychen/vue-components-app/base-heading';

import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { messages, TRANSLATION_KEY } from './i18n';
import GridTeraLandProposal from '@lychen/vue-business-tera-core/land-proposal/components/grid/GridTeraLandProposal.vue';
import { useGetPublicLandProposals } from '@lychen/vue-business-tera-api/endpoints/land-proposal/get-public-land-proposals';

const { t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { data: landProposals, status } = useGetPublicLandProposals();
</script>

<style lang="css" scoped></style>
