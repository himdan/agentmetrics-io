# agentmetrics-io

Telemetry + analytics platform for AI-assisted software development.

Answers how much code is AI-generated, whether AI improves or regresses productivity and quality, which teams use it effectively, and what the ROI is. ([Requirements](features/01-requirements/README.md))

## Stack

| Layer | Choice |
|---|---|
| Backend | PHP / Symfony + API Platform 3.x |
| Database | PostgreSQL |
| Identity | Keycloak (OIDC, SPA + PKCE) |
| Async | RabbitMQ |
| Frontend | Angular SPA (`frontend/`) |
| Runtime | Docker Compose ([details](features/08-deployment/README.md)) |

See [AGENTS.md](AGENTS.md) for full stack, conventions, and per-context directory layout.

## Project structure

```
features/            # Full specification (start here)
├── 01-requirements/ # Personas, use cases, KPI catalog
├── 02-architecture/ # System context, Docker topology, Nginx routing
├── 03-domain/       # Bounded contexts, ERD, aggregate boundaries
├── 04-flows/        # CQRS pipeline, webhook + pull ingestion
├── 05-integrations/ # GitHub OAuth, multi-provider pattern
├── 06-security/     # Keycloak IAM, token encryption
├── 07-api/          # API Platform resource definitions, endpoint catalog
└── 08-deployment/   # Docker Compose services, SSL, environment

AGENTS.md            # Instruction file for AI coding agents
```

## Getting started

```bash
docker compose up -d postgres rabbitmq keycloak
docker compose up -d php worker scheduler nginx
docker compose exec php bin/console doctrine:migrations:migrate
```

See [Deployment](features/08-deployment/README.md) for full service topology and startup order.

## State

Repository scaffold — `.gitignore` only. Specification documented in `features/`. Ready for code generation.
