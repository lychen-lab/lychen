<template>
  <Card
    hoverable
    class="flex flex-col gap-2"
  >
    <div class="flex flex-row items-center justify-between gap-4">
      <span>{{ landMember.person?.firstName }} {{ landMember.person?.lastName }}</span>
      <span
        v-if="landMember.joinedAt"
        class="text-sm"
        >{{ d(landMember.joinedAt, 'short') }}</span
      >
    </div>
    <div class="flex flex-row gap-2">
      <Badge v-if="landMember.owner">{{ t('property.owner.label') }}</Badge>
      <template v-if="landMember.landRoles">
        <BadgeTeraLandRole
          v-for="landRole in landMember.landRoles"
          :key="landRole.id"
          :land-role="landRole"
        />
      </template>
    </div>
  </Card>
</template>

<script setup lang="ts">
import Card from '@lychen/vue-components-core/card/Card.vue';
import { useLandMemberLabels } from '@lychen/vue-tera/composables/use-land-member-labels/useLandMemberLabels';
import { Badge } from '@lychen/vue-components-core/badge';
import BadgeTeraLandRole from '../../land-role/badge/BadgeTeraLandRole.vue';
import type { LandMember } from '@lychen/typescript-front-model-business/land/LandMember';

const { t, d } = useLandMemberLabels();

defineProps<{
  landMember: Pick<LandMember, 'person' | 'joinedAt' | 'owner' | 'landRoles'>;
}>();
</script>
