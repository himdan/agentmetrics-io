# 04 — Flows

## Webhook ingestion (phase 2)

```mermaid
sequenceDiagram
    participant GitHub as GitHub.com
    participant Nginx as Nginx
    participant API as Symfony API
    participant Bus as Messenger (RabbitMQ)
    participant Worker as Worker
    participant DB as PostgreSQL

    GitHub->>Nginx: POST /api/webhooks/github/{integrationId}
    Nginx->>API: Forward request
    API->>API: Validate webhook secret<br/>(from integration config)
    API->>API: Dispatch ProcessWebhookCommand
    API->>Bus: ProcessWebhookCommand
    API-->>GitHub: 202 Accepted

    Bus->>Worker: ProcessWebhookCommand
    Worker->>Worker: Parse event type<br/>(push | pull_request | issues)
    Worker->>DB: Fetch integration config + token

    alt push event
        Worker->>GitHub: git fetch (bare repo)
        Worker->>Worker: Parse new commits
        Worker->>DB: Store commits
        Worker->>Worker: Run AI detection on each commit
        Worker->>DB: Store classifications
    else pull_request event
        Worker->>GitHub: Fetch PR details + diff
        Worker->>DB: Upsert PullRequest
        Worker->>Worker: Compute cycle time delta
    end
```

## Scheduled pull ingestion

```mermaid
sequenceDiagram
    participant Cron as Cron (scheduler container)
    participant Bus as Messenger (RabbitMQ)
    participant Worker as Worker
    participant GitHub as GitHub.com
    participant DB as PostgreSQL

    loop Every N minutes (per integration)
        Cron->>Bus: Dispatch PullIntegrationDataCommand(integrationId)

        Bus->>Worker: PullIntegrationDataCommand
        Worker->>DB: Fetch integration config + tokens
        
        loop Each tracked repository
            Worker->>GitHub: git fetch origin (bare repo, all refs)
            Worker->>GitHub: GET /repos/{owner}/{repo}/pulls?state=all
            Worker->>GitHub: GET /repos/{owner}/{repo}/issues?state=all
            
            Worker->>Worker: Diff new commits from last_pulled_at
            Worker->>Worker: Run AI detection heuristics
            Worker->>DB: Store commits + PRs + issues
            Worker->>DB: Update last_pulled_at
        end

        Worker->>DB: Compute metric snapshots
    end
```

## CQRS pipeline

```mermaid
flowchart LR
    subgraph HTTP["HTTP Layer"]
        Controller["API Controller"]
    end

    subgraph App["Application Layer"]
        Command["Command"]
        Handler["CommandHandler"]
        Event["Domain Event"]
        EventHandler["EventHandler"]
    end

    subgraph Infra["Infrastructure"]
        Bus["Symfony Messenger<br/>(RabbitMQ)"]
        ORM["Doctrine ORM"]
    end

    Controller -->|"deserialize + validate"| Command
    Command -->|"dispatch"| Bus
    Bus -->|"handle"| Handler
    Handler -->|"persist"| ORM
    Handler -->|"record"| Event
    Event -->|"dispatch"| Bus
    Bus -->|"handle"| EventHandler
    EventHandler -->|"side effects"| ORM
```

## Idempotency

| Operation | Idempotency key | Behaviour |
|---|---|---|
| Webhook push event | `sha` of each commit | Upsert — skip if commit SHA already exists |
| Webhook PR event | `repository_id` + `pr_number` | Upsert — update existing PR |
| Webhook issue event | `repository_id` + `issue_number` | Upsert — update existing issue |
| Scheduled pull | `repository_id` + `last_pulled_at` | Only process commits after cursor; skip if nothing new |
| Retry (dead-letter) | Same as original | Same idempotency keys apply |

## Backoff & retry

```mermaid
flowchart LR
    Job["Job fails"] --> Retry1["Retry 1 (5s)"]
    Retry1 -->|"fail"| Retry2["Retry 2 (30s)"]
    Retry2 -->|"fail"| Retry3["Retry 3 (2m)"]
    Retry3 -->|"fail"| Retry4["Retry 4 (10m)"]
    Retry4 -->|"fail"| Retry5["Retry 5 (30m)"]
    Retry5 -->|"fail"| DLQ["Dead Letter Queue<br/>(manual review)"]
```
