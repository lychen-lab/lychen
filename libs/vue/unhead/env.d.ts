// The environment variables this library reads, which the website that uses it sets in its .env.
interface ImportMetaEnv {
  /** The website's host, without its scheme, for its absolute URLs (canonical, Open Graph). */
  readonly VITE_UNHEAD_HOST: string;
}
