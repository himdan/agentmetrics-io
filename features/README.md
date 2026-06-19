# agentmetrics-io — Specification

Telemetry + analytics platform for AI-assisted software development.

## Sections

| # | Section | Contents |
|---|---|---|
| 01 | [Requirements](01-requirements/README.md) | Functional requirements, personas, KPI catalog |
| 02 | [Architecture](02-architecture/README.md) | System context, service topology, network layout |
| 03 | [Domain](03-domain/README.md) | Bounded contexts, entity model, aggregates |
| 04 | [Flows](04-flows/README.md) | CQRS pipeline, webhook ingestion, scheduled pulls |
| 05 | [Integrations](05-integrations/README.md) | GitHub OAuth, provider pattern, webhook setup |
| 06 | [Security](06-security/README.md) | Keycloak IAM, API auth, token encryption |
| 07 | [API](07-api/README.md) | REST endpoint catalog, request/response patterns |
| 08 | [Deployment](08-deployment/README.md) | Docker Compose, Nginx, SSL, environment config |
| 09 | [Branching](09-branching/README.md) | Git Flow, branch naming, PR rules, release process |

## Problem

Companies adopting AI coding tools (GitHub Copilot, Cursor, Claude Code, Codex) cannot answer:

- How much code is AI-generated?
- Does AI improve productivity?
- Does AI increase bugs or technical debt?
- Which teams use AI effectively?
- What is the ROI of AI tooling?

## Scope (MVP)

| Capability | In scope |
|---|---|
| Data sources | Git repos + GitHub API (commits, PRs, issues) |
| Ingestion | Pull (cron) day one, webhooks added later |
| Identity | Keycloak OIDC, SPA + PKCE, JWT API auth |
| Organization | Multi-tenant, membership in app DB |
| Analytics | AI-generated code %, team breakdown, cycle time |
| Dashboard | Angular SPA consuming REST API |
| Deployment | Docker Compose (single host) |
