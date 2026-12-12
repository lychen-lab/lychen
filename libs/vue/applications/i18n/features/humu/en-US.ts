import type frFr from './fr-FR';

export default {
  citizen: {
    title: 'Citizen',
    feature: {
      compost_management: {
        title: 'Compost Management',
        description: 'Track your composting activities and manage your worm composter.',
      },
      reporting: {
        title: 'Reporting',
        description: 'Report a full compost bin or an empty mulch container.',
      },
      resource_sharing: {
        title: 'Resource Sharing',
        description: 'Donate or share worm compost with other citizens.',
      },
    },
  },
  farmer: {
    title: 'Farmer',
    feature: {
      resource_utilization: {
        title: 'Resource Utilization',
        description: 'Access a network of local composters to obtain compost.',
      },
      impact_tracking: {
        title: 'Impact Tracking',
        description: 'Log the effects of compost usage on your crops.',
      },
    },
  },
  community: {
    title: 'Community',
    feature: {
      compost_zone_supervision: {
        title: 'Composting Zone Supervision',
        description: 'View the status of composting zones across the area.',
      },
      waste_analytics: {
        title: 'Biowaste Analytics',
        description: 'Access statistics on biowaste management.',
      },
      public_engagement: {
        title: 'Public Engagement',
        description: 'Organize events to promote composting.',
      },
    },
  },
} satisfies typeof frFr;
