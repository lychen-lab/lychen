// The environment variables this library reads, which the app that uses it sets in its .env
// (CLAUDE.md, "API front libs").
interface ImportMetaEnv {
  /** The base URL of espace-api (projects/espace/api). */
  readonly VITE_ESPACE_API_URL: string;
}
