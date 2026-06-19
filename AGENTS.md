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
| Frontend | Angular SPA (in `frontend/`) |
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
| `/api/` | PHP-FPM (Symfony) |
| `/broker/` | RabbitMQ management (15672) |
| `/auth/` | Keycloak HTTP (8080) |

Self-signed SSL cert generated on container start via `openssl req -x509 ...`. HTTP 80 redirects to 443.

## Docker Compose services

| Service | Command | Notes |
|---|---|---|
| `nginx` | Serve + proxy | Single entrypoint, cert generation entrypoint |
| `php` | PHP-FPM | Symfony app |
| `worker` | `messenger:consume async -vv` | Same image as `php` |
| `scheduler` | Cron daemon | Dispatches scheduled pull commands |
| `postgres` | postgres:16 | Primary database |
| `keycloak` | Keycloak OIDC | Identity provider |
| `rabbitmq` | rabbitmq:3-management | Async transport + management UI |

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

- `.env.local` — local overrides (gitignored)
- `config/secrets/prod/` — production secrets (gitignored)
- `var/` — cache, logs, bare repos (gitignored)
- `vendor/` — PHP dependencies (gitignored)
- `public/bundles/` — built assets (gitignored)
- `docker-data/` — Docker volume data (gitignored)
- `.php-cs-fixer.php` / `.php-cs-fixer.cache` — formatter config/cache (gitignored)

## Non-functional

| Dimension | Decision |
|---|---|
| **Git storage** | Bare repos cached in `var/repos/` per integration |
| **Data retention** | Raw data kept forever |
| **Scalability** | Stateless PHP-FPM, workers scale independently |
| **Security** | Tokens encrypted at rest, JWT via Keycloak, rate limiting |
| **Observability** | Monolog structured logs, health endpoint, RabbitMQ management UI |
| **Reliability** | Retry → dead-letter queue; idempotent ingestion |

## TBD (fill in as code lands)

- Exact `composer` / `npm` / `php bin/console` commands
- PHP-CS-Fixer config and lint command
- PHPUnit config and test execution commands (unit vs integration vs functional)
- Angular CLI commands for dev/build
- Keycloak realm/client config export
- CI workflow definition
