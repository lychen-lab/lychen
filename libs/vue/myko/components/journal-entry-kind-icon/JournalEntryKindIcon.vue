<template>
  <component
    :is="icon"
    v-if="icon"
    aria-hidden="true"
  />
</template>

<script lang="ts" setup>
import {
  Bandage,
  Droplets,
  Ellipsis,
  Eye,
  NotebookPen,
  RefreshCw,
  ShowerHead,
  Truck,
} from '@lucide/vue';
import { computed, type Component } from 'vue';

import {
  JOURNAL_ENTRY_KIND,
  type JournalEntryKind,
} from '@lychen/typescript-front-model-business/mushroom/JournalEntry';

/**
 * The icon of a journal entry's kind. Decorative (the kind's label sits next to it), so hidden
 * from screen readers. Renders nothing for a kind this front does not know (`undefined`).
 */
const props = defineProps<{ kind?: JournalEntryKind }>();

// Myko's own icons for its own vocabulary: libs/vue/icons is shared and stays untouched.
const ICON_BY_KIND: Record<JournalEntryKind, Component> = {
  [JOURNAL_ENTRY_KIND.Note]: NotebookPen,
  [JOURNAL_ENTRY_KIND.Observation]: Eye,
  [JOURNAL_ENTRY_KIND.Soaking]: Droplets,
  [JOURNAL_ENTRY_KIND.Watering]: ShowerHead,
  [JOURNAL_ENTRY_KIND.Moving]: Truck,
  [JOURNAL_ENTRY_KIND.Treatment]: Bandage,
  [JOURNAL_ENTRY_KIND.Other]: Ellipsis,
  [JOURNAL_ENTRY_KIND.StateChange]: RefreshCw,
};

const icon = computed(() => (props.kind ? ICON_BY_KIND[props.kind] : undefined));
</script>
