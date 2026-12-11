import { requireModerator } from '@/composables/useModerator';
import { ROUTE_HOME } from '@/views/home';

/** A listing waiting for moderation: `tab` says whether it is a proposal or a request. */
export const ROUTE_MODERATION_LISTING = {
  path: '/moderation/:tab(proposals|requests)/:uuid',
  component: () => import('./View.vue'),
  name: 'moderation-listing',
  beforeEnter: requireModerator(ROUTE_HOME.name),
} as const;
