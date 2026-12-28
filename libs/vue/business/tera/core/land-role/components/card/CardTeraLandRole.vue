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
      {{ t('property.land_members.default', landRole.landMembers.length) }}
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
import { useLandRoleLabels } from '../../i18n/useLandRoleLabels';
import BadgeTeraPermission from '../../../permission/components/badge/BadgeTeraPermission.vue';

const { t } = useLandRoleLabels();

defineProps<{
  landRole: {
    name?: string | null;
    permissions?: string[] | null;
    /** The uuids of the members who have it. */
    landMembers?: string[] | null;
  };
}>();
</script>
