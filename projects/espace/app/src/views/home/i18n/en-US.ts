import type frFr from './fr-FR';

export default {
  hero: {
    title: 'Growing something beautiful together.',
    description: 'Land looking for hands, gardeners looking for land: espace brings them together.',
  },
  start: {
    title: 'How would you like to start?',
    share: {
      title: 'I have space to share',
      description: 'See who is looking for land',
    },
    search: {
      title: "I'm looking for a space",
      description: 'See the spaces on offer',
    },
  },
  how: {
    title: 'How it works',
    discover: {
      title: '1. Discover',
      description: 'Browse the spaces on offer and the space requests near you.',
    },
    connect: {
      title: '2. Meet',
      description: 'Find the person whose project or land matches yours.',
    },
    grow: {
      title: '3. Grow',
      description: 'Bring the land to life together, each getting something out of it.',
    },
  },
  latest: {
    title: 'Latest spaces',
    see_all: 'See all',
    empty: 'No space available at the moment.',
    error: 'Unable to load the latest spaces.',
  },
} satisfies typeof frFr;
