<template>
  <Badge v-if="oneOf(LAND_MEMBER_PERMISSION, permission)">
    {{ t(permission) }}
  </Badge>
</template>

<script setup lang="ts">
import { Badge } from '@lychen/vue-components-core/badge';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { LAND_MEMBER_PERMISSION } from '../../immutable/landMemberPermission';
import { usePermissionLabels } from '../../i18n/usePermissionLabels';

const { t } = usePermissionLabels();

defineProps<{
  permission: string;
}>();
</script>
