<template>
  <Dialog v-model:open="open">
    <DialogTrigger as-child>
      <slot />
    </DialogTrigger>
    <DialogContent
      class="text-on-surface-container max-h-dvh w-full bg-surface-container-high/90 md:max-w-[50%]"
    >
      <DialogHeader class="flex flex-row items-center justify-between gap-10">
        <div class="flex flex-col gap-2">
          <DialogTitle>Gérer vos annonces</DialogTitle>
        </div>
        <div class="flex flex-row gap-2">
          <DialogClose />
        </div>
      </DialogHeader>
      <DialogDescription>
        Une seule annonce publiée par espace de culture. Publier celle-ci archivera la précédente.
      </DialogDescription>
      <div class="flex flex-row justify-end gap-4">
        <Button label="Publier" />
      </div>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from '@lychen/vue-components-core/dialog';
import DialogDescription from '@lychen/vue-components-core/dialog/DialogDescription.vue';
import DialogClose from '@lychen/vue-components-core/dialog/DialogClose.vue';
import { ref } from 'vue';
import Button from '@lychen/vue-components-core/button/Button.vue';

const open = ref(false);
</script>
