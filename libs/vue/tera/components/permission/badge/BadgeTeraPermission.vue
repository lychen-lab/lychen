<template>
  <Badge>
    {{ t(permission) }}
  </Badge>
</template>

<script setup lang="ts">
import { Badge } from '@lychen/vue-components-core/badge';
import { usePermissionLabels } from '@lychen/vue-tera/composables/use-permission-labels/usePermissionLabels';

const { t } = usePermissionLabels();

defineProps<{
  permission: string;
}>();
</script>
