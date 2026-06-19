# 06 — Security

## Identity & Access Management

```mermaid
sequenceDiagram
    participant User as User
    participant SPA as Angular SPA
    participant KC as Keycloak
    participant API as Symfony API

    User->>SPA: Visit agentmetrics.loc
    SPA->>KC: Redirect to /auth/realms/agentmetrics/protocol/openid-connect/auth
    User->>KC: Login (username + password / Google / GitHub)
    KC-->>SPA: Authorization code
    SPA->>KC: POST /auth/realms/agentmetrics/protocol/openid-connect/token<br/>(code + PKCE verifier + client_id)
    KC-->>SPA: {access_token, refresh_token, id_token}

    SPA->>API: GET /api/organizations<br/>Authorization: Bearer {access_token}
    API->>KC: POST /auth/realms/agentmetrics/protocol/openid-connect/token/introspect
    KC-->>API: {active: true, sub, email, ...}

    API->>API: Lookup user by keycloak_id
    API->>API: Load user's organizations + roles
    API-->>SPA: 200 OK {organizations: [...]}

    Note over SPA,API: Refresh token when access_token expires
    SPA->>KC: POST /auth/realms/agentmetrics/protocol/openid-connect/token<br/>(refresh_token + client_id)
    KC-->>SPA: {access_token, ...}
```

## Org membership model

```mermaid
erDiagram
    User {
        uuid id PK
        string keycloak_id
        string email
        string display_name
    }

    Organization {
        uuid id PK
        string name
    }

    OrganizationMember {
        uuid id PK
        uuid organization_id FK
        uuid user_id FK
        string role "owner | admin | viewer"
    }

    Organization ||--o{ OrganizationMember : has
    User ||--o{ OrganizationMember : belongs_to
```

## Token encryption

OAuth tokens stored per Integration entity are encrypted at rest:

| Aspect | Detail |
|---|---|
| Algorithm | AES-256-GCM |
| Key source | `APP_SECRET` environment variable (Docker secret in production) |
| Library | `symfony/doctrine-encrypt-bundle` or Doctrine custom type |
| Storage | `bytea`/`text` column in PostgreSQL |
| Scope | Provider access tokens + refresh tokens + webhook secrets |

## API security

| Layer | Mechanism |
|---|---|
| Transport | TLS 1.3 (Nginx terminates) |
| Authentication | JWT Bearer token in `Authorization` header |
| Token validation | Introspection endpoint or JWKS (Keycloak) |
| Authorization | Organization membership + role check in Application layer |
| Rate limiting | Nginx `limit_req_zone` or Symfony rate limiter |
| CORS | Nginx config — allow `https://agentmetrics.loc` only |
| CSRF | N/A for Bearer token API; PKCE handles auth flow |
