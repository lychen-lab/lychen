# CLAUDE.md — espace.lychen (FR)

> **Traduction** de [`CLAUDE.md`](CLAUDE.md), pour les lecteurs francophones. Elle n'est **pas** chargée automatiquement par Claude Code, qui lit `CLAUDE.md`. La version anglaise fait foi : en cas de divergence, c'est elle qui s'applique, et toute modification se fait d'abord en anglais.

Ce fichier complète le `CLAUDE.md` racine du monorepo. Il s'applique à tout travail dans `projects/espace/` (`api`, `app`, `website`).

## Contexte à charger obligatoirement

Avant toute implémentation dans ce projet, lis en entier :

- [`docs/espace/architecture.md`](../../docs/espace/architecture.md) — ce qui est construit, et l'architecture cible (traduction : [`architecture.fr.md`](../../docs/espace/architecture.fr.md))

Ce document a deux parties :

- **Tel que construit** : les trois projets et les services partagés qu'ils utilisent (Zitadel, le hub Mercure central), les ressources DTO de l'API, le cycle de vie des annonces et leur modération (workflows Symfony, un `PATCH` par transition, 404 ou 409 mais jamais 403), et les mises à jour en temps réel via Mercure
- **Architecture cible (non implémentée)** : le processus de validation et de mise en relation sur Temporal, Novu et Minio, avec ses 4 workflows (`ValidationAreaRequestWorkflow`, `ValidationAreaProposalWorkflow`, `MatchingWorkflow`, `MatchLifecycleWorkflow`) et ses conventions Temporal (IDs uniquement entre workflows/activities, statut dupliqué en base, notifications via activities uniquement, images servies directement depuis Minio). En est construit (voir Tel que construit) : les photos des propositions sur Minio, le socle sur lequel tournent les workflows (le worker, le client Temporal par HTTP, le notificateur Novu, le harnais de tests), `ValidationAreaProposalWorkflow`, qui prévient le propriétaire d'une proposition de la décision de la modération, et `MatchLifecycleWorkflow`, qui prévient les parties d'une mise en relation et la fait expirer à son échéance

**Ne pas s'écarter de ces conventions sans validation explicite** — elles conditionnent la cohérence de tout le domaine `espace`. Les conventions de la cible s'appliquent au code qui la construira.

## Structure du projet

```
projects/espace/
├── api/          # Symfony + API Platform (espace-api)
├── app/          # PWA Vue 3 (espace-app)
├── website/      # Site statique, Vite-SSG (espace-website)
├── CLAUDE.md     # version anglaise (référence, lue par Claude Code)
└── CLAUDE.fr.md  # ce fichier (traduction)
```

Ses bibliothèques : `libs/vue/business/espace/core` (composants du domaine), `libs/vue/business/espace/api` (composables d'endpoint), `libs/typescript/espace` (constantes), et les SDK générés `libs/typescript/espace-api-sdk` et `libs/php/espace-api-sdk`.
