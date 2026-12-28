import type frFr from './fr-FR';

export default {
  back: 'My spaces',
  load_error: 'This listing could not be loaded. It may no longer exist.',
  rejected_title: 'Moderation sent this listing back to you',
  rejected_hint: 'Fix it, then submit it again.',
  state_hint: {
    draft: 'A draft only you can see. Submit it to have it checked, then published.',
    verification: 'Moderation is checking your listing before publishing it.',
    published: 'Your listing is visible to everyone.',
    archived: 'Your listing is no longer visible.',
  },
  surface_total: 'Total surface',
  surface_to_share: 'Surface to share',
  city: 'City',
  altitude: 'Altitude',
  activities: 'Activities',
  no_activity: 'No activity chosen.',
  edit: 'Edit',
  submit: 'Submit to moderation',
  archive: 'Archive',
  delete: 'Delete',
  view_public: 'See the public listing',
  cancel: 'Cancel',
  archive_title: 'Archive “{title}”?',
  archive_description:
    'The listing will no longer be visible nor checked. Archiving is final: to offer it again, create a new listing.',
  archive_confirm: 'Archive',
  delete_title: 'Delete “{title}”?',
  delete_description: 'The listing will be deleted for good.',
  delete_confirm: 'Delete',
  conflict:
    'This listing changed state in the meantime: it has just been reloaded, check where it stands.',
  has_contacts:
    'People have contacted you about this listing: it cannot be deleted, as their messages would go with it. Once archived, no one sees it any more.',
  not_yours: 'This listing is not yours: only its owner can submit, archive or delete it.',
  error: 'The operation failed. Try again.',
  photo_conflict: 'Photos only change on a draft: this listing was submitted or archived.',
  photo_refused: 'This photo was refused: a JPEG, PNG or WebP of 5 MB at most, 10 photos at most.',
  photo_error: 'The photo could not be uploaded. Try again.',
} satisfies typeof frFr;
