<template>
  <div class="flex flex-col gap-2">
    <div class="flex flex-row items-center justify-between gap-2">
      <div class="flex flex-row items-center gap-2">
        <BadgeTeraLandTaskState
          v-if="state"
          :state
        />
        <small class="opacity-50">{{ totalItems }}</small>
      </div>
      <DropdownMenu>
        <DropdownMenuTrigger as-child>
          <Button
            variant="ghost"
            class="ml-auto"
            size="sm"
          >
            Champs
            <IconChevronDown class="ml-2 size-4" />
          </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end">
          <DropdownMenuCheckboxItem
            v-for="column in table.getAllColumns().filter((column) => column.getCanHide())"
            :key="column.id"
            class="capitalize"
            :model-value="column.getIsVisible()"
            @update:model-value="
              (value) => {
                column.toggleVisibility(!!value);
              }
            "
          >
            {{ column.id }}
          </DropdownMenuCheckboxItem>
        </DropdownMenuContent>
      </DropdownMenu>
    </div>
    <Table>
      <TableHeader>
        <TableRow
          v-for="headerGroup in table.getHeaderGroups()"
          :key="headerGroup.id"
        >
          <TableHead
            v-for="header in headerGroup.headers"
            :key="header.id"
            :data-pinned="header.column.getIsPinned()"
            :class="
              cn(
                { 'sticky bg-surface-container/95': header.column.getIsPinned() },
                header.column.getIsPinned() === 'start' ? 'inset-s-0' : 'inset-e-0',
              )
            "
          >
            <FlexRender
              v-if="!header.isPlaceholder"
              :header="header"
            />
          </TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        <template v-if="table.getRowModel().rows?.length">
          <template
            v-for="row in table.getRowModel().rows"
            :key="row.id"
          >
            <TableRow
              :data-state="row.getIsSelected() && 'selected'"
              class="cursor-pointer"
              @click="openDialog(row.original)"
            >
              <TableCell
                v-for="cell in row.getVisibleCells()"
                :key="cell.id"
                :data-pinned="cell.column.getIsPinned()"
                :class="
                  cn(
                    { 'sticky bg-surface-container/95': cell.column.getIsPinned() },
                    cell.column.getIsPinned() === 'start' ? 'inset-s-0' : 'inset-e-0',
                  )
                "
              >
                <FlexRender :cell="cell" />
              </TableCell>
            </TableRow>
            <TableRow v-if="row.getIsExpanded()">
              <TableCell :colspan="row.getAllCells().length">
                {{ JSON.stringify(row.original) }}
              </TableCell>
            </TableRow>
          </template>
        </template>

        <TableRow v-else>
          <TableCell
            :colspan="columns.length"
            class="h-24 text-center"
          >
            No results.
          </TableCell>
        </TableRow>
      </TableBody>
    </Table>
    <DialogTeraLandTaskUpdate
      v-if="currentLandTask"
      v-model:open="isDialogForTaskVisible"
      :land-task="currentLandTask"
    />
  </div>
</template>

<script lang="ts" setup>
import Button from '@lychen/vue-components-core/button/Button.vue';
import { h, ref, computed, type Ref } from 'vue';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@lychen/vue-components-core/table';
import type {
  ColumnFiltersState,
  ColumnVisibilityState,
  ExpandedState,
  RowSelectionState,
  SortingState,
  Updater,
} from '@tanstack/vue-table';
import {
  columnFilteringFeature,
  columnPinningFeature,
  columnVisibilityFeature,
  createColumnHelper,
  createExpandedRowModel,
  createFilteredRowModel,
  createPaginatedRowModel,
  createSortedRowModel,
  filterFn_includesString,
  filterFn_inDateRange,
  FlexRender,
  rowExpandingFeature,
  rowPaginationFeature,
  rowSelectionFeature,
  rowSortingFeature,
  sortFn_alphanumeric,
  sortFn_datetime,
  sortFn_text,
  tableFeatures,
  useTable,
} from '@tanstack/vue-table';
import { Checkbox } from '@lychen/vue-components-core/checkbox';
import type { CheckboxCheckedState } from 'reka-ui';
import IconChevronDown from '@lychen/vue-icons/IconChevronDown.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { DropdownMenu } from '@lychen/vue-components-core/dropdown-menu';
import DropdownMenuTrigger from '@lychen/vue-components-core/dropdown-menu/DropdownMenuTrigger.vue';
import DropdownMenuContent from '@lychen/vue-components-core/dropdown-menu/DropdownMenuContent.vue';
import DropdownMenuCheckboxItem from '@lychen/vue-components-core/dropdown-menu/DropdownMenuCheckboxItem.vue';

import BadgeTeraLandTaskState from '../badges/state/BadgeTeraLandTaskState.vue';
import type { LandTaskState } from '../../immutable/landTaskState';
import DropdownMenuTeraLandTaskMain from '../dropdown-menu/DropdownMenuTeraLandTaskMain.vue';
import DialogTeraLandTaskUpdate from '../dialogs/update/DialogTeraLandTaskUpdate.vue';
import { cn } from '@lychen/typescript-utils/tailwind/Cn';

const { d } = useI18nExtended();

interface Row {
  uuid: string;
  title?: string | null;
  startDate?: string | null;
  dueDate?: string | null;
  createdAt?: string | null;
}

const {
  data,
  state = undefined,
  totalItems = undefined,
} = defineProps<{
  data: Row[] | undefined;
  state?: LandTaskState;
  totalItems?: number;
}>();
// Table v9 only exposes the APIs of registered features. The sort and filter functions are the
// ones `'auto'` picks for this table's columns: strings and dates.
const features = tableFeatures({
  columnFilteringFeature,
  columnPinningFeature,
  columnVisibilityFeature,
  rowExpandingFeature,
  rowPaginationFeature,
  rowSelectionFeature,
  rowSortingFeature,
  filteredRowModel: createFilteredRowModel(),
  sortedRowModel: createSortedRowModel(),
  paginatedRowModel: createPaginatedRowModel(),
  expandedRowModel: createExpandedRowModel(),
  filterFns: { includesString: filterFn_includesString, inDateRange: filterFn_inDateRange },
  sortFns: { alphanumeric: sortFn_alphanumeric, datetime: sortFn_datetime, text: sortFn_text },
});
const columnHelper = createColumnHelper<typeof features, Row>();

// eslint-disable-next-line @typescript-eslint/no-explicit-any
function valueUpdater<T extends Updater<any>>(updaterOrValue: T, ref: Ref) {
  ref.value = typeof updaterOrValue === 'function' ? updaterOrValue(ref.value) : updaterOrValue;
}

// A date, not the API's string: the table sorts and filters the column as dates.
function toDate(value: string | null | undefined): Date | undefined {
  return value ? new Date(value) : undefined;
}

const dataForTable = computed(() => data || []);

const columns = columnHelper.columns([
  columnHelper.display({
    id: 'select',
    header: ({ table }) =>
      h(Checkbox, {
        modelValue:
          table.getIsAllPageRowsSelected() ||
          (table.getIsSomePageRowsSelected() && 'indeterminate'),
        'onUpdate:modelValue': (value: CheckboxCheckedState) =>
          table.toggleAllPageRowsSelected(!!value),
        ariaLabel: 'Select all',
      }),
    cell: ({ row }) => {
      return h(Checkbox, {
        modelValue: row.getIsSelected(),
        'onUpdate:modelValue': (value: CheckboxCheckedState) => row.toggleSelected(!!value),
        ariaLabel: 'Select row',
      });
    },
    enableSorting: false,
    enableHiding: false,
  }),
  columnHelper.accessor('title', {
    header: ({ column }) => {
      return h('div', { class: 'flex flex-row items-center gap-2' }, [
        'Nom',
        h(Button, {
          variant: 'ghost',
          onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
          label: 'sort',
          size: 'xs',
        }),
      ]);
    },
    cell: ({ row }) => h('div', { class: 'lowercase font-medium' }, row.getValue('title')),
  }),
  columnHelper.accessor((landTask) => toDate(landTask.startDate), {
    id: 'startDate',
    header: ({ column }) =>
      h('div', { class: 'flex flex-row items-center gap-2' }, [
        'Début',
        h(Button, {
          variant: 'ghost',
          onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
          label: 'sort',
          size: 'xs',
        }),
      ]),
    cell: ({ row }) => {
      const startDate = toDate(row.original.startDate);
      const formatted = startDate ? d(startDate, 'short') : '';

      return h('div', { class: '' }, formatted);
    },
  }),
  columnHelper.accessor((landTask) => toDate(landTask.dueDate), {
    id: 'dueDate',
    header: ({ column }) =>
      h('div', { class: 'flex flex-row items-center gap-2' }, [
        'Échéance',
        h(Button, {
          variant: 'ghost',
          onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
          icon: 'sort-icon',
          size: 'xs',
        }),
      ]),
    cell: ({ row }) => {
      const dueDate = toDate(row.original.dueDate);
      const formatted = dueDate ? d(dueDate, 'short') : '';

      return h('div', { class: '' }, formatted);
    },
  }),
  columnHelper.accessor('uuid', {
    header: ({ column }) => h('div', { class: 'flex flex-row items-center gap-2' }, ['UUID']),
    cell: ({ row }) => {
      return h('div', { class: 'truncate w-30' }, row.getValue('uuid'));
    },
  }),
  columnHelper.display({
    id: 'actions',
    enableHiding: false,
    cell: ({ row }) => {
      const landTask = row.original;
      return h(
        'div',
        { class: 'relative' },
        h(
          DropdownMenuTeraLandTaskMain,
          {
            landTask,
          },
          {
            default: () =>
              h(Button, {
                label: 'ellipsis-vertical',
                size: 'sm',
                variant: 'ghost',
              }),
          },
        ),
      );
    },
  }),
]);

const sorting = ref<SortingState>([]);
const columnFilters = ref<ColumnFiltersState>([]);
const columnVisibility = ref<ColumnVisibilityState>({});
const rowSelection = ref<RowSelectionState>({});
const expanded = ref<ExpandedState>({});

const table = useTable({
  features,
  data: dataForTable,
  columns,
  onSortingChange: (updaterOrValue) => valueUpdater(updaterOrValue, sorting),
  onColumnFiltersChange: (updaterOrValue) => valueUpdater(updaterOrValue, columnFilters),
  onColumnVisibilityChange: (updaterOrValue) => valueUpdater(updaterOrValue, columnVisibility),
  onRowSelectionChange: (updaterOrValue) => valueUpdater(updaterOrValue, rowSelection),
  onExpandedChange: (updaterOrValue) => valueUpdater(updaterOrValue, expanded),
  state: {
    get sorting() {
      return sorting.value;
    },
    get columnFilters() {
      return columnFilters.value;
    },
    get columnVisibility() {
      return columnVisibility.value;
    },
    get rowSelection() {
      return rowSelection.value;
    },
    get expanded() {
      return expanded.value;
    },
    columnPinning: {
      start: ['state'],
      end: [],
    },
  },
});

const isDialogForTaskVisible = ref(false);
const currentLandTask = ref<Row>();

function openDialog(landTask: Row) {
  currentLandTask.value = landTask;
  isDialogForTaskVisible.value = true;
}
</script>

<style lang="css" scoped></style>
