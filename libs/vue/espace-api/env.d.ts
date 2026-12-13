// The environment variables this library reads, which the app that uses it sets in its .env
// (docs/conventions/api-front-libs.md).
interface ImportMetaEnv {
  /** The base URL of espace-api (projects/espace/api). */
  readonly VITE_ESPACE_API_URL: string;
}
