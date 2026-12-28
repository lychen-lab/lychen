export const ROUTE_LAND_REQUEST_NEW = {
  path: '/my-land-requests/new',
  component: () => import('./View.vue'),
  name: 'land-request-new',
} as const;

export const ROUTE_LAND_REQUEST_EDIT = {
  path: '/my-land-requests/:uuid/edit',
  component: () => import('./View.vue'),
  name: 'land-request-edit',
} as const;
