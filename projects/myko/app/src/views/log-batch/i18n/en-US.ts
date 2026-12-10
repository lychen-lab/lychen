import type frFr from './fr-FR';

export default {
  title: 'Batch creation',
  load_error: 'The form could not be loaded. Try again later.',
  progress: '{done} of {total}',
  created: 'No log created. | {count} log created. | {count} logs created.',
  failed: '{count} failed:',
  failure: {
    label_taken: 'Not created: you already have a log with this label.',
    refused: 'Not created: {detail}',
    not_inoculated: 'Created, but not inoculated. {detail}',
    failed: 'Not created: the connection or the API failed.',
  },
  see_logs: 'See the logs',
  again: 'Create another series',
} satisfies typeof frFr;
