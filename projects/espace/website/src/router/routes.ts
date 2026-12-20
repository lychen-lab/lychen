import type { RouteRecordRaw } from 'vue-router';

import { ROUTE_HOME } from '@/views/home';
import { ROUTE_TERMS_OF_USE } from '@/views/terms-of-use';
import { ROUTE_HOW_IT_WORKS } from '@/views/how-it-works';
import { ROUTE_PRIVACY_POLICY } from '@/views/privacy-policy';
import { ROUTE_SPACE } from '@/views/space';

const routes: RouteRecordRaw[] = [
  {
    path: '',
    component: () => import('@/layouts/TheLayout.vue'),
    children: [
      ROUTE_HOME,
      ROUTE_HOW_IT_WORKS,
      ROUTE_SPACE,
      ROUTE_PRIVACY_POLICY,
      ROUTE_TERMS_OF_USE,
    ],
  },
];

export default routes;
