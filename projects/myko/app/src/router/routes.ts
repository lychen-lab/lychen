import type { RouteRecordRaw } from 'vue-router';

import type { Auth } from '@/auth';
import { ROUTE_HOME } from '@/views/home';
import { ROUTE_LABELS } from '@/views/labels';
import { ROUTE_LOG_NEW_BATCH } from '@/views/log-batch';
import { ROUTE_LOG_DETAIL } from '@/views/log-detail';
import { ROUTE_LOG_EDIT, ROUTE_LOG_NEW } from '@/views/log-form';
import { ROUTE_LOGS } from '@/views/logs';
import { ROUTE_MORE } from '@/views/more';
import { ROUTES_PROVISIONAL } from '@/views/provisional';
import { ROUTE_SCAN } from '@/views/scan';
import { ROUTE_SIGN_IN } from '@/views/sign-in';
import { ROUTE_STRAIN_EDIT, ROUTE_STRAIN_NEW } from '@/views/strain-form';
import { ROUTE_STRAINS } from '@/views/strains';
import { ROUTE_ZONE_EDIT, ROUTE_ZONE_NEW } from '@/views/zone-form';
import { ROUTE_ZONES } from '@/views/zones';

import { ROUTE_NAME } from './routeNames';

/**
 * Every screen needs a signed-in user, except the sign-in screen itself. How an anonymous visitor
 * is stopped depends on the auth in use (`Auth.protectedRouteMeta`), hence a function.
 */
export function createRoutes(auth: Auth): RouteRecordRaw[] {
  return [
    {
      path: '/',
      component: () => import('@/layouts/main/LayoutMain.vue'),
      meta: auth.protectedRouteMeta,
      children: [
        ROUTE_HOME,
        ROUTE_LOGS,
        ROUTE_LOG_NEW,
        ROUTE_LOG_NEW_BATCH,
        ROUTE_LOG_DETAIL,
        ROUTE_LOG_EDIT,
        ROUTE_LABELS,
        ROUTE_SCAN,
        ROUTE_MORE,
        ROUTE_ZONES,
        ROUTE_ZONE_NEW,
        ROUTE_ZONE_EDIT,
        ROUTE_STRAINS,
        ROUTE_STRAIN_NEW,
        ROUTE_STRAIN_EDIT,
        ...ROUTES_PROVISIONAL,
      ],
    },
    ROUTE_SIGN_IN,
    {
      // What a printed label's QR code opens: `<app origin>/l/<log uuid>`. This path must never
      // change, labels are printed (and later engraved): it only forwards to the log's page,
      // which asks to sign in first if need be.
      path: '/l/:uuid',
      name: ROUTE_NAME.LogQrEntry,
      redirect: (to) => ({ name: ROUTE_NAME.LogDetail, params: { uuid: to.params.uuid } }),
    },
    {
      path: '/:pathMatch(.*)*',
      // `params: {}`: a redirect to a named route keeps the params of the path it leaves, here
      // `pathMatch`, which Home does not have (Vue Router warns and drops it).
      redirect: { name: ROUTE_NAME.Home, params: {} },
    },
  ];
}
