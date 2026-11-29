<template>
  <p
    v-if="error"
    :id="formMessageId"
    class="text-negative text-sm font-medium"
  >
    {{ error }}
  </p>
</template>

<script lang="ts" setup>
import { useFormField } from './useFormField';

const { error, formMessageId } = useFormField();
</script>
