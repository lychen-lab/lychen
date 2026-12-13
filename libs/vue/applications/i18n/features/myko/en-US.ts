import type frFr from './fr-FR';

export default {
  mycologist: {
    title: 'Mycologist',
    feature: {
      culture_management: {
        title: 'Culture Management',
        description: 'Manage and organize your cultivation spaces: logs, bales, soils, and more.',
      },
      planning: {
        title: 'Planning',
        description: 'Plan your cultivations: preparation, inoculant, lifecycle, harvest.',
      },
      interventions_logging: {
        title: 'Intervention Logging',
        description: 'Record your actions to ensure traceability and analyze your practices.',
      },
      data_analysis: {
        title: 'Data Analysis',
        description: 'Share and analyze your data to optimize your results.',
      },
    },
  },
  professional: {
    title: 'Professional Mycologist',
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
