import type frFr from './fr-FR';

export default {
  citizen: {
    title: 'Citizen',
    feature: {
      data_exploration: {
        title: 'Data Exploration',
        description: 'Access an interactive map to visualize geolocated data.',
      },
      scientific_projects: {
        title: 'Scientific Projects',
        description: 'Participate in local surveys guided by experts.',
      },
      education: {
        title: 'Education and Awareness',
        description: 'Learn to identify species or collect data with the help of guides.',
      },
      collaboration: {
        title: 'Collaboration with Scientists',
        description: 'Interact with experts and participate in local events.',
      },
    },
  },
  scientist: {
    title: 'Scientist',
    feature: {
      data_access: {
        title: 'Data Access',
        description: 'Search and download geolocated data for your research.',
      },
      knowledge_sharing: {
        title: 'Knowledge Sharing',
        description: 'Publish your studies and articles in a dedicated space.',
      },
      data_management: {
        title: 'Data Management',
        description: 'Organize and archive your research data on a secure platform.',
      },
      advanced_analysis: {
        title: 'Advanced Analysis',
        description: 'Use interactive tools to compare data across specific periods or regions.',
      },
    },
  },
} satisfies typeof frFr;
