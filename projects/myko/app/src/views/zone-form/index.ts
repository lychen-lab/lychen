import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_ZONE_NEW = {
  path: '/zones/new',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.ZoneNew,
} as const;

export const ROUTE_ZONE_EDIT = {
  path: '/zones/:uuid/edit',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.ZoneEdit,
} as const;
