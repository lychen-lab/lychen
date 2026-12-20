# API front libs

The frontends never call an SDK, so that an API's contract stops at the endpoint composables
and the components know no API at all:

- `libs/typescript/front-model-business` (`typescript-front-model-business`): the front's
  business model, one for every API, framework-free: its concepts (`area/AreaProposal`,
  `land/Land`, `person/PersonName`…), their states and the inputs of their forms. A concept is
  the front's own and follows no API representation: it may come from several endpoints, of
  several APIs. Every field of a concept is optional, as no endpoint gives them all, and it is
  identified by `id`, whatever the API calls it (uuid, ulid). An input types its fields from its
  concept (`title: NonNullable<AreaProposal['title']>`, `name?: Land['name']`). A state is an
  object of constants, `AREA_PROPOSAL_STATE = { Draft: 'draft', … } as const`, its type
  `ObjectValues<typeof AREA_PROPOSAL_STATE>` (`typescript-utils/transformers/ObjectValues`).
- Components type against these concepts only, and say which fields they need:
  `defineProps<{ proposal: WithRequired<AreaProposal, 'id' | 'title'> }>()`
  (`front-model-business/WithRequired`).
- `libs/typescript/<domain>` (`typescript-<domain>`): a domain's framework-free logic and the
  reference data that is no API concept (parsers, QR codes, label layouts, seeded codes). It may
  import front-model-business, never the reverse: a concept, its states and its form inputs are
  front-model-business's, whatever the domain. Components and pages compare against its constants,
  never an SDK's values. The API's front lib may hold them to the generated types (tera's
  `libs/vue/tera-api/modelCodes.ts`, types only): a regenerated SDK with a value added or removed
  then fails that lib's type-check, and the SDK stays free of the front's model.
- `libs/vue/<api>-api` (`vue-<api>-api`), one per API: the client (`client/use<Api>Api.ts`) and
  one composable per endpoint, whatever it does (reads, pages of a list, writes, workflow
  transitions, custom actions), in `endpoint/<resource>/<endpoint>/`, next to the resource's
  `queryKeys.ts`. Apps and components import a composable from its folder (`index.ts`), never
  the SDK or `use<Api>Api()`. The lib's package.json `exports` is its public API, never the
  client: `./endpoint/*` (each folder's `index.ts`) and, where the lib has them, the composables
  that span several endpoints, by file (`./composables/*`: `composables/use-<name>/use<Name>.ts`,
  myko's, espace's `useUploadAreaProposalPhoto`) and its Mercure wrapper (`./mercure/*`: espace's `useEspaceMercure`). ESLint
  (`eslint.config.js`) forbids the SDK and the client outside the lib.
- Environment: an API front lib reads its API's base URL from `VITE_<API>_API_URL`
  (`VITE_ESPACE_API_URL`, `VITE_TERA_API_URL`…) and nothing else, next to the shared
  `VITE_ZITADEL_*` (the app's auth) and `VITE_APP_ID`. A library declares each variable it reads in
  its own `env.d.ts` (augmenting `ImportMetaEnv`), a frontend those it reads or its `.env` sets in
  its `src/vite-env.d.ts`. The app's `.env` maps each one to a `${…}` placeholder that the image's
  entrypoint fills in from the container's environment (vite-plugin-env-runtime). A new app names
  that container variable after the `VITE_` one, without the prefix
  (`VITE_TERA_API_URL="${TERA_API_URL}"`); espace-app and myko-app keep `ESPACE_API_HOST` and
  `MYKO_API_HOST`, which Dokploy sets. Locally, a git-ignored `.env.local` sets the values, or a
  committed `.env.development` its non-secret defaults (myko-app's API URL), which wins over
  `.env.local` (only a `.env.development.local` overrides it).

An endpoint's folder holds its composable and its own mapping, one file each:

```
endpoint/area-activity/get-area-activities/   endpoint/area-activity/create-area-activity/
  useGetAreaActivities.ts                       useCreateAreaActivity.ts
  mapToModel.ts                                 mapToModel.ts
  index.ts                                      mapToRequest.ts
                                                index.ts
```

- `mapToModel` takes the SDK's response type (`ApiAreaActivitiesGetCollectionResponse`) and gives
  a concept, its fields listed one by one, never a spread. Its type, next to it, says which fields
  the endpoint always gives: `export type Model = WithRequired<AreaActivity, 'id'>` (a list's
  `Member`). Where a page passes an endpoint's data to a component, TypeScript checks that
  the one gives what the other needs. `mapToRequest` takes the concept's input and gives the
  SDK's request type (`Omit<ApiAreaActivitiesPostData, 'url'>`); an endpoint whose request is
  only a path builds it in the composable. A page's filters are the SDK's own
  (`ApiAreaActivitiesGetCollectionData['query']`).
- The composable calls `useQuery` or `useMutation` itself. It owns the URL (the SDK operation) and
  the mappers, in `queryFn` / `mutationFn`; its caller may change everything else. Its options are
  typed `ApiQueryOptions<Model>` / `ApiMutationOptions<Model, Variables>` (`libs/vue/api-query`):
  every Tanstack option but `queryFn` / `mutationFn`. The composable's `queryKey` and callbacks are
  defaults the options replace; its `enabled` is combined with what it waits for (an id). A
  mutation's cache upkeep is its default `onSuccess`, which refetches what the change makes stale
  (`detail(id)`, `lists()`, other resources a transition touches); a caller that only reacts
  to a success passes its callback to `mutate(variables, { onSuccess })` and keeps the upkeep. A
  component that may be gone before the answer (a dialog, a form) awaits `mutateAsync()` instead:
  Tanstack Query drops the callbacks given to `mutate()` with the component.
- A list loaded page after page is a second composable in its endpoint's folder, with the same
  `mapToModel` (espace's `useGetInfiniteAreaProposals`): `useInfiniteQuery`, options typed
  `ApiInfiniteQueryOptions<Collection<Member>>`, the next page being `page + 1` while the API
  gives `view.next`. Its `queryFn` passes its `signal` to the SDK: a refetch asks for the pages
  one by one, and must stop when the filters change.
- Keys: `createResourceQueryKeys<Filters>(api, resource)` gives `all`, `lists()`, `list(filters)`,
  `infiniteList(filters)` (its cached data has another shape than `list`'s), `details()` and
  `detail(id)`: every resource identifies its items by one string id. A read of an item's own
  goes under its key (`[...detail(id), 'workflow']`).
- Mappers build on `libs/typescript/api-mapping`: `optional`, `required`, `toDate`,
  `oneOf(AREA_PROPOSAL_STATE, data.place)` (one of the constants, undefined for any other),
  `withoutUndefined`, `toArray` (a list, each item mapped, empty when the API sends none) and
  `toCollection` (API Platform's Hydra collection as given, `member` mapped). Live data:
  `useMercure(subscribe, matchers, onUpdate)` (`libs/vue/api-query/mercure`), which an API's lib
  wraps with the request for its subscriber token, as `useEspaceMercure` does.
