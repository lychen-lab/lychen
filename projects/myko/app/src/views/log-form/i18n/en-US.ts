import type frFr from './fr-FR';

export default {
  new_title: 'New log',
  edit_title: 'Edit log',
  load_error: 'The form could not be loaded. Try again, or go back to the list.',
  back: 'Back to logs',
  label_taken: 'You already have a log with this label.',
  error_fields: 'The log was not saved: check the fields marked.',
  error: 'The log could not be saved. Try again.',
  delete: 'Delete',
  cancel: 'Cancel',
  confirm_delete: 'Delete log',
  title_delete: 'Delete “{label}”?',
  description_delete:
    'The log will be deleted for good, with its inoculation, its journal and its harvests.',
  delete_refused: 'This log cannot be deleted: other data depends on it.',
  delete_error: 'The log could not be deleted. Try again.',
} satisfies typeof frFr;
