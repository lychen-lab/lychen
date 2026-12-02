import type frFr from './fr-FR';

export default {
  title: 'Labels',
  zone: 'Logs of a zone',
  zone_placeholder: 'Choose a zone',
  size: 'Size',
  size_standard: 'Standard ({count} per sheet)',
  size_compact: 'Compact ({count} per sheet)',
  count: '{count} label | {count} label | {count} labels',
  print: 'Print',
  choose: 'Choose a zone, or select logs in the list.',
  empty: 'No log to label.',
  no_origin:
    'The app’s address is not configured: a printed QR code would open nothing. Nothing is printed until VITE_MYKO_APP_URL is set.',
  load_error: 'Could not load the logs.',
  qr_title: 'QR code of the log {label}',
  sheet_title: 'Sheet {pageNumber} of {pageCount}',
} satisfies typeof frFr;
