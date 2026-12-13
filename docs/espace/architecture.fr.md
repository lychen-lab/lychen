# espace — Architecture (FR)

> **Traduction** de [`architecture.md`](architecture.md), pour les lecteurs francophones. La
> version anglaise fait foi : en cas de divergence, c'est elle qui s'applique, et toute
> modification se fait d'abord en anglais.

Complète `CLAUDE.md` (racine du monorepo) pour tout ce qui concerne espace
(`projects/espace/`) : son API, son app et son site. [`projects/espace/CLAUDE.md`](../../projects/espace/CLAUDE.md)
renvoie ici.

Le document a deux parties. [Tel que construit](#tel-que-construit) décrit le code tel qu'il
est : à lire avant de modifier espace. [Architecture cible (non implémentée)](#architecture-cible-non-implémentée)
est la conception visée du processus de validation et de mise en relation, sur Temporal, Novu
et Minio : rien n'en existe encore.

## Tel que construit

### Projets et services partagés

- **`espace-api`** (`projects/espace/api`) : Symfony + API Platform, avec sa propre base
  PostgreSQL et son Redis (`compose.yml`). Pas de conteneur worker.
- **`espace-app`** (`projects/espace/app`) : PWA Vue 3, réservée aux utilisateurs connectés, et
  en lecture seule aujourd'hui : elle liste les propositions et les demandes de terrain, en
  affiche une, et garde des favoris dans le `localStorage` du navigateur (non liés au compte).
  Elle n'a pas d'écran pour créer ou soumettre une annonce, suivre les siennes, ou modérer.
- **`espace-website`** (`projects/espace/website`) : site statique (SSG), une page d'accueil et
  les conditions d'utilisation.

Les trois sont déployés via Dokploy par le pipeline du monorepo
([deployment.md](../deployment.md)). L'API s'appuie sur les services partagés :

- **Zitadel** (`projects/zitadel` ; l'instance de dev partagée en local) : l'app s'y
  connecte, l'API vérifie ses tokens (lychen/zitadel). Les modérateurs portent son rôle
  `ROLE_ESPACE_MODERATOR`, voir [Cycle de vie des annonces et modération](#cycle-de-vie-des-annonces-et-modération).
- **Le hub Mercure central** (`projects/common/mercure`), sur le tenant `espace`, voir
  [Mises à jour en temps réel](#mises-à-jour-en-temps-réel).
- **Le broker RabbitMQ central** (`projects/common/rabbitmq`) : le broker provisionne la queue
  `espace.events` et lychen/config y branche Messenger, mais l'API ne dispatche aucun message,
  et ne publie ni ne consomme aucun événement du bus.

En local, `moon run espace-api:dev` démarre l'API avec mailpit, Mercure et RabbitMQ, et
`moon run espace-app:dev` l'app.

### Exposition API (espace-api)

Les ressources API sont des DTO, pas des entités Doctrine : les entités (`src/Entity`) ne portent que la persistance, et chaque ressource vit dans `src/Api/Resource/<Nom>/`.

- **Une ressource de lecture par entité**, déclarée avec `stateOptions: new Options(entityClass: …)` et `#[Map(source: Entity::class)]`. Ce doit être la seule classe mappée _depuis_ cette entité : Symfony n'enregistre qu'un mapping inverse par classe source, donc les `#[Map]` de propriété d'un second DTO sont ignorés sans erreur.
- **Les écritures passent par des DTO d'entrée** (`Dto/<Nom>Post`, `Dto/<Nom>Patch`) marqués `#[Map(target: Entity::class)]`. API Platform les mappe sur l'entité, la persiste et remappe le résultat vers la ressource. Les seuls processors maison sont ceux du [cycle de vie des annonces](#cycle-de-vie-des-annonces-et-modération). Les propriétés du DTO Patch restent non initialisées pour que seuls les champs envoyés par le client soient appliqués (merge-patch).
- **La validation est portée par les DTO d'entrée** : API Platform valide le DTO désérialisé, pas l'entité, donc les contraintes déclarées sur les entités ne sont pas appliquées par l'API.
- **Relations et champs calculés via des transforms** : `#[Map(source: 'relation', transform: …)]`. Les chemins pointés (`relation.champ`) donnent `null` avec le mapping inverse. Les transforms qui ont besoin de services (ex. codes d'activité → `AreaActivity`) implémentent `TransformCallableInterface`.
- **La visibilité des annonces est appliquée en SQL** par `AreaVisibilityExtension`, pour `AreaProposal` et `AreaRequest` : les lectures renvoient les éléments publics (propositions publiées, demandes actives) plus ceux de l'utilisateur, les écritures n'atteignent que les siens ; tout le reste répond 404. Les modérateurs voient davantage, voir [Cycle de vie des annonces et modération](#cycle-de-vie-des-annonces-et-modération).
- **Les filtres** se déclarent avec `QueryParameter` et les filtres d'API Platform (`ExactFilter`, `PartialSearchFilter`, `SortFilter`) ; les propriétés imbriquées comme `activities.code` sont résolues sur l'entité. `?mine=true` (`MineFilter`, la `property` du paramètre nommant l'association vers le propriétaire) ne garde que les éléments de l'utilisateur courant.
- **Les compteurs par état** : `GET /api/area_proposals/place_counts` donne le nombre de propositions que l'utilisateur peut voir dans chaque état du workflow, pour les onglets d'une liste (le `CountByProvider` de lychen/api, voir [son README](../../libs/php/api/README.md#counts-by-a-field) ; côté front, `useGetAreaProposalStateCounts`). L'opération redéclare les filtres de la collection, sauf `place` et le tri : un filtre ajouté au `GetCollection` s'ajoute là aussi. Les demandes n'ont pas cet endpoint.
- **Les diagrammes de workflow** : une ressource dont l'entité a un workflow Symfony expose `GET /api/<ressources>/{uuid}/workflow_mermaid` (le `WorkflowDiagramProvider` de lychen/api, voir [son README](../../libs/php/api/README.md#workflow-diagrams)), le flowchart Mermaid du panneau Workflow du profiler avec la place courante de l'élément mise en évidence, qu'un front affiche avec mermaid.js. L'entité est chargée comme par le Get de la ressource, donc les règles de visibilité ci-dessus s'appliquent. Déclarer l'opération après le `#[Get]` simple (les IRI sont générées à partir du premier) avec `map: false`.

### Cycle de vie des annonces et modération

Une `AreaProposal` et une `AreaRequest` sont toutes deux des _annonces_
(`AreaListingInterface`) : créées en brouillon, soumises par leur propriétaire, puis publiées
ou renvoyées par la modération. Chacune a son workflow Symfony, de même forme :

| Transition            | `AreaProposal` (`area_proposal_publishing`) | `AreaRequest` (`area_request_validation`)   | Qui          |
| --------------------- | ------------------------------------------- | ------------------------------------------- | ------------ |
| `submit`              | `draft` → `verification`                    | `draft` → `pending_validation`              | propriétaire |
| `publish` / `approve` | `verification` → `published`                | `pending_validation` → `active`             | modérateur   |
| `reject`              | `verification` → `draft`                    | `pending_validation` → `draft`              | modérateur   |
| `archive`             | `verification`, `published` → `archived`    | `pending_validation`, `active` → `archived` | propriétaire |

- **Une opération par transition** : `PATCH /api/area_proposals/{uuid}/<transition>` (et
  `/api/area_requests/…`), traitée par le `WorkflowTransitionProcessor` de lychen/api. Elle
  répond 200 avec l'annonce, ou **409** si son état courant n'autorise pas la transition.
  `reject` est la seule à prendre un corps, `{"rejectionReason": "…"}` (obligatoire, 422
  sinon) ; les autres n'en prennent pas.
- **Une annonce refusée redevient un brouillon**, avec son `rejectionReason` : le propriétaire
  la corrige et la soumet de nouveau, ce qui efface le motif. Un brouillon n'est lisible que
  par son propriétaire, donc le motif aussi.
- **Le contenu ne se modifie qu'en brouillon** : `PATCH /api/area_proposals/{uuid}` dans tout
  autre état répond 409 (`DraftContentProcessor`).
- **`archive` renseigne `archivedAt`.**
- **Les modérateurs** portent le rôle Zitadel dont la clé est `ROLE_ESPACE_MODERATOR`
  (`App\Security\Role::MODERATOR` ; les clés de rôle Zitadel sont copiées telles quelles
  dans `Person::$roles`). `AreaVisibilityExtension` leur laisse lire les annonces en attente
  de modération (`verification`, `pending_validation`) en plus de ce que tout le monde lit,
  et appliquer les transitions de modération à ce qu'ils peuvent lire — rien d'autre : ni
  modification, ni suppression, ni transition du propriétaire sur l'annonce d'un autre. Pour
  tous les autres, une transition de modération répond 404, y compris sur leurs propres
  annonces.
- **404, 409, jamais 403** : ce que l'utilisateur ne peut pas atteindre répond 404 (la
  restriction est dans la requête SQL) ; ce qu'il atteint mais dont l'état n'autorise pas
  l'opération répond 409.
- **L'API sert déjà les deux écrans qu'espace-app n'a pas encore**, par de simples requêtes de
  collection : « mes annonces » est `?mine=true` (avec `&place=` au besoin), la file de
  modération est `?place=verification` (`?place=pending_validation` pour les demandes) en tant
  que modérateur.
- **Les règles vivent dans le domaine, pas dans l'API** : `AreaLifecycleSubscriber` les
  attache aux événements des workflows (un refus exige un motif, soumettre l'efface, archiver
  date l'annonce), elles valent donc quel que soit l'appelant. `AreaLifecycle`
  (`submit`, `accept`, `reject`, `archive`, `isEditable`) est le point d'entrée du code qui
  n'est pas une opération d'API : les activities de `ValidationAreaProposalWorkflow` et
  `ValidationAreaRequestWorkflow` ([architecture cible](#architecture-cible-non-implémentée))
  l'appelleront tel quel, puis persisteront. Temporal n'orchestre pas encore la validation :
  d'ici là, les transitions ci-dessus sont tout le processus.

### Mises à jour en temps réel

L'API pousse les changements de données vers les écrans ouverts via le hub Mercure central
du monorepo, sur le tenant `espace` — voir [deployment.md](../deployment.md#central-mercure-hub).

- **Publiées depuis Doctrine, pas depuis le chemin d'écriture de l'API.** `AreaProposalMercureListener`
  publie chaque écriture committée d'une `AreaProposal`, quel qu'en soit l'auteur (l'API,
  les fixtures, une commande) : les changements de statut que persisteront les futures
  activités Temporal arriveront au front sans code supplémentaire dans les activités.
- **Updates privées, chemins d'IRI comme topics** (`/api/area_proposals/{uuid}`) : le hub ne
  délivre que ce que le token de l'utilisateur (`GET /api/mercure_subscription`) autorise — le
  motif d'URL `/api/area_proposals/:uuid` — et un processus sans hôte de requête (une
  commande, un futur worker) publie sur les mêmes topics que l'API.
- **Protocole Mercure 1.0 de bout en bout :** tokens d'accès OAuth 2.0 (`iss`
  `urn:lychen:espace-api`, `aud` l'URL publique du hub), sélecteurs `match` /
  `match_urlpattern`, et le token dans un en-tête `Authorization`, jamais dans l'URL.
- **Front :** `useEspaceMercure(matchers, onUpdate)` dans `libs/vue/espace-api`, derrière les
  composables d'endpoint : `useGetAreaProposal(uuid, { live: true })` et
  `useGetAreaProposals(filters, { live: true })` tiennent leur cache à jour avec lui.
- **Une mise à jour n'en dit jamais plus qu'un GET, à qui que ce soit.** Le token de tout
  utilisateur connecté autorise les topics de toutes les propositions, donc seule une
  proposition `published` part entière (sans son `rejectionReason`, réservé au proposeur).
  Toute autre — brouillon, en vérification, archivée — part réduite à son IRI,
  `{"@id": …}`, comme une suppression : un signal « modifiée, recharger ». Les écrans de son
  propriétaire et des modérateurs la rechargent, et le GET applique les règles de visibilité
  (`AreaVisibilityExtension`) ; les autres apprennent seulement qu'un id qu'ils ne peuvent pas
  lire a changé. Des topics ou tokens par utilisateur n'ont pas été retenus : les annonces
  qu'un modérateur peut lire changent à chaque soumission, quand un token vit une heure, et
  les règles de visibilité seraient écrites deux fois.
- **Pas un canal de notification.** Mercure reflète les données sur les écrans ouverts.
  espace n'envoie encore aucune notification : l'architecture cible les envoie depuis les
  activités Temporal, via Novu.

## Architecture cible (non implémentée)

> **Statut : non implémentée.** Cette partie est la conception visée du processus de
> validation et de mise en relation d'espace. Rien n'en existe encore dans le monorepo :
> espace-api n'a aucune dépendance Temporal, Novu ou Minio, `projects/espace` n'a pas de
> worker, et les annonces ne portent pas d'image. Aujourd'hui, la validation, ce sont les
> workflows Symfony de [Cycle de vie des annonces et modération](#cycle-de-vie-des-annonces-et-modération),
> appliqués par des opérations d'API. Les conventions ci-dessous sont celles à suivre quand
> cette architecture sera construite ; d'ici là, elles ne décrivent aucun code.
>
> Deux détails ne correspondent pas à ce qui a été construit, et c'est le code qui fait foi sur
> les deux. La conception démarre une validation au `POST` d'une annonce, qui ne crée plus qu'un
> brouillon : le déclencheur devient la transition `submit` du propriétaire. Elle place aussi la
> base d'espace dans un PostgreSQL partagé avec les autres services, alors qu'espace-api a le
> sien.

### Infrastructure

À déployer via **Dokploy**.

```
Dokploy
├── PostgreSQL
│   ├── DB: zitadel
│   ├── DB: temporal
│   ├── DB: novu
│   └── DB: espace_lychen
├── Temporal Server + UI
├── Novu
├── Zitadel
├── Minio
│   └── Bucket: espace-lychen-area-proposals
└── espace.lychen
    ├── API (Symfony + API Platform)
    ├── Front (Vue.js)
    └── Worker Temporal (même image Docker que l'API, entrypoint bin/worker.php)
```

**Environnement DEV** : Temporal, Novu et Minio doivent tourner sur des **instances partagées**, pas en local, comme Zitadel aujourd'hui. Objectif : ne pas avoir à faire tourner ces services sur les machines de dev. Seuls l'API, le front et le worker de `espace.lychen` seraient lancés localement, pointant vers ces instances partagées.

> À documenter séparément quand disponible : URLs des instances partagées DEV, procédure d'obtention des credentials/namespaces Temporal, Zitadel, Novu.

### Domaine métier — Workflows Temporal

4 workflows, séparés intentionnellement selon les règles métier de validation.

#### 1. `ValidationAreaRequestWorkflow`

- **Déclencheur** : `POST` d'une `AreaRequest`
- **Rôle** : vérifie la complétude du profil _seeker_ et la cohérence de la demande ; attend une décision de modération humaine si nécessaire (avec timeout)
- **Sortie** : si approuvé → déclenche `MatchingWorkflow`

#### 2. `ValidationAreaProposalWorkflow`

- **Déclencheur** : `POST` d'une `AreaProposal`
- **Rôle** : vérifie les informations foncières ; même logique de modération que ci-dessus
- **Sortie** : si approuvé → signale (`signal`) tous les `MatchingWorkflow` ouverts pour qu'ils réévaluent leurs candidats

#### 3. `MatchingWorkflow`

- **Cardinalité** : un par `AreaRequest` approuvée
- **Rôle** : scanne les `AreaProposal` actives, score chaque paire, spawne un `MatchLifecycleWorkflow` par candidat pertinent
- **Particularité** : reste en vie pour traiter les nouvelles proposals arrivant après son démarrage (via signal depuis `ValidationAreaProposalWorkflow`)
- **Fin** : quand la demande est satisfaite ou expirée

#### 4. `MatchLifecycleWorkflow`

- **Cardinalité** : un par paire `AreaRequest` + `AreaProposal`
- **Rôle** : notifie les deux parties, gère les délais de réponse, orchestre l'acceptation mutuelle
- **Fin (succès)** : accord des deux côtés → création de l'accord + clôture de la `AreaRequest`
- **Fin (échec)** : timeout ou refus → terminaison silencieuse

### Conventions Temporal — non négociables

- **Payloads = IDs uniquement.** Aucune donnée métier ne transite entre workflows/activités — uniquement des identifiants (UUID des entités Postgres).
- **Source de vérité = PostgreSQL.** Les données métier vivent exclusivement en base ; Temporal orchestre, ne stocke pas.
- **Statut dupliqué en base.** Le statut des entités (`AreaRequest`, `AreaProposal`, matchs...) est dupliqué dans Postgres pour permettre les requêtes API ; les _activities_ Temporal sont responsables de sa mise à jour au fil du workflow.
- **Notifications = activities uniquement.** Toute notification part exclusivement d'une activity Temporal, via Novu. Jamais d'appel direct à Novu depuis l'API.
- **Images = Minio direct.** Les images de `AreaProposal` sont stockées dans Minio et servies directement au front (URLs signées ou publiques selon le bucket) — l'API ne fait pas transiter les fichiers.

### Implications pour l'implémentation

Quand on implémente cette architecture :

1. **Activity vs domaine** : une _activity_ Temporal PHP appelle des services métier existants (ou à créer) côté Symfony — elle ne doit pas contenir de logique métier elle-même, juste l'orchestration + persistance du statut.
2. **Idempotence** : les activities doivent être idempotentes (retries Temporal) — vérifier avant d'écrire, pas juste écrire.
3. **Nommage** : suivre le nommage des 4 workflows ci-dessus tel quel pour toute classe PHP correspondante (`ValidationAreaRequestWorkflow`, etc.) et leurs activities associées (`*Activities`).
4. **Signals** : `ValidationAreaProposalWorkflow` → `MatchingWorkflow` se fait via signal, pas via nouvelle exécution de workflow ; documenter le nom du signal et son payload (ID de la `AreaProposal`) dans le code.
5. **Tests** : privilégier le Temporal Test Framework (workflow environment en mémoire) plutôt que de dépendre de l'instance partagée pour les tests unitaires/PHPUnit.

_Quand une partie de cette architecture est construite, la déplacer dans
[Tel que construit](#tel-que-construit), avec le mapping Workflow ↔ classes PHP et les noms
exacts des queues Temporal utilisées._
