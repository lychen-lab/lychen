<template>
  <Card
    class="gap-2 p-4"
    hoverable
  >
    <p class="font-medium">{{ landRole.name }}</p>
    <p
      v-if="landRole.landMembers"
      class="text-sm opacity-70"
    >
      {{ t('property.land_members.default', landRole.landMembers?.length || 0) }}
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
import type { LandRoleJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useLandRoleLabels();

defineProps<{ landRole: LandRoleJsonld }>();
</script>
