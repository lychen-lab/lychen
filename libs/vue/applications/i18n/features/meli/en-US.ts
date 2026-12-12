import type frFr from './fr-FR';

export default {
  beekeeper: {
    title: 'Beekeeper',
    feature: {
      apiary_management: {
        title: 'Apiary Management',
        description: 'Organize your apiaries and track your productions, harvests, and tasks.',
      },
      task_management: {
        title: 'Task Management',
        description: 'Plan your tasks for efficient apiary management.',
      },
      interventions_logging: {
        title: 'Intervention Logging',
        description: 'Record your actions to ensure optimal traceability.',
      },
      data_analysis: {
        title: 'Data Analysis',
        description: 'Share and analyze your data for better control of your activities.',
      },
      vitality_tracking: {
        title: 'Vitality Tracking',
        description: 'Monitor the health of your colonies: parasites, predators, environment.',
      },
    },
  },
  professional: {
    title: 'Professional Beekeeper',
    feature: {
      certifications: {
        title: 'Certifications',
        description: 'Manage your certifications and inspections to ensure quality.',
      },
      marketing: {
        title: 'Marketing',
        description: 'Organize the sale of your products (AMAP, markets, producer stores).',
      },
    },
  },
} satisfies typeof frFr;
