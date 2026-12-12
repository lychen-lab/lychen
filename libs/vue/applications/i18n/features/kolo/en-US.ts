import type frFr from './fr-FR';

export default {
  citizen: {
    title: 'Citizen',
    feature: {
      store_discovery: {
        title: 'Store Discovery',
        description: 'Locate producer stores using an interactive map.',
      },
      product_reservation: {
        title: 'Product Reservation',
        description: 'Reserve your products online and schedule pickups.',
      },
      community_engagement: {
        title: 'Community Engagement',
        description: 'Participate in local initiatives and solidarity projects.',
      },
    },
  },
  producer: {
    title: 'Producer',
    feature: {
      store_management: {
        title: 'Store Management',
        description: 'Create and manage your store: products, inventory, promotions.',
      },
      communication: {
        title: 'Communication',
        description: 'Directly communicate with your customers and partners.',
      },
      certification_management: {
        title: 'Certification Management',
        description: 'Ensure the traceability and compliance of your products.',
      },
    },
  },
  community: {
    title: 'Community',
    feature: {
      local_economy_support: {
        title: 'Local Economy Support',
        description: 'Promote local products and encourage their consumption.',
      },
      data_visualization: {
        title: 'Data Visualization',
        description: 'Analyze the economic and environmental impact of stores in the area.',
      },
    },
  },
} satisfies typeof frFr;
