/// <reference types="vite/client" />

interface ImportMetaEnv {
  readonly VITE_APP_ID: string;
  readonly VITE_UNHEAD_HOST: string;
  /** The espace API's address, for the public listings (`libs/vue/business/espace/api`). */
  readonly VITE_ESPACE_API_URL: string;
  /**
   * The app's address (https://app.espace.lychen.org): once set, the calls to action lead to the
   * app instead of the Tally forms (`helpers/appLinks.ts`).
   */
  readonly VITE_ESPACE_APP_URL: string;
}

interface ImportMeta {
  readonly env: ImportMetaEnv;
}
