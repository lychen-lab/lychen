<template>
  <Dialog v-model:open="open">
    <DialogTrigger as-child>
      <Button
        :variant="triggerVariant"
        :label="triggerLabel"
        :disabled="disabled"
      />
    </DialogTrigger>
    <DialogContent>
      <DialogHeader>
        <DialogTitle>{{ title }}</DialogTitle>
        <DialogDescription>{{ description }}</DialogDescription>
      </DialogHeader>
      <DialogFooter class="flex-row justify-end gap-3">
        <DialogClose as-child>
          <Button
            variant="ghost"
            :label="cancelLabel"
          />
        </DialogClose>
        <Button
          variant="negative"
          :label="confirmLabel"
          :loading="loading"
          @click="confirm"
        />
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import { ref } from 'vue';
import { Button, type VariantKey } from '@lychen/vue-components-core/button';
import {
  Dialog,
  DialogClose,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from '@lychen/vue-components-core/dialog';

/** A button that asks before an action that cannot be undone, and closes once it is asked. */
withDefaults(
  defineProps<{
    triggerLabel: string;
    triggerVariant?: VariantKey;
    title: string;
    description: string;
    confirmLabel: string;
    cancelLabel: string;
    loading?: boolean;
    disabled?: boolean;
  }>(),
  { triggerVariant: 'outline' },
);

const emit = defineEmits<{ confirm: [] }>();

const open = ref(false);

function confirm() {
  open.value = false;
  emit('confirm');
}
</script>
