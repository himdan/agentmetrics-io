# 03 — Domain

## Bounded context map

```mermaid
graph TD
    subgraph Identity["Bounded Context: Identity"]
        Org["Organization<br/>(Aggregate Root)"]
        User["User"]
        OrgMember["OrganizationMember"]
    end

    subgraph Integration["Bounded Context: Integration"]
        IntegrationRoot["Integration<br/>(Aggregate Root)"]
        OAuthToken["OAuthToken<br/>(Value Object — encrypted)"]
        ProviderConfig["ProviderConfig<br/>(Value Object)"]
    end

    subgraph Ingestion["Bounded Context: Ingestion"]
        Repo["Repository"]
        Commit["Commit"]
        IngestionJob["IngestionJob"]
    end

    subgraph PM["Bounded Context: ProjectManagement"]
        Issue["Issue"]
        PullRequest["PullRequest"]
        Sprint["Sprint"]
    end

    subgraph Analytics["Bounded Context: Analytics"]
        MetricSnapshot["MetricSnapshot"]
        AIHeuristic["AIHeuristic<br/>(Value Object)"]
        AIClassification["AIClassification<br/>(Value Object)"]
    end

    Org --> User
    Org --> OrgMember
    Org --> IntegrationRoot
    IntegrationRoot --> OAuthToken
    IntegrationRoot --> ProviderConfig
    IntegrationRoot --> Repo
    Repo --> IngestionJob
    Repo --> Commit
    Repo --> PullRequest
    Repo --> Issue
    Commit --> AIClassification
    AIClassification --> AIHeuristic
    Issue --> Sprint
```

## Entity relationship

```mermaid
erDiagram
    Organization ||--o{ OrganizationMember : has
    Organization ||--o{ Integration : owns
    OrganizationMember }o--|| User : references
    User ||--o{ OrganizationMember : belongs_to

    Integration ||--o{ Repository : tracks
    Integration {
        uuid id PK
        uuid organization_id FK
        string provider_type "github | gitlab | jira..."
        string provider_uid "GitHub org ID"
        encrypted oauth_token
        json scopes
        datetime connected_at
    }

    Repository ||--o{ Commit : contains
    Repository ||--o{ PullRequest : has
    Repository ||--o{ Issue : has
    Repository {
        uuid id PK
        uuid integration_id FK
        string provider_repo_id
        string name "owner/repo"
        string default_branch
        datetime last_pulled_at
    }

    Commit ||--|| AIClassification : classified_by
    Commit {
        uuid id PK
        uuid repository_id FK
        string sha
        string author_name
        string author_email
        string message
        datetime authored_at
        int lines_added
        int lines_deleted
        json files_changed
    }

    AIClassification {
        uuid id PK
        uuid commit_id FK
        bool is_ai_generated
        string heuristic "message_pattern | co_author | label | statistical"
        float confidence "0.0 - 1.0"
    }

    PullRequest {
        uuid id PK
        uuid repository_id FK
        int pr_number
        string state "open | closed | merged"
        string title
        datetime created_at
        datetime merged_at
        int additions
        int deletions
    }

    Issue {
        uuid id PK
        uuid repository_id FK
        int issue_number
        string title
        string state "open | closed"
        string issue_type "bug | feature | chore"
        datetime created_at
        datetime closed_at
    }
```

## Aggregate boundaries

| Aggregate | Root | Key invariants |
|---|---|---|
| **Organization** | `Organization` | Name unique; owner always member |
| **Integration** | `Integration` | One per provider type per org; token must be valid |
| **Repository** | `Repository` | Unique per integration + provider_repo_id; last_pulled_at monotonic |
| **IngestionJob** | `IngestionJob` | One active job per repository at a time |

## Persistence & API mapping

| Concern | Mechanism | Location |
|---|---|---|
| ORM mapping | XML files | `Infrastructure/Doctrine/{Entity}.orm.xml` |
| Repository impl | Doctrine `EntityRepository` | `Infrastructure/Repository/` |
| API resource definition | YAML files | `Infrastructure/ApiPlatform/resources.yaml` |
| API state providers | Custom `StateProviderInterface` | `Infrastructure/ApiPlatform/State/Provider/` |
| API state processors | Custom `StateProcessorInterface` | `Infrastructure/ApiPlatform/State/Processor/` |

Domain entities contain zero annotations or attributes for persistence or serialization — all mapping is externalized to XML (Doctrine) and YAML (API Platform).
