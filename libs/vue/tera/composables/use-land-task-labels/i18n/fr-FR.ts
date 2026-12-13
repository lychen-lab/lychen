import {
  LAND_TASK_STATE,
  type LandTaskState,
} from '@lychen/typescript-front-model-business/land/LandTask';

// Typed on the front model's states: a state without its label is a type error.
const state: Record<LandTaskState, string> = {
  [LAND_TASK_STATE.ToBeDone]: 'à faire',
  [LAND_TASK_STATE.InProgress]: 'en cours',
  [LAND_TASK_STATE.Done]: 'terminé',
};

export default {
  property: {
    state,
    title: {
      label: 'Titre',
    },
  },
  action: {
    create: {
      label: 'Créer la tâche',
      success: {
        message: 'Tâche créée',
      },
      error: {
        message: 'Erreur lors de la création de la tâche',
      },
      pending: {
        message: 'Création de la tâche en cours',
      },
    },
    update: {
      label: 'Mettre à jour la tâche',
      success: {
        message: 'Tâche mise à jour',
      },
      error: {
        message: 'Erreur lors de la mise à jour de la tâche',
      },
      pending: {
        message: 'Mise à jour de la tâche',
      },
    },
    delete: {
      label: 'Supprimer la tâche',
      success: {
        message: 'Tâche supprimée',
      },
      error: {
        message: 'Erreur lors de la suppression de la tâche',
      },
      pending: {
        message: 'Suppression de la tâche',
      },
    },
  },
};
