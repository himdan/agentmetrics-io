# AGENTS.md — agentmetrics-io

## What this is

Telemetry + analytics platform for AI-assisted software development. Answers: how much code is AI-generated, does AI improve productivity, increase bugs or tech debt, which teams use it effectively, and what is the ROI.

## Stack

| Layer | Choice |
|---|---|---|
| Backend | PHP / Symfony |
| Paradigm | DDD (bounded contexts) + CQRS (Symfony Messenger) |
| REST API | API Platform 3.x (YAML resource definitions) |
| Database | PostgreSQL |
| Identity | Keycloak (OIDC) |
| Async transport | RabbitMQ |
| API auth | JWT (Keycloak, SPA + PKCE flow) |
| Frontend | Angular SPA (in `front/`) |
| Git storage | Bare repos cached in `var/repos/` |
| Linter | PHP-CS-Fixer |
| Runtime | Docker Compose |

## Bounded contexts

| Context | Responsibility |
|---|---|
| `Identity` | Organizations, users, Keycloak subject mapping, membership in app DB |
| `Integration` | Per-provider connections (GitHub first), OAuth token management, webhook config |
| `Ingestion` | Git cloning, API polling (cron), webhook processing |
| `Analytics` | AI detection heuristics, metric computation, dashboard data |
| `ProjectManagement` | GitHub Issues → unified issue/cycle/project model |

DDD structure per context: `Domain/`, `Application/` (Command/Query + Handlers), `Infrastructure/`, `Presentation/` (Controllers).

## Per-context directory layout

```
src/Context/{Name}/
├── Domain/                          # Pure entities, value objects, repository interfaces, domain events
├── Application/
│   ├── Command/{Name}Command.php
│   ├── Query/{Name}Query.php
│   └── Handler/{Name}Handler.php
├── Infrastructure/
│   ├── Doctrine/{Entity}.orm.xml    # Doctrine ORM XML mappings (zero annotations on entities)
│   ├── ApiPlatform/
│   │   ├── resources.yaml           # API Platform resource definitions
│   │   ├── State/Provider/          # Custom state providers (analytics, read-model queries)
│   │   └── State/Processor/         # Custom state processors (CQRS command dispatch)
│   └── Repository/                  # Doctrine repository implementations of Domain interfaces
└── Presentation/                    # Minimal — API Platform handles routing
```

## Nginx routing (`agentmetrics.loc` — HTTPS)

| Path | Upstream |
|---|---|
| `/` | Angular SPA |
| `/backend/` | Internal Nginx backend → PHP-FPM (Symfony) |
| `/bundles/` | Internal Nginx backend → Symfony assets |
| `/broker/` | RabbitMQ management (15672) |
| `/auth/` | Keycloak HTTP (8080) |

Self-signed SSL cert generated via `ssl.sh` (run manually before `docker compose up`). HTTP 80 redirects to 443.

## Docker Compose services

| Service | Command | Notes |
|---|---|---|
| `nginx` | nginx:alpine default entrypoint | Pure nginx (SSL generated externally via `ssl.sh`) |
| `php` | `docker/phpDockerfile` | Symfony PHP-FPM (app/) |
| `worker` | `docker/phpDockerfile` | `messenger:consume async -vv` |
| `scheduler` | `docker/phpDockerfile` | Cron daemon (`crond -f`) |
| `angular` | `docker/angularDockerfile` | Angular dev server (`front/`) |
| `postgres` | postgres:16-alpine | Primary database |
| `keycloak` | quay.io/keycloak/keycloak:25.0 | OIDC identity provider |
| `rabbitmq` | rabbitmq:3-management-alpine | Async transport + management UI |

## Data flow

```
GitHub ──webhook──▶ nginx ──▶ PHP (Ingestion/Presentation)
                         └──▶ messenger:dispatch ▶ RabbitMQ ──▶ worker (clone bare repo, parse commits, fetch issues)
                                                                              └──▶ store to PostgreSQL

Cron (scheduler) ──▶ messenger:dispatch (PullIntegrationDataCommand) ▶ RabbitMQ ──▶ worker
```

## Key conventions

- **No `@ORM` or API Platform annotations in domain entities** — Doctrine XML mappings in `Infrastructure/Doctrine/`, API Platform YAML in `Infrastructure/ApiPlatform/`. Domain entities stay pure.
- **Repository interfaces** in `Domain/`, implementations in `Infrastructure/Repository/`.
- **Use cases are Command/Query objects** dispatched via Messenger. API Platform state providers/processors wire HTTP → CQRS.
- **API Platform resources** defined as YAML files in each context's `Infrastructure/ApiPlatform/resources.yaml`. Serialization groups, validation, filters, and operations all in YAML.
- **OAuth tokens** (GitHub) encrypted at rest in DB.
- **All async work** routes through RabbitMQ. Failed jobs retry with backoff, then dead-letter queue.
- **Idempotent ingestion** — webhooks and pull commands can be safely replayed.
- **Data retention** — raw events kept forever, rollups for dashboard performance as needed.

## Git conventions (from .gitignore)

- `app/.env.local` — local overrides (gitignored)
- `app/config/secrets/prod/` — production secrets (gitignored)
- `app/var/` — cache, logs, bare repos (gitignored)
- `app/vendor/` — PHP dependencies (gitignored)
- `app/public/bundles/` — built assets (gitignored)
- `app/.php-cs-fixer.php` / `app/.php-cs-fixer.cache` — formatter config/cache (gitignored)
- `docker-data/` — Docker volume data (gitignored)
- `front/node_modules/` / `front/dist/` / `front/.angular/` — Angular build output (gitignored)

## Non-functional

| Dimension | Decision |
|---|---|
| **Git storage** | Bare repos cached in `var/repos/` per integration |
| **Data retention** | Raw data kept forever |
| **Scalability** | Stateless PHP-FPM, workers scale independently |
| **Security** | Tokens encrypted at rest, JWT via Keycloak, rate limiting |
| **Observability** | Monolog structured logs, health endpoint, RabbitMQ management UI |
| **Reliability** | Retry → dead-letter queue; idempotent ingestion |

## Dev commands (all in Docker)

| Task | Command |
|---|---|
| Build images | `docker compose build` |
| Start all services | `docker compose up -d` |
| Install PHP deps | `docker compose run --rm php composer install` |
| Install JS deps | `docker compose run --rm angular npm ci` |
| Run migrations | `docker compose exec php bin/console doctrine:migrations:migrate` |
| Symfony console | `docker compose exec php bin/console <command>` |
| PHP-CS-Fixer | `docker compose exec php php vendor/bin/php-cs-fixer fix` |
| Run tests | `docker compose exec php php vendor/bin/phpunit` |
| Angular CLI | `docker compose exec angular ng <command>` |
| Container shell | `docker compose exec php sh` or `docker compose exec angular sh` |
| Service logs | `docker compose logs -f <service>` |

## TBD (fill in as code lands)

- PHP-CS-Fixer config file (`.php-cs-fixer.dist.php` in app/)
- PHPUnit config (in app/)
- Keycloak realm/client config export
- CI workflow definition
