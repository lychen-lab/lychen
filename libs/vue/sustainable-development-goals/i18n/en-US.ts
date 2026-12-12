import type frFr from './fr-FR';

export default {
  title: 'Sustainable Development Goals',
  icon_folder: 'en',
  goal: {
    2: {
      title: 'Zero Hunger',
      description:
        'End hunger, achieve food security, improve nutrition, and promote sustainable agriculture',
      link: {
        href: 'https://www.un.org/sustainabledevelopment/hunger/',
      },
    },
    11: {
      title: 'Sustainable Cities and Communities',
      description: 'Make cities and human settlements inclusive, safe, resilient, and sustainable',
      link: {
        href: 'https://www.un.org/sustainabledevelopment/cities/',
      },
    },
    12: {
      title: 'Responsible Consumption and Production',
      description: 'Ensure sustainable consumption and production patterns',
      link: {
        href: 'https://www.un.org/sustainabledevelopment/sustainable-consumption-production/',
      },
    },
  },
} satisfies typeof frFr;
