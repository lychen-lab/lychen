import type { InjectionKey, Ref } from 'vue';

// The land of the task: the dialog shows its name, and needs nothing else of it.
export const INJECTKEY_DIALOG_LAND_TASK_UPDATE_LAND = Symbol() as InjectionKey<
  Ref<{ name?: string | null } | undefined> | undefined
>;
