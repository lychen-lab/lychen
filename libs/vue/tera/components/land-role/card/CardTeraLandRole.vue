<template>
  <Card
    class="gap-2 p-4"
    hoverable
  >
    <p class="font-medium">{{ landRole.name }}</p>
    <p
      v-if="landRole.landMemberIds"
      class="text-sm opacity-70"
    >
      {{ t('property.land_members.default', landRole.landMemberIds.length) }}
    </p>
    <div class="flex flex-row flex-wrap gap-2">
      <BadgeTeraPermission
        v-for="permission in landRole.permissions"
        :key="permission"
        :permission="permission"
        class="text-on-surface-container-high bg-surface-container-high"
      />
    </div>
  </Card>
</template>

<script setup lang="ts">
import Card from '@lychen/vue-components-core/card/Card.vue';
import { useLandRoleLabels } from '@lychen/vue-tera/composables/use-land-role-labels/useLandRoleLabels';
import BadgeTeraPermission from '../../permission/badge/BadgeTeraPermission.vue';
import type { LandRole } from '@lychen/typescript-front-model-business/land/LandRole';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t } = useLandRoleLabels();

defineProps<{ landRole: WithRequired<LandRole, 'name'> }>();
</script>
