<template>
  <div
    v-if="queryResult"
    class="flex flex-col gap-4"
  >
    <div
      v-for="landProposal in queryResult.member"
      :key="landProposal['@id']"
    >
      <DialogTeraLandProposalView
        :key="landProposal['@id']"
        :title="landProposal.title"
        :description="landProposal.description"
        :sharing-conditions="landProposal.sharingConditions"
      >
        <CardTeraLandProposal
          :title="landProposal.title"
          :land-name="landProposal.landName"
          :land-altitude="landProposal.landAltitude"
          :land-surface="landProposal.landSurface"
          :land-city="landProposal.landCity"
          :expiration-date="landProposal.expirationDate"
          :sharing-conditions="landProposal.sharingConditions"
          :preferred-interaction-mode="landProposal.preferredInteractionMode"
        />
      </DialogTeraLandProposalView>
    </div>
  </div>

  <div v-else>
    <div
      v-if="status === 'pending'"
      class="flex flex-row items-center gap-4"
    >
      <IconLoaderCircle />
      Recherche en cours
    </div>
    <div v-else>No land proposals found.</div>
  </div>
</template>

<script setup lang="ts">
import CardTeraLandProposal from '@lychen/vue-tera/components/land-proposal/card/CardTeraLandProposal.vue';
import DialogTeraLandProposalView from '@lychen/vue-tera/components/land-proposal/dialogs/view/DialogTeraLandProposalView.vue';

import type { LandProposalCollectionPublicResponses } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { QueryStatus } from '@tanstack/vue-query';
import IconLoaderCircle from '@lychen/vue-icons/IconLoaderCircle.vue';

defineProps<{
  queryResult?: LandProposalCollectionPublicResponses[200];
  status: QueryStatus;
}>();
</script>
