import { APPLICATION_ALIAS } from '@lychen/typescript-applications/constants/ApplicationAlias';

/** myko's alias, which the applications catalog (typescript-applications) owns. */
export const APP_ALIAS = APPLICATION_ALIAS.Myko;

/** What the app is called to people: the tab, the installed app, the end of every page title. */
export const APP_NAME = 'Myko';

/** The title of a page: its own, then the app (`Bûches · Myko`). `%s` is the page's title. */
export const TITLE_TEMPLATE = `%s · ${APP_NAME}`;
