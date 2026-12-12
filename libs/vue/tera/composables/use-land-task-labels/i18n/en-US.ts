import {
  LAND_TASK_STATE,
  type LandTaskState,
} from '@lychen/typescript-front-model-business/land/LandTask';
import type frFr from './fr-FR';

// Typed on the front model's states: a state without its label is a type error.
const state: Record<LandTaskState, string> = {
  [LAND_TASK_STATE.ToBeDone]: 'to be done',
  [LAND_TASK_STATE.InProgress]: 'in progress',
  [LAND_TASK_STATE.Done]: 'done',
};

export default {
  property: {
    state,
    title: {
      label: 'Title',
    },
  },
  action: {
    create: {
      label: 'Create the task',
      success: {
        message: 'Task created',
      },
      error: {
        message: 'Error while creating the task',
      },
      pending: {
        message: 'Creating the task',
      },
    },
    update: {
      label: 'Update the task',
      success: {
        message: 'Task updated',
      },
      error: {
        message: 'Error while updating the task',
      },
      pending: {
        message: 'Updating the task',
      },
    },
    delete: {
      label: 'Delete the task',
      success: {
        message: 'Task deleted',
      },
      error: {
        message: 'Error while deleting the task',
      },
      pending: {
        message: 'Deleting the task',
      },
    },
  },
} satisfies typeof frFr;
