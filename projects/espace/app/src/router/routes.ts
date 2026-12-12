import type { RouteRecordRaw } from 'vue-router';
import { ROUTE_HOME } from '@/views/home';
import { ROUTE_LAND_PROPOSALS } from '@/views/land-proposals';
import { ROUTE_LAND_REQUESTS } from '@/views/land-requests';
import { ROUTE_FAVORITES } from '@/views/favorites';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import { ROUTE_LAND_REQUEST } from '@/views/land-request';
import type { ZitadelAuth } from '@lychen/vue-zitadel/createZitadelAuth';

/** The screens of the layout need a signed-in user: an anonymous visitor goes to sign in first. */
export function createRoutes(auth: ZitadelAuth): RouteRecordRaw[] {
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
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      redirect: ROUTE_HOME,
    },
  ];
}
