import type frFr from './fr-FR';

export default {
  title: 'Favorites',
  count: 'No saved space | 1 saved space | {count} saved spaces',
  local_only: 'Your favorites are saved on this device only.',
  error: 'Unable to load your favorites.',
  empty: {
    title: 'No favorites yet',
    description: 'Browse the spaces and add some to your favorites.',
    action: 'Browse the spaces',
  },
  unavailable: {
    message:
      'One of your favorites is no longer available. | {count} of your favorites are no longer available.',
    action: 'Remove them from my favorites',
  },
} satisfies typeof frFr;
