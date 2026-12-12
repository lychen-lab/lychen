// The environment variables this library reads.
interface ImportMetaEnv {
  /** `'true'` while vite-ssg builds a website, which sets it itself; unset otherwise. */
  readonly VITE_SSG?: string;
}
