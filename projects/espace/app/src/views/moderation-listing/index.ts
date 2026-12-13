/** A listing waiting for moderation: `tab` says whether it is a proposal or a request. */
export const ROUTE_MODERATION_LISTING = {
  path: '/moderation/:tab(proposals|requests)/:uuid',
  component: () => import('./View.vue'),
  name: 'moderation-listing',
} as const;
