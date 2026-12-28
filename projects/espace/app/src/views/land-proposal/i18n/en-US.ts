import type frFr from './fr-FR';

export default {
  not_found: 'This space does not exist or is no longer available.',
  error: 'Unable to load this space.',
  not_published: 'Not published: only you can see it',
  surface_to_share: 'to share',
  surface_total: 'in total',
  altitude: 'altitude',
  about: 'About the space',
  activities: 'Possible activities',
  contact: {
    action: 'Contact the owner',
    title: 'Write to {name}',
    owner: 'the owner',
    description:
      'Introduce yourself and say what you would like to grow: {name} reads this message before answering. The conversation opens if they accept.',
    introduction: 'Your message',
    placeholder: 'Hello, I am looking for a vegetable garden to…',
    too_short: '{min} characters at least.',
    too_long: '{max} characters at most.',
    cancel: 'Cancel',
    send: 'Send the request',
    see_messages: 'See my messages',
    error: {
      already: 'You are already in contact about this space.',
      too_many: 'You sent many requests today: try again tomorrow.',
      unavailable: 'This space is no longer available.',
      error: 'Your request was not sent. Try again.',
    },
  },
} satisfies typeof frFr;
