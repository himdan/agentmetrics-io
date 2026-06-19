# 05 — Integrations

## Multi-provider pattern

Each external service (GitHub, GitLab, Jira, ClickUp) is a **provider** modeled as an `Integration` entity. The entity stores:

- `provider_type` — discriminator (`github`, `gitlab`, `jira`, `clickup`)
- `provider_uid` — external org/workspace ID
- `oauth_token` — encrypted access token
- `scopes` — what the token can access
- `webhook_secret` — for HMAC validation (phase 2)

```mermaid
classDiagram
    class Integration {
        +uuid id
        +string providerType
        +string providerUid
        +encrypted oauthToken
        +json scopes
        +string? webhookSecret
        +datetime connectedAt
        +connect()
        +disconnect()
        +refreshToken()
        +validateWebhook()
    }

    class GitHubIntegration {
        +string githubOrgName
        +string[] repositories
        +string[] webhookEvents
        +fetchRepos()
        +createWebhook()
        +deleteWebhook()
    }

    class IntegrationRepository {
        +findByOrgAndType()
        +findActiveByType()
        +countByOrg()
    }

    Integration <|-- GitHubIntegration
    IntegrationRepository .. Integration
```

## GitHub OAuth flow

```mermaid
sequenceDiagram
    participant User as Admin
    participant SPA as Angular SPA
    participant API as Symfony API
    participant GH as GitHub.com

    User->>SPA: Click "Connect GitHub"
    SPA->>API: POST /api/integrations/github/authorize
    API-->>SPA: Redirect URL (GitHub OAuth)

    SPA->>GH: GET https://github.com/login/oauth/authorize
    User->>GH: Authorize app (select org + repos)
    GH-->>SPA: Redirect URI?code=AUTHORIZATION_CODE

    SPA->>API: POST /api/integrations/github/callback<br/>{code: "..."}
    API->>GH: POST /login/oauth/access_token<br/>{code, client_id, client_secret}
    GH-->>API: {access_token, refresh_token, scope}

    API->>API: Encrypt token at rest
    API->>API: Store Integration entity<br/>(org_id, provider_uid, encrypted token, scopes)
    API->>GH: GET /user/orgs (verify org access)
    API->>GH: GET /orgs/{org}/repos (list repos)

    API-->>SPA: 201 Created<br/>{integration_id, repos: [...]}
    SPA->>User: "GitHub connected — N repos tracked"
```

## Webhook setup (phase 2)

After OAuth flow completes, the system optionally creates webhooks:

```mermaid
flowchart LR
    Integration["Integration<br/>created"] --> CreateHooks["For each tracked repo:<br/>POST /repos/{owner}/{repo}/hooks"]
    CreateHooks --> Hook["Payload URL: https://agentmetrics.loc/api/webhooks/github/{integrationId}<br/>Secret: (auto-generated)<br/>Events: push, pull_request, issues"]
    Hook --> Store["Store webhook_id +<br/>webhook_secret on Integration"]
    Store --> Done["Webhook active"]
```

## GitHub OAuth scopes

| Scope | Purpose |
|---|---|
| `repo` | Read commit data, PRs, issues from private repos |
| `read:org` | Verify organization membership, list org repos |
| `admin:repo_hooks` | Create/manage webhooks (phase 2) |
