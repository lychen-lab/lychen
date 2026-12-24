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

import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { JOURNAL_ENTRY_KIND, type JournalEntryKind } from '../../immutable/journalEntryKind';

/**
 * The icon of a journal entry's kind. Decorative (the kind's label sits next to it), so hidden
 * from screen readers. Renders nothing for a kind this front does not know.
 */
const props = defineProps<{ kind?: string | null }>();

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

const icon = computed(() => {
  const kind = oneOf(JOURNAL_ENTRY_KIND, props.kind);
  return kind && ICON_BY_KIND[kind];
});
</script>
