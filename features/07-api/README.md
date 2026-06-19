# 07 — API

Built with **API Platform 3.x**. All resource definitions live as YAML files in each bounded context's `Infrastructure/ApiPlatform/resources.yaml`. Custom state providers handle analytics and read-model queries; custom state processors bridge API Platform to Messenger (CQRS).

No manual controllers — API Platform generates routes, serialization, pagination, filters, and OpenAPI docs from YAML config.

## Base URL

```
https://agentmetrics.loc/api/
```

All endpoints require `Authorization: Bearer {jwt}` unless noted.

## YAML resource definition example

```yaml
# src/Context/Identity/Infrastructure/ApiPlatform/resources.yaml
resources:
  App\Context\Identity\Domain\Organization:
    operations:
      ApiPlatform\Metadata\GetCollection:
        provider: App\Context\Identity\Infrastructure\ApiPlatform\State\Provider\OrganizationCollectionProvider
        security: 'is_granted("ROLE_USER")'
      ApiPlatform\Metadata\Post:
        processor: App\Context\Identity\Infrastructure\ApiPlatform\State\Processor\CreateOrganizationProcessor
        security: 'is_granted("ROLE_USER")'
      ApiPlatform\Metadata\Get:
        provider: App\Context\Identity\Infrastructure\ApiPlatform\State\Provider\OrganizationItemProvider
        security: 'is_granted("ORGANIZATION_MEMBER", object)'
      ApiPlatform\Metadata\Delete:
        processor: App\Context\Identity\Infrastructure\ApiPlatform\State\Processor\DeleteOrganizationProcessor
        security: 'is_granted("ORGANIZATION_OWNER", object)'
    properties:
      id:
        identifier: true
      name:
        readable: true
        writable: true
      members:
        readable: true
        writable: false
```

## CQRS bridge pattern

```
HTTP POST /api/organizations
  → API Platform router
    → Custom StateProcessor::process()
      → Dispatches CreateOrganizationCommand via Messenger
        → CommandHandler persists domain entity
          → Returns Organization aggregate
    → API Platform serializes response (YAML groups)
```

## Resource catalog

### Identity

| Operation | Endpoint | Security |
|---|---|---|
| List orgs | `GET /api/organizations` | `ROLE_USER` |
| Create org | `POST /api/organizations` | `ROLE_USER` |
| Get org | `GET /api/organizations/{id}` | `ORGANIZATION_MEMBER` |
| Delete org | `DELETE /api/organizations/{id}` | `ORGANIZATION_OWNER` |
| List members | `GET /api/organizations/{id}/members` | `ORGANIZATION_MEMBER` |
| Add member | `POST /api/organizations/{id}/members` | `ORGANIZATION_ADMIN` |
| Remove member | `DELETE /api/organizations/{id}/members/{userId}` | `ORGANIZATION_ADMIN` |

### Integration

| Operation | Endpoint | Security |
|---|---|---|
| List integrations | `GET /api/organizations/{id}/integrations` | `ORGANIZATION_MEMBER` |
| Start GitHub OAuth | `POST /api/organizations/{id}/integrations/github/authorize` | `ORGANIZATION_ADMIN` |
| Complete OAuth | `POST /api/integrations/github/callback` | `ROLE_USER` |
| Disconnect | `DELETE /api/integrations/{id}` | `ORGANIZATION_ADMIN` |
| Update config | `PATCH /api/integrations/{id}` | `ORGANIZATION_ADMIN` |

### Repositories

| Operation | Endpoint | Security |
|---|---|---|
| List repos | `GET /api/organizations/{id}/repositories` | `ORGANIZATION_MEMBER` |
| Repo details | `GET /api/repositories/{id}` | `ORGANIZATION_MEMBER` |
| Trigger sync | `POST /api/repositories/{id}/sync` | `ORGANIZATION_ADMIN` |

### Analytics (custom state providers)

Analytics are read-only projections — never persisted as API Platform resources. Each endpoint uses a custom `StateProviderInterface` that queries the read model (materialized views / summary tables).

| Operation | Endpoint | Parameters |
|---|---|---|
| Overview | `GET /api/organizations/{id}/analytics/overview` | `period` (7d, 30d, quarter) |
| By team | `GET /api/organizations/{id}/analytics/by-team` | `period` |
| By repo | `GET /api/organizations/{id}/analytics/by-repo` | `period` |
| Cycle time | `GET /api/organizations/{id}/analytics/cycle-time` | `period` |
| Trend | `GET /api/organizations/{id}/analytics/trend` | `granularity` (day, week, month) |

### Webhooks (phase 2)

Webhooks bypass API Platform — a lightweight Symfony controller validates the HMAC signature and dispatches to Messenger.

| Operation | Endpoint | Notes |
|---|---|---|
| GitHub event | `POST /api/webhooks/github/{integrationId}` | `202 Accepted` on valid HMAC, `401` on invalid |

## Response envelope

API Platform defaults (JSON-LD / Hydra):

```json
{
  "@context": "/api/contexts/Organization",
  "@id": "/api/organizations",
  "@type": "hydra:Collection",
  "hydra:member": [ ... ],
  "hydra:totalItems": 120
}
```

## Error format

```json
{
  "@context": "/api/contexts/Error",
  "@type": "hydra:Error",
  "hydra:title": "An error occurred",
  "hydra:description": "Integration not found or access denied"
}
```

## HTTP status codes

| Code | When |
|---|---|
| 200 | Success |
| 201 | Created (POST) |
| 202 | Accepted (webhook, sync trigger) |
| 204 | No Content (DELETE) |
| 400 | Validation error |
| 401 | Missing/invalid JWT |
| 403 | Valid JWT but not authorized |
| 404 | Resource not found |
| 409 | Conflict (duplicate integration) |
| 422 | Unprocessable entity (validation) |
| 429 | Rate limited |
| 500 | Internal error |
