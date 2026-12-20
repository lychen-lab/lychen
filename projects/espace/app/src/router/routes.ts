import type { RouteRecordRaw } from 'vue-router';
import { requireModerator } from '@/composables/useModerator';
import { ROUTE_HOME } from '@/views/home';
import { ROUTE_LAND_PROPOSALS } from '@/views/land-proposals';
import { ROUTE_LAND_REQUESTS } from '@/views/land-requests';
import { ROUTE_FAVORITES } from '@/views/favorites';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import { ROUTE_LAND_REQUEST } from '@/views/land-request';
import { ROUTE_MODERATION } from '@/views/moderation';
import { ROUTE_MODERATION_LISTING } from '@/views/moderation-listing';
import { ROUTE_MY_LAND_PROPOSALS } from '@/views/my-land-proposals';
import { ROUTE_MY_LAND_PROPOSAL } from '@/views/my-land-proposal';
import { ROUTE_LAND_PROPOSAL_EDIT, ROUTE_LAND_PROPOSAL_NEW } from '@/views/land-proposal-form';
import { ROUTE_MY_LAND_REQUESTS } from '@/views/my-land-requests';
import { ROUTE_MY_LAND_REQUEST } from '@/views/my-land-request';
import { ROUTE_LAND_REQUEST_EDIT, ROUTE_LAND_REQUEST_NEW } from '@/views/land-request-form';
import type { ZitadelAuth } from '@lychen/vue-zitadel/createZitadelAuth';

/**
 * The screens of the layout need a signed-in user: an anonymous visitor goes to sign in first.
 * Those of the moderation need a moderator: anyone else goes to the home screen.
 */
export function createRoutes(auth: ZitadelAuth): RouteRecordRaw[] {
  const moderatorsOnly = requireModerator(auth, ROUTE_HOME.name);

  return [
    {
      path: '',
      redirect: ROUTE_HOME,
    },
    {
      path: '/',
      component: () => import('@/layouts/main/LayoutMain.vue'),
      meta: auth.protectedRouteMeta,
      children: [
        ROUTE_HOME,
        ROUTE_LAND_PROPOSALS,
        ROUTE_LAND_REQUESTS,
        ROUTE_FAVORITES,
        ROUTE_LAND_PROPOSAL,
        ROUTE_LAND_REQUEST,
        { ...ROUTE_MODERATION, beforeEnter: moderatorsOnly },
        { ...ROUTE_MODERATION_LISTING, beforeEnter: moderatorsOnly },
        ROUTE_MY_LAND_PROPOSALS,
        ROUTE_LAND_PROPOSAL_NEW,
        ROUTE_MY_LAND_PROPOSAL,
        ROUTE_LAND_PROPOSAL_EDIT,
        ROUTE_MY_LAND_REQUESTS,
        ROUTE_LAND_REQUEST_NEW,
        ROUTE_MY_LAND_REQUEST,
        ROUTE_LAND_REQUEST_EDIT,
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      redirect: ROUTE_HOME,
    },
  ];
}
