import { createRouter, createWebHistory } from 'vue-router';

import type { ZitadelAuth } from '@lychen/vue-zitadel/createZitadelAuth';

import { createRoutes } from './routes';

export function createAppRouter(auth: ZitadelAuth) {
  return createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: createRoutes(auth),
  });
}
