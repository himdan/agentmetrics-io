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
| Frontend | Angular SPA (`front/`) |
| Runtime | Docker Compose ([details](features/08-deployment/README.md)) |

See [AGENTS.md](AGENTS.md) for full stack, conventions, and per-context directory layout.

## Project structure

```
app/                 # Symfony backend
├── src/             # DDD code (Context/ per bounded context)
├── config/          # Symfony config (packages/, routes/)
├── public/          # Front controller (index.php)
└── ...

front/               # Angular SPA
├── src/
├── angular.json
└── ...

docker/              # Docker images and configs
├── phpDockerfile
├── angularDockerfile
└── nginx/

features/            # Full specification (start here)
├── 01-requirements/
├── ...
└── 09-branching/

AGENTS.md            # Instruction file for AI coding agents
```

## Getting started

```bash
docker compose build
docker compose up -d
docker compose exec php bin/console doctrine:migrations:migrate
```

See [Deployment](features/08-deployment/README.md) for full service topology and startup order.

## State

Repository scaffold — Docker Compose, Symfony skeleton, DDD directory tree, Angular scaffold. Specification documented in `features/`. Ready for code generation.
