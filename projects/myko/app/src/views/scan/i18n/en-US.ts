import type frFr from './fr-FR';

export default {
  title: 'Scan',
  camera: 'Rear camera',
  starting: 'Starting the camera…',
  aim: 'Aim at the QR code of a label.',
  not_myko: 'This QR code is not a Myko label: {content}',
  problem_denied:
    'Access to the camera is denied. Allow it in the browser’s settings for this site, then try again.',
  'problem_no-camera': 'No usable camera was found on this device.',
  problem_busy: 'The camera does not start: another app may be using it. Close it, then try again.',
  problem_insecure: 'The camera is only available on a secure page (HTTPS).',
  problem_unsupported: 'This browser cannot read QR codes with the camera.',
  problem_unknown: 'The camera cannot be used.',
  retry: 'Try again',
  search: 'Find a log by its label',
  search_placeholder: 'B-012',
  search_error: 'Could not search the logs.',
  search_empty: 'No log has this label.',
} satisfies typeof frFr;
