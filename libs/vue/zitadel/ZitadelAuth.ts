import { createZITADELAuth } from '@zitadel/vue';
import type { OidcAuth } from 'vue-oidc-client/vue3';

const zitadelAuth: { oidcAuth: OidcAuth; hasRole: (role: string) => unknown } = createZITADELAuth({
  project_resource_id: import.meta.env.VITE_ZITADEL_PROJECT_RESOURCE_ID,
  client_id: import.meta.env.VITE_ZITADEL_CLIENT_ID,
  issuer: import.meta.env.VITE_ZITADEL_ISSUER,
});

// No listener of our own on `oidcAuth.events`: vue-oidc-client already handles them (a failed
// silent renew is retried, or sends to sign-in; an expired token or a sign-out clears the user),
// and oidc-client reports its own errors. Never log the user: it holds the access, ID and
// refresh tokens.

export default zitadelAuth;
