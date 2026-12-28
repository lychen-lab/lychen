export const ROUTE_MY_LAND_REQUEST = {
  path: '/my-land-requests/:uuid',
  component: () => import('./View.vue'),
  name: 'my-land-request',
} as const;
