# espace — Architecture (FR)

> **Traduction** de [`architecture.md`](architecture.md), pour les lecteurs francophones. La
> version anglaise fait foi : en cas de divergence, c'est elle qui s'applique, et toute
> modification se fait d'abord en anglais.

Complète `CLAUDE.md` (racine du monorepo) pour tout ce qui concerne espace
(`projects/espace/`) : son API, son app et son site. [`projects/espace/CLAUDE.md`](../../projects/espace/CLAUDE.md)
renvoie ici.

Le document a deux parties. [Tel que construit](#tel-que-construit) décrit le code tel qu'il
est : à lire avant de modifier espace. [Architecture cible (non implémentée)](#architecture-cible-non-implémentée)
est la conception visée du processus de validation et de mise en relation, sur Temporal et
Novu. Des parties en sont construites : sa part Minio, les photos des propositions (voir
[Photos](#exposition-api-espace-api)), le socle sur lequel tournent ses workflows, la validation
des propositions et le cycle de vie d'une mise en relation (voir
[Temporal et Novu : le socle](#temporal-et-novu--le-socle) et ce qui le suit).

## Tel que construit

### Projets et services partagés

- **`espace-api`** (`projects/espace/api`) : Symfony + API Platform, avec sa propre base
  PostgreSQL (`compose.yml`) et son worker Temporal (`temporal-worker`, voir
  [Temporal et Novu : le socle](#temporal-et-novu--le-socle)).
- **`espace-app`** (`projects/espace/app`) : PWA Vue 3, réservée aux utilisateurs connectés.
  Elle liste les propositions et les demandes de terrain, en affiche une, et garde des favoris
  dans le `localStorage` du navigateur (non liés au compte). Dans « Mes espaces »
  (`/my-land-proposals`), un propriétaire crée une proposition, la modifie tant qu'elle est en
  brouillon, la soumet à la modération, suit son état, l'archive ou la supprime. Les modérateurs
  examinent les annonces soumises sous `/moderation`. Les demandes n'ont pas encore d'écrans
  pour leur auteur.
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

En local, `moon run espace-api:dev` démarre l'API avec mailpit, Mercure et RabbitMQ, le serveur
de développement de Temporal et le worker, et
`moon run espace-app:dev` l'app.

### Exposition API (espace-api)

Les ressources API sont des DTO, pas des entités Doctrine : les entités (`src/Entity`) ne portent que la persistance, et chaque ressource vit dans `src/Api/Resource/<Nom>/`.

- **Une ressource de lecture par entité**, déclarée avec `stateOptions: new Options(entityClass: …)` et `#[Map(source: Entity::class)]`. Ce doit être la seule classe mappée _depuis_ cette entité : Symfony n'enregistre qu'un mapping inverse par classe source, donc les `#[Map]` de propriété d'un second DTO sont ignorés sans erreur.
- **Les écritures passent par des DTO d'entrée** (`Dto/<Nom>Post`, `Dto/<Nom>Patch`) marqués `#[Map(target: Entity::class)]`. API Platform les mappe sur l'entité, la persiste et remappe le résultat vers la ressource. Les seuls processors maison sont ceux du [cycle de vie des annonces](#cycle-de-vie-des-annonces-et-modération). Les propriétés du DTO Patch restent non initialisées pour que seuls les champs envoyés par le client soient appliqués (merge-patch).
- **La validation est portée par les DTO d'entrée** : API Platform valide le DTO désérialisé, pas l'entité, donc les contraintes déclarées sur les entités ne sont pas appliquées par l'API.
- **Relations et champs calculés via des transforms** : `#[Map(source: 'relation', transform: …)]`. Les chemins pointés (`relation.champ`) donnent `null` avec le mapping inverse. Les transforms qui ont besoin de services (ex. codes d'activité → `AreaActivity`) implémentent `TransformCallableInterface`.
- **La visibilité des annonces est appliquée en SQL** par `AreaVisibilityExtension`, pour `AreaProposal` et `AreaRequest` : les lectures renvoient les éléments publics (propositions publiées, demandes actives) plus ceux de l'utilisateur, les écritures n'atteignent que les siens ; tout le reste répond 404. Les modérateurs voient davantage, voir [Cycle de vie des annonces et modération](#cycle-de-vie-des-annonces-et-modération).
- **Les filtres** se déclarent avec `QueryParameter` et les filtres d'API Platform (`ExactFilter`, `PartialSearchFilter`, `SortFilter`) ; les propriétés imbriquées comme `activities.code` sont résolues sur l'entité. `?mine=true` (`MineFilter`, la `property` du paramètre nommant l'association vers le propriétaire) ne garde que les éléments de l'utilisateur courant, `?mine=false` les écarte.
- **Les compteurs par état** : `GET /api/area_proposals/place_counts` et `GET /api/area_requests/place_counts` donnent le nombre d'annonces que l'utilisateur peut voir dans chaque état du workflow, pour les onglets d'une liste (le `CountByProvider` de lychen/api, voir [son README](../../libs/php/api/README.md#counts-by-a-field) ; côté front, `useGetAreaProposalStateCounts` et `useGetAreaRequestStateCounts`). Chaque opération redéclare les filtres de sa collection, sauf `place` et le tri : un filtre ajouté à un `GetCollection` s'ajoute là aussi.
- **Détails et localisation** (B1) : une proposition dit quel espace elle est (`areaType`), ce qu'il offre (eau, outils, rangement, accès PMR, ensoleillement, sol), ses règles, ce que son propriétaire attend en retour (`compensation`) et quand il est disponible ; une demande, les espaces qu'elle accepterait (`areaTypes`), jusqu'où elle irait (`searchRadius`) et quand. Tout est facultatif, pour qu'un formulaire qui les ignore fonctionne encore. Les deux ont un `postalCode`, d'où `GeolocateProcessor` géocode la commune au `POST` et au `PATCH` qui la change (`ApiAdresseGeocoder`, l'API Adresse servie par la Géoplateforme de l'IGN, `GEOCODER_URL` ; un bouchon dans les tests, et rien dans les fixtures, qui posent leurs coordonnées). Une ville que le service ne connaît pas (un quartier, une commune associée, un nom de deux lettres) se rabat sur son seul code postal, et une annonce encore sans coordonnées est géocodée une dernière fois à sa soumission (`GeolocateBeforeSubmitProcessor`), après laquelle son contenu ne change plus. Les coordonnées précises restent en base : l'API les donne arrondies à deux décimales, environ un kilomètre (`PublicLocation`), et mesure toute distance à partir de là, pour qu'aucune recherche ne situe une annonce précisément.
- **Recherche par distance** : `?near=lat,lng&radius=km` (`NearFilter`, 10 km par défaut, de 1 à 200) garde les annonces dans le rayon et donne à chacune sa `distance` en km. La formule de haversine tourne en PostgreSQL simple par une fonction DQL (`PUBLIC_DISTANCE_KM`), sans PostGIS ni earthdistance à installer dans l'image Postgres partagée : les listes sont petites. Les propositions se filtrent aussi par `areaType` et `surfaceToShare[gte|gt|lte|lt|between]` (`ComparisonFilter` ; `SurfaceComparison` refuse tout ce qui n'est pas un nombre entier, en 422).
- **Photos** (B2) : les photos d'une proposition sont dans un bucket S3 (MinIO, `espace-lychen-area-proposals`), que le navigateur atteint directement par des URL que l'API signe ; l'API ne sert jamais un fichier. Son propriétaire en ajoute une à un brouillon par `POST /api/area_proposals/{uuid}/photos` (`{contentType, size}` : un jpeg, png ou webp de 5 Mo au plus, 10 photos au plus), qui répond avec l'`AreaProposalPhoto` en attente et son `uploadUrl` (un PUT présigné, 15 minutes) ; le navigateur y envoie le fichier, puis `PATCH /api/area_proposal_photos/{uuid}/confirm` vérifie l'objet (son type, sa taille : une URL présignée ne signe ni l'un ni l'autre) et passe la photo `ready`, ou supprime un fichier autre que celui annoncé, ou qui n'est pas une telle image (422). Ce qu'elle montre est une copie sans les métadonnées (`PhotoMetadata`), qui portent la position où un téléphone l'a prise : seuls l'orientation et le profil de couleurs sont gardés. La copie a sa propre clé (`photos/…`), car l'URL d'envoi reste valable après la confirmation : ce qu'elle peut encore apporter sous `area-proposals/…` n'est montré nulle part, et une règle de cycle de vie du bucket sur ce préfixe peut le faire expirer. `PATCH /api/area_proposal_photos/{uuid}` (`{position}`) réordonne les photos prêtes, `DELETE` en supprime une. Une photo n'est qu'à son propriétaire (`AreaProposalPhotoOwnerExtension` : 404 pour tout autre) et ne change que tant que sa proposition est un brouillon (409). La proposition donne ses `photos` prêtes dans leur ordre, chacune `{uuid, url}` avec une URL GET qui la montre une heure au moins (`ReadyPhotos`), sous sa propre visibilité : une URL par photo pour toutes les requêtes d'une fenêtre de 10 minutes (`PhotoDownloadUrls`), pour qu'une représentation, et son ETag, restent les mêmes tant que ses photos le sont. Supprimer une photo ou sa proposition supprime ses objets (`AreaProposalPhotoStorageListener`) ; `app:area-proposal-photos:purge-pending` supprime les photos dont l'envoi n'est pas venu dans l'heure (à planifier toutes les heures), et `app:photo-storage:setup` crée le bucket. `PhotoStorage` est la couture : `S3PhotoStorage` (AsyncAws S3, variables `S3_*`) signe avec l'adresse que voit le navigateur (`S3_PUBLIC_ENDPOINT`), vérifie, lit, écrit et supprime avec celle de l'API (`S3_ENDPOINT`) ; les tests utilisent `InMemoryPhotoStorage`. En local, `compose.override.yml` lance MinIO (ports 19900 et 19901). Front : `useUploadAreaProposalPhoto` (`libs/vue/business/espace/api/composables`) enchaîne les trois étapes, et supprime la photo en attente quand l'envoi ou sa vérification échoue.
- **Lecture publique** (B3) : `GET /api/public/area_proposals` et `/{uuid}` (`PublicAreaProposal`) répondent à tous, connectés ou non (`access_control` : `PUBLIC_ACCESS` sur `^/api/public/`, GET et HEAD seulement), avec les seules propositions publiées, quel que soit le demandeur, leur propriétaire compris (l'option `publicRead` des opérations dans `AreaVisibilityExtension`). Mappées à la main dans `PublicAreaProposalProvider` (le mapper d'objets ne connaît qu'une classe mappée depuis l'entité), elles ne donnent rien du proposant, ni motif de refus ni altitude, le point arrondi à deux décimales, la première photo seulement ; filtres `city`, `activity`, `areaType`, `surfaceToShare`, `near`/`radius` et `order[createdAt]`, 30 par page au plus, ce que `?pagination=false` ne lève pas. `App\Security\PublicRead` limite chaque adresse cliente à 300 requêtes par minute (`rate_limiter.php`, 429 avec `Retry-After`) et répond 304 à une requête qui a déjà l'ETag ; les réponses sont publiques 60 secondes. CORS ouvre le préfixe au site vitrine (`CORS_PUBLIC_ALLOW_ORIGIN`, par défaut `espace.lychen.org` et le port local du site, 5145 ; jamais vide, ce qui laisserait entrer toute origine). Front : `useGetPublicAreaProposals` et `useGetPublicAreaProposal` (`libs/vue/business/espace/api`, `endpoints/public-area-proposal/`) n'envoient aucun jeton (`usePublicEspaceApi`). La politique de confidentialité (F4) doit dire que les propositions publiées sont publiques, ville et point approximatif compris.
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
  et appliquer les transitions de modération à ce qu'ils peuvent lire, sauf à leurs propres
  annonces — rien d'autre : ni modification, ni suppression, ni transition du propriétaire sur
  l'annonce d'un autre. Personne ne statue sur sa propre annonce : une transition de modération
  y répond 404, à un modérateur comme à quiconque, pour que chaque annonce soit vérifiée par
  quelqu'un d'autre que son auteur. Pour tous ceux qui ne sont pas modérateurs, une transition
  de modération répond 404, y compris sur leurs propres annonces.
- **404, 409, jamais 403** : ce que l'utilisateur ne peut pas atteindre répond 404 (la
  restriction est dans la requête SQL) ; ce qu'il atteint mais dont l'état n'autorise pas
  l'opération répond 409.
- **Ses propres annonces et la file de modération sont de simples requêtes de collection** :
  « mes annonces » est `?mine=true` (avec `&place=` au besoin), que « Mes espaces » d'espace-app
  utilise pour les propositions ; la file de modération est `?place=verification&mine=false`
  (`?place=pending_validation&mine=false` pour les demandes) en tant que modérateur : sans ses
  propres annonces, sur lesquelles il ne peut pas statuer. espace-app n'a pas encore d'écran pour
  ses propres demandes.
- **Front :** l'écran `/moderation` d'espace-app (`views/moderation`, `views/moderation-listing`)
  montre les deux files et applique les transitions via `usePublishAreaProposal`,
  `useRejectAreaProposal`, `useApproveAreaRequest` et `useRejectAreaRequest`
  (`libs/vue/business/espace/api`). L'app lit le rôle dans le claim `urn:zitadel:iam:org:project:roles`
  du profil utilisateur (`hasRole()` de l'auth que donne `createZitadelAuth`,
  `libs/vue/zitadel`), seulement pour afficher l'entrée et protéger les routes. Une transition
  sur un listing qu'un autre modérateur a déjà traité est un 409 (ou un 404 une fois redevenu
  brouillon) : `isAlreadyModerated` reconnaît les deux.
  Contrairement aux transitions du propriétaire, qui rechargent le listing, une transition de
  modération met sa réponse dans le cache du listing : la réponse est le listing tel qu'un GET le
  donne désormais, et après un rejet le modérateur ne pourrait plus le recharger (redevenu
  brouillon, un 404).
- **Les règles vivent dans le domaine, pas dans l'API** : `AreaLifecycleSubscriber` les
  attache aux événements des workflows (un refus exige un motif, soumettre l'efface, archiver
  date l'annonce), elles valent donc quel que soit l'appelant. `AreaLifecycle`
  (`submit`, `accept`, `reject`, `archive`, `isEditable`) est le point d'entrée du code qui
  n'est pas une opération d'API, comme les activities des workflows de
  l'[architecture cible](#architecture-cible-non-implémentée), qui l'appellent tel quel, puis
  persistent. Les transitions d'une proposition démarrent et
  signalent son workflow de validation ([Validation des propositions](#validation-des-propositions-validationareaproposalworkflow)),
  qui prévient son propriétaire ; celles d'une demande restent tout le processus.

### Mises en relation

Une personne qui cherche un espace demande au propriétaire d'une proposition publiée une mise en
relation (B4) : l'entité `AreaMatch`, dont le cycle de vie est la state machine
`area_match_lifecycle` (`AreaMatchWorkflow`), stockée en base. Les
opérations de l'API appliquent les transitions des deux parties, et le `MatchLifecycleWorkflow` de
Temporal les prévient et fait expirer une demande sans réponse
([Cycle de vie d'une mise en relation](#cycle-de-vie-dune-mise-en-relation-matchlifecycleworkflow)).

| Place       | Atteinte par                        | Qui                                       |
| ----------- | ----------------------------------- | ----------------------------------------- |
| `requested` | `POST /api/area_matches`            | le demandeur                              |
| `accepted`  | `PATCH …/{uuid}/accept`             | le propriétaire de la proposition         |
| `declined`  | `PATCH …/{uuid}/decline`            | le propriétaire de la proposition         |
| `cancelled` | `PATCH …/{uuid}/cancel`             | le demandeur, demandée ou acceptée        |
| `agreed`    | `PATCH …/{uuid}/agree`              | le demandeur, une fois acceptée           |
| `expired`   | `MatchLifecycleWorkflow` (Temporal) | personne : sans réponse passé `respondBy` |

- **La demande** : `{proposal, request?, introduction}`, la proposition publiée et d'un autre,
  la demande d'espace (facultative) une des siennes encore ouverte, l'introduction de 20 à 1 000
  caractères, que le propriétaire lit avant de répondre (422 sinon). Une mise en relation à la
  fois par proposition et demandeur : 409 tant qu'une est `requested` ou `accepted` (un index
  unique partiel la tient contre deux demandes simultanées). 10 demandes par jour au plus par
  personne (429, `CreateAreaMatchProcessor::DAILY_LIMIT`, compté en base).
- **Ses deux parties seules** lisent une mise en relation et ses messages :
  `AreaMatchPartyExtension` les restreint en SQL, 404 pour tout autre, et chaque transition à
  son côté (l'option `party` de l'opération : le demandeur reçoit un 404 sur `accept`, le
  propriétaire sur `agree`). Une transition que sa place n'autorise pas est un 409
  (`WorkflowTransitionProcessor`). `GET /api/area_matches` liste celles de l'utilisateur,
  `?role=owner` celles reçues sur ses propositions, `?role=requester` celles qu'il a demandées,
  `?place=`, la dernière activité d'abord (`last_activity_at` : la demande, une réponse, un
  message ou la fin, jamais une lecture), et `/place_counts` les compte. Chacune donne l'id, le titre et la ville de la
  proposition, le prénom des deux parties, le dernier message (`lastMessage`, 140 caractères, et `lastMessageAt`), le `myRole` de l'utilisateur et ses `unreadMessages`.
- **Une mise en relation garde sa proposition** : `DELETE /api/area_proposals/{uuid}` est un 409
  dès que quelqu'un a demandé une mise en relation à son sujet, quelle que soit sa place, car
  les messages appartiennent aussi à l'autre partie (`DeleteAreaProposalProcessor`). L'archiver
  la retire.
- **La conversation** s'ouvre quand le propriétaire accepte, et reste ouverte après l'accord :
  `POST /api/area_matches/{uuid}/messages` (`{content}`, 2 000 caractères, texte brut ; 409 dans
  toute autre place), `GET /api/area_match_messages?match=<uuid>` (du plus ancien, `order[createdAt]=desc` du plus récent, par date puis id ; 30 par page ;
  `mine` dit qui a écrit chacun), `PATCH /api/area_matches/{uuid}/read` marque lus ceux de
  l'autre partie.
- **Les règles vivent dans le domaine** : `AreaMatchLifecycleSubscriber` les lie aux événements
  du workflow, pour qu'elles tiennent quel que soit qui applique une transition. Une demande
  passé son `respondBy` (14 jours, `AreaMatchLifecycle::RESPONSE_DELAY`) ne peut plus recevoir
  de réponse, une réponse date `answeredAt` et une fin `endedAt`, et l'accord archive la demande
  d'espace à laquelle il répond. `AreaMatchLifecycle` (`request`, `apply`, `expire`) est le point
  d'entrée du code qui n'est pas une opération d'API : les activités de `MatchLifecycleWorkflow`
  ([Cycle de vie d'une mise en relation](#cycle-de-vie-dune-mise-en-relation-matchlifecycleworkflow))
  l'appellent tel quel, comme `app:area-matches:expire`, un filet quotidien.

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
- **Front :** `useEspaceLiveUpdates()` dans `libs/vue/business/espace/api`, appelé une fois par le
  layout de l'app, tient à jour ce qu'ont lu tous les composables d'endpoint : une proposition
  change sur place, et les listes affichées sont relues, aussitôt.
- **Seule une proposition publiée est poussée entière** : tout utilisateur connecté peut s'abonner
  aux topics des propositions, alors que l'API cache à la plupart une proposition dans un autre
  état. Un tel changement, comme une suppression, est poussé sous la forme du seul `@id`, et un
  écran qui affiche la proposition la relit par un `GET` (200 pour son auteur, avec son
  `rejectionReason` ; 404 pour les autres). Entière, mais sans son `mine` (si l'utilisateur l'a
  proposée), qui dépend de qui la lit : l'app ne propose de contacter que le propriétaire de celle
  d'un autre.
- **Les mises en relation n'atteignent que leurs deux parties** : `AreaMatchMercureListener`
  publie une mise en relation sur son IRI et un message sur `<IRI de la mise en relation>/messages`,
  tous deux aussi sur le topic propre de chaque partie, `/api/people/{userIdentifier}/area_matches`
  (`AreaMatchTopics`), que le jeton de l'utilisateur n'accorde qu'à lui (un sélecteur `exact` à
  côté du motif des propositions). Une mise à jour omet ce qui dépend de qui la lit (`myRole`,
  `unreadMessages`, le `mine` d'un message) : relire pour ceux-là.
- **Pas un canal de notification.** Mercure reflète les données sur les écrans ouverts. Les
  notifications d'espace partent des activités Temporal, via Novu (voir
  [Temporal et Novu : le socle](#temporal-et-novu--le-socle)).

### Temporal et Novu : le socle

Ce sur quoi tournent les workflows de l'[architecture cible](#architecture-cible-non-implémentée)
(B5a). Ses workflows : [Validation des propositions](#validation-des-propositions-validationareaproposalworkflow)
et [Cycle de vie d'une mise en relation](#cycle-de-vie-dune-mise-en-relation-matchlifecycleworkflow).

- **Le worker** : `bin/worker.php` (`App\Temporal\Worker\TemporalWorker`) sous RoadRunner
  (`.rr.yml`), le service `temporal-worker` de `compose.yml` : l'image et l'environnement de
  l'API, sur la task queue `espace` (`TEMPORAL_TASK_QUEUE`). Une classe portant
  `#[WorkflowInterface]` ou `#[ActivityInterface]` de Temporal est l'un de ses workflows ou de
  ses activities (`Kernel::build()`), une activity étant un service du conteneur, dont les
  services sont réinitialisés après chaque activity (`ResetServicesInterceptor`).
- **L'API démarre et signale les workflows par l'API HTTP de Temporal** (`TemporalClient` :
  `HttpTemporalClient`, à `TEMPORAL_HTTP_URL` ; un serveur Temporal 1.22 ou plus récent), avec
  des IDs uniquement. Démarrer un workflow déjà en cours ne fait rien de plus (`USE_EXISTING`) ;
  un signal à un workflow qui ne tourne pas lève `WorkflowNotFound`. Pas le client gRPC du SDK :
  son extension grpc ne peut pas être dans l'image de production (compilée sous QEMU pour arm64,
  elle faisait dépasser à chaque build d'image d'API la limite de 6 h de GitHub). espace-api a
  donc son propre `Dockerfile` : celui partagé, plus `sockets` et RoadRunner dans toutes les
  images, et `grpc` et le serveur de test de Temporal dans les seules images de dev et de test.
- **Notifications** : `Notifier` (`NovuNotifier`, à `NOVU_API_URL` avec `NOVU_API_KEY`), appelé
  depuis les activities uniquement : un déclenchement d'un workflow Novu, pour le subscriber
  qu'est l'ID Zitadel de la personne, avec un `transactionId` qu'une nouvelle tentative répète.
  Sans clé, la notification est seulement journalisée en dev et en test, et échoue en
  production, pour que Temporal la reprenne une fois la clé en place. De même pour un
  déclenchement que Novu accepte sans le traiter (un workflow désactivé, ou sans étape). Ses
  erreurs ne citent jamais le contenu, car Temporal les conserve. Les templates Novu ne sont pas dans le
  monorepo.
- **En local**, `moon run espace-api:dev` démarre aussi le serveur de développement de Temporal
  (`temporal`, son interface web sur http://localhost:19233) et le worker : le profil compose
  `temporal`, que posent les tâches `up` et `down` d'espace-api. TODO : les instances partagées
  DEV de Temporal et de Novu (leurs adresses, namespace et clé). Un environnement Dokploy fait
  tourner le worker dès que son compose pose `COMPOSE_PROFILES=temporal` et les variables
  Temporal.
- **Tests** : le Temporal Test Framework (`tests/Utils/Temporal/WorkflowTestCase`). Le premier
  test de workflow démarre, dans le conteneur, le serveur de test à saut de temps et RoadRunner
  avec le worker en environnement de test (`.rr.test.yml`). Une activity qui touche PostgreSQL y
  est simulée (`$this->activityMocks`) et testée seule, comme service : le worker est un autre
  processus, hors de la transaction des tests. `InMemoryNotifier` tient lieu de Novu.
  `TemporalHarnessTest` éprouve le harnais sur un workflow à lui
  (`tests/Functional/Temporal/Fixture`, enregistré en environnement de test seulement).

### Validation des propositions (`ValidationAreaProposalWorkflow`)

Le premier workflow de l'[architecture cible](#architecture-cible-non-implémentée) (B5b) : une
proposition soumise est vérifiée, attend la modération, et son propriétaire apprend la décision.

| Workflow                         | Classes PHP (`App\Temporal\AreaProposal`)                                                             | Queue    | ID de workflow                    |
| -------------------------------- | ----------------------------------------------------------------------------------------------------- | -------- | --------------------------------- |
| `ValidationAreaProposalWorkflow` | `ValidationAreaProposalWorkflow`, `ValidationAreaProposalActivities`, `ValidationAreaProposalTrigger` | `espace` | `area-proposal-validation-{uuid}` |

- **Démarré par le `submit` du propriétaire, signalé par la décision de la modération** :
  `ValidationAreaProposalTrigger` relève les transitions d'`area_proposal_publishing` (quel
  qu'en soit l'auteur) et, une fois validées en base (`AfterCommit`, lychen/api), démarre le
  workflow avec l'UUID de la proposition, ou lui envoie le signal `decided` (sans argument)
  après `publish` ou `reject`, par signal-with-start : une décision atteint un workflow même
  si son démarrage a été perdu (`App\Temporal\CommittedTemporalCalls` envoie ce que les
  déclencheurs ont relevé). Temporal injoignable ne fait échouer aucune requête, le
  changement étant déjà écrit : c'est journalisé.
- **Ses étapes** : l'activity `check` (la proposition attend-elle encore la modération, et ses
  coordonnées, géocodées une nouvelle fois si le géocodeur a échoué à l'écriture), puis
  l'attente de `decided`, 30 jours au plus (`MODERATION_DAYS` : au-delà, l'exécution s'arrête,
  et une décision ultérieure en démarre une nouvelle), puis l'activity `notifyOwner`. Une
  exécution par soumission : une proposition renvoyée puis soumise à nouveau en démarre une
  nouvelle.
- **La décision elle-même reste à l'API** : le `PATCH …/publish` ou `…/reject` du modérateur
  applique la transition par `AreaLifecycle` comme avant, et répond avec l'annonce telle
  qu'elle est désormais (ou un 409), ce dont dépend l'écran de modération. Le workflow
  orchestre autour : il ne l'applique pas. (Le ticket la faisait appliquer par une activity
  après le signal, ce qui aurait rendu asynchrone la réponse au modérateur.)
- **Notifications** (Novu, à l'ID Zitadel du propriétaire) : `area-proposal-published`
  (`proposalId`, `title`) et `area-proposal-rejected` (les mêmes et `rejectionReason`). Leurs
  templates sont ceux de Novu, à y créer. La notification d'une exécution a un seul
  `transactionId` (les IDs de workflow et d'exécution) : une activity rejouée n'envoie rien de
  plus.
- **Tests** : `ValidationAreaProposalWorkflowTest` (l'orchestration, activities simulées, les
  30 jours sautés), `ValidationAreaProposalActivitiesTest` (chaque activity sur PostgreSQL,
  jouée deux fois), `ValidationAreaProposalTriggerTest` (les démarrages et signaux de l'API,
  relevés par `RecordingTemporalClient`).

### Cycle de vie d'une mise en relation (`MatchLifecycleWorkflow`)

Le deuxième workflow de l'[architecture cible](#architecture-cible-non-implémentée) (B5c) : les
parties d'une mise en relation en sont prévenues, et son échéance est un timer de Temporal.

| Workflow                 | Classes PHP (`App\Temporal\AreaMatch`)                                        | Queue    | ID de workflow                |
| ------------------------ | ----------------------------------------------------------------------------- | -------- | ----------------------------- |
| `MatchLifecycleWorkflow` | `MatchLifecycleWorkflow`, `MatchLifecycleActivities`, `MatchLifecycleTrigger` | `espace` | `area-match-lifecycle-{uuid}` |

- **Démarré par la demande, signalé par la réponse** : `MatchLifecycleTrigger` démarre le
  workflow quand une `AreaMatch` est enregistrée, et lui envoie le signal `answered` (sans
  argument) après `accept` ou `decline`, ou un `cancel` avant toute réponse, par
  signal-with-start. Ce qui suit la réponse (la conversation, `agree`, un `cancel` ultérieur) ne
  le concerne plus. Comme pour les propositions, les appels partent une fois le changement validé
  en base (`App\Temporal\CommittedTemporalCalls`), et Temporal injoignable ne fait échouer
  aucune requête.
- **Ses étapes** : l'activity `notifyOwner` et, en parallèle, pour qu'une notification qui échoue
  sans cesse ne retienne pas le délai, l'attente d'`answered`, 14 jours au plus
  (`AreaMatchLifecycle::RESPONSE_DAYS`, le délai de `respondBy`), puis :
  - sans réponse, l'activity `expire` applique `expire` par `AreaMatchLifecycle` (elle échoue,
    pour que Temporal la rejoue, tant que la mise en relation n'a pas passé son `respondBy` :
    les horloges de Temporal et de l'API peuvent différer) ;
  - avec réponse, l'activity `notifyRequesterOfAcceptance`, qui prévient le demandeur si le
    propriétaire a accepté, et personne sinon : un refus ou un retrait se termine en silence.
- **Notifications** (Novu) : `area-match-requested`, au propriétaire (`matchId`, `proposalId`,
  `proposalTitle`, `requesterFirstName`, `introduction`), et `area-match-accepted`, au
  demandeur (les trois mêmes IDs et `ownerFirstName`), chacune avec un `transactionId` de son
  exécution. Les parties voient déjà ces prénoms dans la mise en relation. Un nouveau message ne
  prévient encore personne.
- **`app:area-matches:expire` reste**, plus nécessaire toutes les heures : un passage quotidien
  rattrape les mises en relation dont le workflow n'a jamais démarré (demandées avant son
  déploiement, ou Temporal injoignable alors et aucune réponse depuis).
- **Tests** : `MatchLifecycleWorkflowTest` (les 14 jours sautés), `MatchLifecycleActivitiesTest`,
  `MatchLifecycleTriggerTest`.

## Architecture cible (non implémentée)

> **Statut : non implémentée.** Cette partie est la conception visée du processus de
> validation et de mise en relation d'espace. Le monorepo en a les photos des propositions sur
> Minio, le socle sur lequel tournent les workflows, la validation des propositions et le cycle
> de vie d'une mise en relation (voir Tel que construit) ; ni `ValidationAreaRequestWorkflow` ni
> `MatchingWorkflow`. Aujourd'hui, la validation, ce sont les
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

**Environnement DEV** : Temporal et Novu doivent tourner sur des **instances partagées**, pas en local, comme Zitadel aujourd'hui (Minio n'a pas d'instance partagée : il tourne en local, dans le `compose.override.yml` d'espace-api ; tant que l'instance partagée de Temporal n'existe pas, son serveur de développement y tourne aussi). Objectif : ne pas avoir à faire tourner ces services sur les machines de dev. Seuls l'API, le front et le worker de `espace.lychen` seraient lancés localement, pointant vers ces instances partagées.

> À documenter séparément quand disponible : URLs des instances partagées DEV, procédure d'obtention des credentials/namespaces Temporal, Zitadel, Novu.

### Domaine métier — Workflows Temporal

4 workflows, séparés intentionnellement selon les règles métier de validation.

#### 1. `ValidationAreaRequestWorkflow`

- **Déclencheur** : `POST` d'une `AreaRequest`
- **Rôle** : vérifie la complétude du profil _seeker_ et la cohérence de la demande ; attend une décision de modération humaine si nécessaire (avec timeout)
- **Sortie** : si approuvé → déclenche `MatchingWorkflow`

#### 2. `ValidationAreaProposalWorkflow`

- **Construit** : voir [Validation des propositions](#validation-des-propositions-validationareaproposalworkflow), déclenché par `submit` ; les transitions du modérateur restent à l'API, et rien ne signale encore de `MatchingWorkflow`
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
- **Déjà construit** : l'état de la paire, l'entité `AreaMatch` et son workflow Symfony
  ([Mises en relation](#mises-en-relation)), et le workflow lui-même, un par mise en relation
  ([Cycle de vie d'une mise en relation](#cycle-de-vie-dune-mise-en-relation-matchlifecycleworkflow)) :
  il prévient le propriétaire de la demande et le demandeur de l'acceptation, et fait expirer
  les demandes sans réponse. Non construits : les notifications de l'accord et la clôture de la
  demande, que fait le `agree` des parties dans l'API. Une mise en relation existe aussi sans
  demande d'espace (le demandeur la demande depuis une proposition) : le workflow n'a
  alors pas d'`AreaRequest` à clore.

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
