/**
 * Espace's own privacy policy: unlike the other websites, it sends visitors to forms (Tally)
 * and to an app with accounts, which the shared policy of the static sites does not cover.
 */
export const ROUTE_PRIVACY_POLICY = {
  path: 'privacy-policy',
  component: () => import('./View.vue'),
  name: 'privacy-policy',
} as const;
