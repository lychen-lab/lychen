import type frFr from './fr-FR';

export default {
  title: 'My messages',
  tabs_label: 'Which contacts',
  tab: {
    all: 'All',
    received: 'Received',
    sent: 'Sent',
  },
  empty: {
    all: 'No contacts yet.',
    received: 'Nobody has contacted you about your spaces yet.',
    sent: 'You have not contacted anyone yet.',
  },
  find_space: 'Find a space',
  error: 'Your messages could not be loaded.',
} satisfies typeof frFr;
