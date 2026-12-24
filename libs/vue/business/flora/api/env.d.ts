// The environment variables this library reads, which the app that uses it sets in its .env
// (docs/conventions/api-front-libs.md).
interface ImportMetaEnv {
  /** The base URL of flora-api (projects/flora/api). */
  readonly VITE_FLORA_API_URL: string;
}
