// The environment variables this library reads, which the app that uses it sets in its .env
// (CLAUDE.md, "API front libs").
interface ImportMetaEnv {
  /** The base URL of flora-api (projects/flora/api). */
  readonly VITE_FLORA_API_URL: string;
}
