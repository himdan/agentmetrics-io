# 02 — Architecture

## System context (C4 Level 1)

```mermaid
graph TD
    Admin["👤 Organization Admin"]
    Dev["👤 Developer / EM"]
    GitHub["🌐 GitHub.com"]

    subgraph "agentmetrics-io"
        Nginx["Nginx (agentmetrics.loc)"]
        SPA["Angular SPA"]
        API["Symfony PHP-FPM"]
        Worker["Messenger Worker"]
        Scheduler["Cron Scheduler"]
        Keycloak["Keycloak OIDC"]
        RabbitMQ["RabbitMQ"]
        Postgres["PostgreSQL"]
    end

    Admin --> SPA
    Dev --> SPA
    SPA --> Nginx
    SPA --> Keycloak
    Nginx --> API
    Nginx --> Keycloak
    API --> Postgres
    API --> RabbitMQ
    Worker --> RabbitMQ
    Worker --> Postgres
    Scheduler --> RabbitMQ
    Scheduler -- cron triggers --> Worker
    GitHub -- webhook --> Nginx
    GitHub -- API polling --> Worker
```

## Docker Compose topology

```mermaid
graph LR
    subgraph "Docker Network"
        Nginx["nginx:alpine<br/>443/80"]
        PHP["php:8.x-fpm<br/>Symfony"]
        Worker["worker<br/>messenger:consume"]
        Scheduler["scheduler<br/>cron daemon"]
        Postgres["postgres:16<br/>5432"]
        Keycloak["keycloak<br/>8080"]
        RabbitMQ["rabbitmq:3-mgmt<br/>5672 / 15672"]
    end

    Nginx --> PHP
    PHP --> Postgres
    PHP --> RabbitMQ
    Worker --> Postgres
    Worker --> RabbitMQ
    Scheduler --> RabbitMQ
    PHP --> Keycloak
```

## Nginx routing (agentmetrics.loc)

```mermaid
graph TD
    Client["Client Browser"] --> Nginx["Nginx :443"]
    Nginx -->|"/"| Angular["Angular SPA<br/>(static / proxy)"]
    Nginx -->|"/api/"| Symfony["PHP-FPM<br/>Symfony API"]
    Nginx -->|"/auth/"| KC["Keycloak :8080"]
    Nginx -->|"/broker/"| RMQ["RabbitMQ :15672<br/>Management UI"]
    Nginx -->|"80 → 443"| Redirect["Redirect"]
```

## Key design decisions

| Decision | Rationale |
|---|---|
| **Single Nginx entrypoint** | No CORS issues between SPA ↔ API ↔ Keycloak in dev |
| **Self-signed SSL at container start** | PKCE flow requires secure context (HTTPS) even in dev |
| **Worker separate from PHP-FPM** | Heavy ingestion jobs don't block web requests |
| **RabbitMQ for async transport** | Reliable delivery, dead-letter queues, management UI |
| **Bare repos cached on disk** | Minimizes clone time per sync, supports efficient `git fetch` |
| **API Platform 3.x** | YAML resource definitions, custom state providers/processors, Messenger integration for CQRS |
| **Doctrine XML mappings** | Per-context `Infrastructure/Doctrine/` — zero annotations on domain entities |
