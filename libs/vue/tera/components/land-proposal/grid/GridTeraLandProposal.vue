<template>
  <div
    v-if="landProposals"
    class="flex flex-col gap-4"
  >
    <div
      v-for="landProposal in landProposals"
      :key="landProposal.id"
    >
      <DialogTeraLandProposalView
        :title="landProposal.title"
        :description="landProposal.description"
        :sharing-conditions="landProposal.sharingConditions"
      >
        <CardTeraLandProposal
          :title="landProposal.title"
          :land-name="landProposal.land?.name"
          :land-altitude="landProposal.land?.altitude"
          :land-surface="landProposal.land?.surface"
          :land-city="landProposal.city"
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

import type { LandProposal } from '@lychen/typescript-front-model-business/land/LandProposal';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import type { QueryStatus } from '@tanstack/vue-query';
import IconLoaderCircle from '@lychen/vue-icons/IconLoaderCircle.vue';

defineProps<{
  landProposals?: WithRequired<LandProposal, 'id'>[];
  status: QueryStatus;
}>();
</script>
