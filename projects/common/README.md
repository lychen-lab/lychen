# Shared services

The services the APIs share, rather than each running its own: some are deployed with the
applications, others only exist on a developer's machine. Zitadel is shared infrastructure too,
but lives in [`projects/zitadel`](../zitadel/).

| Moon project | Directory | Deployed by Dokploy | How it starts | Joins `lychen-network` | Secrets (names only) |
| --- | --- | --- | --- | --- | --- |
| `common-network` | [`lychen-network`](lychen-network/) | No, local only | `moon common-network:create-network`, a dependency of every local compose `up` | It creates it (external, owned by no compose project) | None |
| `common-mailpit` | [`mailpit`](mailpit/) | No, local only | `moon common-mailpit:up`, also started by `moon <api>:dev`, `moon <api>:mco-up` and `moon common-mco:up` | Yes: SMTP at `mailpit:1025`, UI at <http://localhost:8025> (`MAILPIT_UI_PORT`) | None: accepts any SMTP credentials |
| `common-mercure` | [`mercure`](mercure/) | Yes, staging and production | `moon common-mercure:up`, also started by `moon <api>:dev` and `moon <api>:mco-up` | Locally only (`compose.override.yml`); deployed, the API composes join the hub's Docker network in Dokploy | Dokploy compose env: `MERCURE_PUBLIC_ORIGIN`, `MERCURE_<TENANT>_PUBLISHER_JWT_KEY`, `MERCURE_<TENANT>_SUBSCRIBER_JWT_KEY`, `MERCURE_<TENANT>_EXTRA_DIRECTIVES`. GitHub Environment secret `COMMON_MERCURE_DOKPLOY_ID`. Locally, the dev keys of `entrypoint.sh` |
| `common-rabbitmq` | [`rabbitmq`](rabbitmq/) | Yes, staging and production | `moon common-rabbitmq:up`, also started by `moon <api>:dev` and `moon <api>:mco-up` | Locally only (`compose.override.yml`); deployed, the API composes join the broker's Docker network in Dokploy | Dokploy compose env (written to `.env`): `RABBITMQ_<SERVICE>_PASSWORD`, `RABBITMQ_ADMIN_USER`, `RABBITMQ_ADMIN_PASSWORD`. GitHub Environment secret `COMMON_RABBITMQ_DOKPLOY_ID`. Locally, the dev defaults of `entrypoint.sh`, overridden in `rabbitmq/.env` |
| `common-mco` | [`mco`](mco/) | No, local only (POC) | `moon common-mco:up`, also started by `moon <api>:mco-up` | Only `mco-databasus`, to reach mailpit; the tools meet the instances on the external `lychen-mco` network | Demo defaults, overridable: `MCO_POWA_REPO_PASSWORD`, `MCO_POWA_PASSWORD`, `MCO_POWA_COOKIE_SECRET`, `MCO_PGWATCH_PASSWORD`, `MCO_DATABASUS_PASSWORD`, `MCO_PGBACKREST_CIPHER_PASS` |
| `zitadel` | [`../zitadel`](../zitadel/) | Yes, staging and production; dev is one shared instance outside the pipeline | Never locally: apps and APIs point at the shared dev instance | No: its own network, plus the `dokploy-network` Dokploy adds | Dokploy compose env, every name listed in [`zitadel/.env`](../zitadel/.env) (`ZITADEL_MASTERKEY`, `ZITADEL_DATABASE_POSTGRES_*_PASSWORD`, `ZITADEL_FIRSTINSTANCE_ORG_HUMAN_PASSWORD`…). GitHub Environment secret `ZITADEL_DOKPLOY_ID` |

`moon <project>:down` stops any of the local compose stacks. Deploying, and the one-time Dokploy
set-up of each deployed service, are in [`docs/deployment.md`](../../docs/deployment.md) and
[`projects/zitadel/README.md`](../zitadel/README.md).

## Rules

- **Layer.** Today the deploy workflows pick their projects with
  `--layer application --tags dokploy` (the `moon-affected-projects-list` steps of
  `.github/workflows/deploy.yml` and `deploy-prod.yml`), so a deployed service is
  `layer: application` with the `dokploy` tag, and a local-only one `layer: automation`. The layer
  only follows that filter: when the filter changes, update this rule and the layers with it.
- **Compose project name.** Every compose stack in this directory pins `name:` to its Moon id, the
  name its Moon tasks pass as `-p $project`, so that a bare `docker compose` lands on the same stack
  and volumes. A deployed service pins it in `compose.override.yml`, the dev-only file, and keeps
  `compose.yml` deployable as is; a local-only one pins it in `compose.yml`.
- **`lychen-network`.** Only a container another stack must reach, or that must reach one, joins
  it. A database or a cache never does: its service name would resolve to every stack's.
- **A new shared service an API needs locally** goes in the `dev` dependencies of
  `.moon/tasks/tag-symfony.yml` and the `mco-up` dependencies of `.moon/tasks/tag-mco.yml`, and in
  this table.
