import type frFr from './fr-FR';

export default {
  title: 'Photos ({count}/{max})',
  hint: 'The first photo is the listing’s cover. JPEG, PNG or WebP, {size} MB at most.',
  empty: 'No photo yet.',
  add: 'Add photos',
  cover: 'Cover',
  photo_alt: 'Photo {position}',
  move_before: 'Move photo {position} forward',
  move_after: 'Move photo {position} back',
  remove: 'Remove photo {position}',
  uploading: 'Uploading…',
  rejected_type: '{name} is not a JPEG, PNG or WebP.',
  rejected_size: '{name} is over {size} MB.',
  rejected_count: 'A listing has {max} photos at most: {count} file(s) left out.',
} satisfies typeof frFr;
