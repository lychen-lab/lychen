<template>
  <section>
    <BaseHeading variant="h1">
      {{ t('title') }}
    </BaseHeading>
    <div
      v-if="landRequests"
      class="flex flex-col gap-4"
    >
      <DialogTeraLandRequestView
        v-for="landRequest in landRequests.member"
        :key="landRequest.id"
        :title="landRequest.title"
        :description="landRequest.message"
        :sharing-conditions="landRequest.sharingConditions"
      >
        <CardTeraLandRequest
          :title="landRequest.title"
          :expiration-date="landRequest.expirationDate"
          :sharing-conditions="landRequest.sharingConditions"
          :preferred-interaction-mode="landRequest.preferredInteractionMode"
        />
      </DialogTeraLandRequestView>
    </div>
  </section>
</template>

<script lang="ts" setup>
import { BaseHeading } from '@lychen/vue-components-app/base-heading';

import { useGetPublicLandRequests } from '@lychen/vue-tera-api/endpoint/land-request/get-public-land-requests';
import CardTeraLandRequest from '@lychen/vue-tera/components/land-request/card/CardTeraLandRequest.vue';
import DialogTeraLandRequestView from '@lychen/vue-tera/components/land-request/dialogs/view/DialogTeraLandRequestView.vue';

import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { messages, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { data: landRequests } = useGetPublicLandRequests();
</script>

<style lang="css" scoped></style>
