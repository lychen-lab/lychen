import type { RouteRecordRaw } from 'vue-router';
import { ROUTE_HOME } from '@/views/home';
import { ROUTE_LAND_PROPOSALS } from '@/views/land-proposals';
import { ROUTE_LAND_REQUESTS } from '@/views/land-requests';
import { ROUTE_FAVORITES } from '@/views/favorites';
import { ROUTE_CHATS } from '@/views/chats';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import { ROUTE_LAND_REQUEST } from '@/views/land-request';
import { ROUTE_CHAT } from '@/views/chat';
import { ROUTE_MY_LAND_PROPOSALS } from '@/views/my-land-proposals';
import { ROUTE_MY_LAND_PROPOSAL } from '@/views/my-land-proposal';
import { ROUTE_LAND_PROPOSAL_EDIT, ROUTE_LAND_PROPOSAL_NEW } from '@/views/land-proposal-form';
import zitadelAuth from '@lychen/vue-zitadel/ZitadelAuth';

const routes: RouteRecordRaw[] = [
  {
    path: '',
    redirect: ROUTE_HOME,
  },
  {
    path: '/',
    component: () => import('@/layouts/main/LayoutMain.vue'),
    meta: {
      authName: zitadelAuth.oidcAuth.authName,
    },
    children: [
      ROUTE_HOME,
      ROUTE_LAND_PROPOSALS,
      ROUTE_LAND_REQUESTS,
      ROUTE_FAVORITES,
      ROUTE_CHATS,
      ROUTE_LAND_PROPOSAL,
      ROUTE_LAND_REQUEST,
      ROUTE_CHAT,
      ROUTE_MY_LAND_PROPOSALS,
      ROUTE_LAND_PROPOSAL_NEW,
      ROUTE_MY_LAND_PROPOSAL,
      ROUTE_LAND_PROPOSAL_EDIT,
    ],
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: ROUTE_HOME,
  },
];

export default routes;
