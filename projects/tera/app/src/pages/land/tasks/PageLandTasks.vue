<template>
  <section class="flex flex-col">
    <Tabs
      v-model="selectedTab"
      default-value="list"
      class="flex flex-col gap-2"
    >
      <TabsList class="flex flex-row justify-between md:justify-start">
        <TabsTrigger value="list"><IconList /> Liste </TabsTrigger>
        <TabsTrigger value="kanban"><IconKanban /> Tableau </TabsTrigger>
      </TabsList>

      <TabsContent
        value="list"
        class="flex flex-col gap-6"
      >
        <template
          v-for="{ state, landTasks } in landTasksByState"
          :key="state"
        >
          <DataTableTeraLandTask
            v-if="landTasks"
            :data="landTasks.member"
            :state="state"
            :total-items="landTasks.totalItems"
          />
        </template>
      </TabsContent>
      <TabsContent value="kanban">
        <Kanban class="flex flex-col gap-4 md:grid md:grid-cols-3">
          <KanbanColumn
            v-for="{ state, landTasks } in landTasksByState"
            :key="state"
            :state="state"
            :total-items="landTasks?.totalItems"
            class="h-full"
          >
            <template #state>
              <BadgeTeraLandTaskState :state />
            </template>
            <template
              v-if="state === LAND_TASK_STATE.ToBeDone"
              #actions
            >
              <DialogTeraLandTaskCreate
                v-if="landUuid"
                :land-uuid="landUuid"
              >
                <Button
                  variant="ghost"
                  size="xs"
                >
                  <template #icon><IconPlus /></template
                ></Button>
              </DialogTeraLandTaskCreate>
            </template>
            <template v-if="landTasks">
              <KanbanItem
                v-for="landTask in landTasks.member"
                :key="landTask.uuid"
                :state="state"
              >
                <CardTeraLandTask
                  :land-task="landTask"
                  no-state
                  class="cursor-pointer"
                  @click="openDialog(landTask)"
                />
              </KanbanItem>
            </template>
          </KanbanColumn>
        </Kanban>
      </TabsContent>
      <TabsContent value="gantt">
        <SectionDevelopmentInProgress />
        <!--<Gantt
          :tasks="[
            { id: 1, name: 'Task A', start: '2025-03-01', end: '2025-03-05' },
            { id: 2, name: 'Task B', start: '2025-03-03', end: '2025-03-10' },
          ]"
        />-->
      </TabsContent>
    </Tabs>
    <DialogTeraLandTaskUpdate
      v-if="land && currentLandTask"
      v-model:open="isDialogForTaskVisible"
      :land-task="currentLandTask"
    />
  </section>
</template>

<script lang="ts" setup>
import { INJECTION_KEY_LAND } from '@/layouts/land-layout';
import CardTeraLandTask from '@lychen/vue-business-tera-core/land-task/components/card/CardTeraLandTask.vue';
import { useGetLandTask } from '@lychen/vue-business-tera-api/endpoints/land-task/get-land-task';
import { useGetLandTasks } from '@lychen/vue-business-tera-api/endpoints/land-task/get-land-tasks';
import Button from '@lychen/vue-components-core/button/Button.vue';
import Kanban from '@lychen/vue-components-extra/kanban/Kanban.vue';
import KanbanColumn from '@lychen/vue-components-extra/kanban/KanbanColumn.vue';
import { computed, inject, watch, ref, provide, onMounted } from 'vue';
import KanbanItem from '@lychen/vue-components-extra/kanban/KanbanItem.vue';
import { Tabs, TabsList, TabsTrigger } from '@lychen/vue-components-core/tabs';
import TabsContent from '@lychen/vue-components-core/tabs/TabsContent.vue';
import DataTableTeraLandTask from '@lychen/vue-business-tera-core/land-task/components/data-table/DataTableTeraLandTask.vue';
import BadgeTeraLandTaskState from '@lychen/vue-business-tera-core/land-task/components/badges/state/BadgeTeraLandTaskState.vue';
import DialogTeraLandTaskUpdate from '@lychen/vue-business-tera-core/land-task/components/dialogs/update/DialogTeraLandTaskUpdate.vue';
import DialogTeraLandTaskCreate from '@lychen/vue-business-tera-core/land-task/components/dialogs/create/DialogTeraLandTaskCreate.vue';
import { LAND_TASK_STATE } from '@lychen/vue-business-tera-core/land-task/immutable/landTaskState';
import SectionDevelopmentInProgress from '@lychen/vue-components-app/section-development-in-progress/SectionDevelopmentInProgress.vue';
import { whenever } from '@vueuse/core';
import { useRoute } from 'vue-router';
import { INJECTKEY_DIALOG_LAND_TASK_UPDATE_LAND } from '@lychen/vue-business-tera-core/land-task/components/dialogs/update';
import IconPlus from '@lychen/vue-icons/IconPlus.vue';
import IconKanban from '@lychen/vue-icons/IconKanban.vue';
import IconList from '@lychen/vue-icons/IconList.vue';

const land = inject(INJECTION_KEY_LAND);
provide(INJECTKEY_DIALOG_LAND_TASK_UPDATE_LAND, land);

const landUuid = computed(() => land?.value?.uuid);

// One list per state, in the order of the workflow.
const lists = Object.values(LAND_TASK_STATE).map((state) => {
  const { data } = useGetLandTasks(() =>
    landUuid.value ? { land: landUuid.value, state, 'order[dueDate]': 'asc' } : undefined,
  );
  return { state, data };
});
const landTasksByState = computed(() =>
  lists.map(({ state, data }) => ({ state, landTasks: data.value })),
);

const isDialogForTaskVisible = ref(false);

interface OpenedLandTask {
  uuid: string;
  title?: string | null;
  createdAt?: string | null;
}

const currentLandTask = ref<OpenedLandTask>();

function openDialog(landTask: OpenedLandTask) {
  currentLandTask.value = landTask;
  isDialogForTaskVisible.value = true;
}

// A link to a task opens it, once: the dialog writes the uuid of each task it shows in the URL too.
const { taskId } = useRoute().query;
const { data: linkedLandTask } = useGetLandTask(typeof taskId === 'string' ? taskId : undefined);

whenever(linkedLandTask, openDialog, { immediate: true, once: true });

// Local Storage Logic
const localStorageKey = 'selected-land-tasks-tab';
const selectedTab = ref<string>('list');

onMounted(() => {
  const storedTab = localStorage.getItem(localStorageKey);
  if (storedTab) {
    selectedTab.value = storedTab;
  }
});

watch(selectedTab, (newTab) => {
  localStorage.setItem(localStorageKey, newTab);
});
</script>

<style lang="css" scoped></style>
