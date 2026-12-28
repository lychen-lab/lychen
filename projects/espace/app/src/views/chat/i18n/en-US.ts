import type frFr from './fr-FR';

export default {
  title: 'Conversation',
  back: 'Back',
  with: 'With {name}',
  someone: 'the other party',
  you: 'You',
  see_space: 'See the space',
  not_found: 'This conversation does not exist, or is not yours.',
  error: 'This conversation could not be loaded.',
  messages_error: 'The messages could not be loaded.',
  conversation: 'Messages',
  introduction: 'Introduction',
  older: 'Earlier messages',
  status: {
    owner: {
      requested:
        '{name} would like to grow on your space. Answer by {date}: the conversation opens if you accept.',
      accepted: 'You accepted: talk with {name} to come to an agreement.',
      agreed: '{name} confirmed your agreement.',
      declined: 'You declined this request.',
      cancelled: '{name} withdrew their request.',
      expired: 'This request expired unanswered.',
    },
    requester: {
      requested: 'Your request is waiting for {name} to answer, until {date}.',
      accepted: '{name} accepted: talk to come to an agreement, then confirm it.',
      agreed: 'You confirmed your agreement with {name}.',
      declined: '{name} declined your request.',
      cancelled: 'You withdrew your request.',
      expired: 'Your request expired unanswered.',
    },
  },
  action: {
    accept: 'Accept',
    decline: 'Decline',
    cancel: 'Withdraw my request',
    agree: 'Confirm the agreement',
  },
  confirm: {
    decline: 'Confirm declining',
    cancel: 'Confirm withdrawing',
    agree: 'Yes, we agree',
    back: 'Cancel',
  },
  action_error: {
    conflict: 'The contact changed in the meantime: here is where it stands.',
    not_allowed: 'This action is not yours to take.',
    error: 'The action failed. Try again.',
  },
  send_closed: 'The conversation is closed: your message was not sent.',
  send_error: 'Your message was not sent. Try again.',
  composer: {
    label: 'Your message',
    placeholder: 'Write a message…',
    send: 'Send',
    required: 'Write a message.',
    too_long: '{max} characters at most.',
  },
} satisfies typeof frFr;
