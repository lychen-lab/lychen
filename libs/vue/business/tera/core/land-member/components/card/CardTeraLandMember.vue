<template>
  <Card
    hoverable
    class="flex flex-col gap-2"
  >
    <div class="flex flex-row items-center justify-between gap-4">
      <span>{{ landMember.personGivenName }} {{ landMember.personFamilyName }}</span>
      <span
        v-if="landMember.joinedAt"
        class="text-sm"
        >{{ d(new Date(landMember.joinedAt), 'short') }}</span
      >
    </div>
    <div class="flex flex-row gap-2">
      <Badge v-if="landMember.owner">{{ t('property.owner.label') }}</Badge>
      <template v-if="landMember.landRoleNames">
        <BadgeTeraLandRole
          v-for="(name, index) in landMember.landRoleNames"
          :key="landMember.landRoles?.[index] ?? name"
          :name="name"
        />
      </template>
    </div>
  </Card>
</template>

<script setup lang="ts">
import Card from '@lychen/vue-components-core/card/Card.vue';
import { useLandMemberLabels } from '../../i18n/useLandMemberLabels';
import { Badge } from '@lychen/vue-components-core/badge';
import BadgeTeraLandRole from '../../../land-role/components/badge/BadgeTeraLandRole.vue';

const { t, d } = useLandMemberLabels();

defineProps<{
  landMember: {
    personGivenName?: string | null;
    personFamilyName?: string | null;
    joinedAt?: string | null;
    owner?: boolean | null;
    /** The uuids of its roles and, in the same order, their names. */
    landRoles?: string[] | null;
    landRoleNames?: string[] | null;
  };
}>();
</script>
