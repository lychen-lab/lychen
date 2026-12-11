<template>
  <p
    v-if="error"
    :id="formMessageId"
    class="text-sm font-medium text-negative"
  >
    {{ error }}
  </p>
</template>

<script lang="ts" setup>
import { useFormField } from './useFormField';

const { error, formMessageId } = useFormField();
</script>
