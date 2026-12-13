import '@lychen/css-core/all.css';

import { createApp } from 'vue';

import { configureApiClients } from '@lychen/typescript-api-client/configureApiClients';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';
import { createZitadelAuth } from '@lychen/vue-zitadel/createZitadelAuth';
import { ZITADEL_AUTH_KEY } from '@lychen/vue-zitadel/useZitadelAuth';

import { VueQueryPlugin } from '@tanstack/vue-query';

import App from './App.vue';
import { createAppRouter } from './router';

async function bootstrap(): Promise<void> {
  const app = createApp(App);

  const auth = createZitadelAuth({
    issuer: import.meta.env.VITE_ZITADEL_ISSUER,
    clientId: import.meta.env.VITE_ZITADEL_CLIENT_ID,
    projectResourceId: import.meta.env.VITE_ZITADEL_PROJECT_RESOURCE_ID,
  });
  configureApiClients({ bearerToken: auth.getAccessToken });
  const router = createAppRouter(auth);
  app.provide(ZITADEL_AUTH_KEY, auth);
  await auth.startup(router);

  app.use(router);
  app.use(createI18n());
  app.use(VueQueryPlugin);

  app.mount('#app');
}

void bootstrap();
