// The environment variables this library reads, which the app that uses it sets in its .env.
interface ImportMetaEnv {
  /** The app's id in the Lychen ecosystem (`espace-app`…): the app menu leaves it out. */
  readonly VITE_APP_ID: string;
}
