import type frFr from './fr-FR';

export default {
  back: 'My requests',
  load_error: 'This request could not be loaded. It may no longer exist.',
  rejected_title: 'Moderation sent this request back to you',
  rejected_hint: 'Fix it, then submit it again.',
  state_hint: {
    draft: 'A draft only you can see. Submit it to have it validated, then published.',
    pending_validation: 'Moderation is checking your request before publishing it.',
    active: 'Your request is visible to the owners of spaces.',
    archived: 'Your request is no longer visible.',
  },
  minimal_surface: 'Minimal surface',
  city: 'City',
  activities: 'Activities',
  no_activity: 'No activity chosen.',
  edit: 'Edit',
  submit: 'Submit to moderation',
  archive: 'Archive',
  delete: 'Delete',
  view_public: 'See the public request',
  cancel: 'Cancel',
  archive_title: 'Archive “{title}”?',
  archive_description:
    'The request will no longer be visible nor checked. Archiving is final: to look again, create a new request.',
  archive_confirm: 'Archive',
  delete_title: 'Delete “{title}”?',
  delete_description: 'The request will be deleted for good.',
  delete_confirm: 'Delete',
  conflict:
    'This request changed state in the meantime: it has just been reloaded, check where it stands.',
  not_yours: 'This request is not yours: only its author can submit, archive or delete it.',
  error: 'The operation failed. Try again.',
} satisfies typeof frFr;
