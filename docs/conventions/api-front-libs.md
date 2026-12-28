---
paths:
  - 'libs/vue/business/**'
  - 'projects/*/app/**'
---

# The front's business libraries

The front of a domain sits under `libs/vue/business/<domain>/`, cut in parts, each a library of its
own (moon project and package) with one role:

```
libs/vue/business/<domain>/
  api/                       vue-business-<domain>-api: the only access to the domain's API
    client/                  use<Domain>Api.ts, never exported
    endpoints/<resource>/    queryKeys.ts, and one folder per endpoint
    mercure/                 its live updates, if it has any
  core/                      vue-business-<domain>-core: what the domain shows
    <entity>/                land, land-task, mushroom-log…
      components/<kind>/     card, badge, dialogs/<action>…
      forms/                 its forms, and their fields/
      i18n/                  the labels of its properties, states and codes
      immutable/             its constants: states, kinds, permissions
      composables/
  store/                     vue-business-<domain>-store: client state shared by several screens
```

A domain has the parts it needs: flora has only `api`, and none has a `store` yet. `core` may use
its `api`, never the reverse.

**There is no central model.** An endpoint composable returns the API's response as it is, and each
component declares, in its own props, the fields it reads. The two meet where a page passes the
data to the component: TypeScript reports there what the API does not give, or gives differently.
Never add a library of shared entity types, nor a mapper that only copies or renames fields.

## Data

- **`uuid`, the only identifier.** An API exposes the uuid of a resource, never its internal id: a
  prop, a key, a variable or a mutation's argument is a `uuid` (`landUuid`, `uuids`), and a relation
  is the uuid the API gives. The IRI (`@id`) stays out of components and types. The SDKs declare
  `uuid` as always present in what an API returns (`api-sdk-config`, see [API SDKs](api-sdks.md)).
- **Props**: only the fields the component reads, optional and nullable as the API gives them, never
  an SDK type:

  ```ts
  const { landTask } = defineProps<{
    landTask: { uuid: string; title?: string | null; dueDate?: string | null };
  }>();
  ```

- **Conversions happen where the value is used**: a component shows a date with
  `d(new Date(landTask.dueDate), 'short')`. Where the date may be missing and a `Date` is needed,
  `toDate(value)` (`typescript-utils/transformers/toDate`) gives it, or undefined.
- **Codes** (states, kinds…): a component compares with the constants of its entity's `immutable/`,
  never with a string or an SDK's value. They are an object, its type `ObjectValues<typeof X>`
  (`typescript-utils/transformers/ObjectValues`). A badge, an icon or a label takes any string and
  reads it with `oneOf(LAND_TASK_STATE, state)` (`typescript-utils/transformers/oneOf`): a code the
  front does not know yet gives undefined, and shows nothing.
- `libs/typescript/<domain>` (`typescript-<domain>`) holds a domain's framework-free logic and
  reference data (parsers, QR codes, a timeline). It declares the shape of what it takes too.

## The API part

- One composable per endpoint, whatever it does (reads, pages of a list, writes, workflow
  transitions, custom actions), in `endpoints/<resource>/<endpoint>/`. Apps and components import it
  from its folder (`@lychen/vue-business-tera-api/endpoints/land/get-land`), never the SDK or
  `use<Domain>Api()`, which ESLint (`eslint.config.js`) forbids outside the lib.
- The package.json `exports` is the lib's public API, never the client: `./endpoints/*` (each
  folder's `index.ts`) and, where the lib has them, the composables that span several endpoints
  (`./composables/*`, myko's, espace's `useUploadAreaProposalPhoto`) and its live updates
  (`./mercure/*`, espace's `useEspaceLiveUpdates`).
- Environment: it reads its API's base URL from `VITE_<API>_API_URL` (`VITE_ESPACE_API_URL`,
  `VITE_TERA_API_URL`…) and nothing else, next to the shared `VITE_ZITADEL_*` (the app's auth) and
  `VITE_APP_ID`. A library declares each variable it reads in its own `env.d.ts` (augmenting
  `ImportMetaEnv`), a frontend those it reads or its `.env` sets in its `src/vite-env.d.ts`. The
  app's `.env` maps each one to a `${…}` placeholder that the image's entrypoint fills in from the
  container's environment (vite-plugin-env-runtime). A new app names that container variable after
  the `VITE_` one, without the prefix (`VITE_TERA_API_URL="${TERA_API_URL}"`); espace-app and
  myko-app keep `ESPACE_API_HOST` and `MYKO_API_HOST`. Locally, a git-ignored
  `.env.local` sets the values, or a committed `.env.development` its non-secret defaults
  (myko-app's API URL), which wins over `.env.local` (only a `.env.development.local` overrides it).

An endpoint's folder holds its composable, and a `mapToRequest` only if the request needs one:

```
endpoints/land-task/get-land-tasks/      endpoints/land-task/create-land-task/
  useGetLandTasks.ts                       useCreateLandTask.ts
  index.ts                                 mapToRequest.ts
                                           index.ts
```

- The composable calls `useQuery` or `useMutation` itself. It owns the URL (the SDK operation), in
  `queryFn` / `mutationFn`; its caller may change everything else. Its options are typed
  `ApiQueryOptions<Response>` / `ApiMutationOptions<Response, Variables>` (`libs/vue/api-query`), on
  the SDK's response type: every Tanstack option but `queryFn` / `mutationFn`. The composable's
  `queryKey` and callbacks are defaults the options replace; its `enabled` is combined with what it
  waits for (a uuid).
- A creation takes the SDK's request body, a change `{ uuid, body }`. `mapToRequest` exists only
  where a form's values are not what the API takes (a `Date` sent as an ISO string or as a day, an
  empty field sent as `null`): it then declares the variables, `{ uuid, input }` for a change, which
  the endpoint's `index.ts` exports. A page's filters are the SDK's own
  (`ApiAreaActivitiesGetCollectionData['query']`).
- A mutation's cache upkeep is its default `onSuccess`, which refetches what the change makes stale
  (`detail(uuid)`, `lists()`, other resources a transition touches); a caller that only reacts to a
  success passes its callback to `mutate(variables, { onSuccess })` and keeps the upkeep. A
  component that may be gone before the answer (a dialog, a form) awaits `mutateAsync()` instead:
  Tanstack Query drops the callbacks given to `mutate()` with the component.
- A list loaded page after page is a second composable in its endpoint's folder (espace's
  `useGetInfiniteAreaProposals`): `useInfiniteQuery`, options typed
  `ApiInfiniteQueryOptions<Response>`, the next page being `page + 1` while the API gives
  `view.next`. Its `queryFn` passes its `signal` to the SDK: a refetch asks for the pages one by
  one, and must stop when the filters change.
- Keys: `createResourceQueryKeys<Filters>(api, resource)` gives `all`, `lists()`, `list(filters)`,
  `infiniteList(filters)` (its cached data has another shape than `list`'s), `details()` and
  `detail(uuid)`. A read of an item's own goes under its key (`[...detail(uuid), 'workflow']`).
- Live data: no composable of an endpoint has anything to do for it. The API's lib lists the
  resources the API publishes on Mercure, one line each (the collection's path and the resource's
  keys), in its `use<Domain>LiveUpdates()` (espace's `useEspaceLiveUpdates`, on `useLiveResources`
  of `libs/vue/api-query/mercure`), and the app calls it once, where its user is signed in: one
  connection for every Get and GetCollection.
  - An update that carries the item replaces it at once wherever the cache holds it, by its `uuid`,
    before any request. A list whose items have other fields than the Get sets
    `hasOtherListFields`, and skips this.
  - An update is the same for everyone it reaches: it leaves out the fields that depend on who
    reads the item (espace's `mine`). Name them in `readerFields`, and the cache keeps its own.
    Where only the API can tell them again (a contact's unread messages), or where the update
    belongs to another item (a message, to its contact), `refetchedUuid` gives the item to
    refetch instead.
  - Which items a list holds, their order and the counts are the API's to say: never write its
    filters, its order or its visibility again in the front. The lists on screen are refetched
    at once. The updates received during that refetch share a single one more, right after it.
  - An update that is an `@id` alone (deleted, or not for every subscriber to read) refetches the
    item where a screen shows it. An API publishes an item whole only if everyone its topic reaches
    may read it (espace's `ResourceUpdatePublisher`).
