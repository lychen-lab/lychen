// The environment variables this library reads, which the app that uses it sets in its .env
// (CLAUDE.md, "API front libs").
interface ImportMetaEnv {
  /** The base URL of tera-api (projects/tera/api). */
  readonly VITE_TERA_API_URL: string;
}
