// The environment variables this library reads, which the app that uses it sets in its .env
// (CLAUDE.md, "API front libs").
interface ImportMetaEnv {
  /** The base URL of myko-api (projects/myko/api). */
  readonly VITE_MYKO_API_URL: string;
}
