# 09 — Branching Strategy

## Model

**Git Flow** (simplified — no release branches). Release by merging `develop` → `main` and tagging.

## Branches

| Branch | Lifecycle | Purpose |
|---|---|---|
| `main` | Permanent | Production-ready. Merged via PR from `develop` or `hotfix/*`. Tagged with SemVer. |
| `develop` | Permanent | Integration branch. `feature/*` / `fix/*` / `chore/*` branches merge here via PR. |
| `feature/{ticket}-{slug}` | Short-lived | New features. Branched from `develop`, PR back to `develop`. |
| `fix/{ticket}-{slug}` | Short-lived | Bugs found during development. Same flow as feature. |
| `chore/{ticket}-{slug}` | Short-lived | Tooling, CI, refactoring, dependencies. Same flow. |
| `hotfix/{ticket}-{slug}` | Short-lived | Production bugs. Branched from `main`, PR to `main`, then merge to `develop`. |

## Flow

```mermaid
gitGraph
    commit id: "v1.0.0" tag: "v1.0.0"
    branch develop
    commit
    branch feature/42-add-oauth
    commit
    commit
    checkout develop
    merge feature/42-add-oauth
    branch hotfix/15-fix-crash
    commit
    checkout main
    merge hotfix/15-fix-crash id: "v1.0.1" tag: "v1.0.1"
    checkout develop
    merge hotfix/15-fix-crash
    commit
    checkout main
    merge develop id: "v1.1.0" tag: "v1.1.0"
```

## Rules

| Rule | Detail |
|---|---|
| **PR required** | No direct commits to `main` or `develop`. |
| **Review** | 1 approval required before merge. |
| **Merge strategy** | Merge commit into `main` (preserves individual commits). Squash merge into `develop` optional. |
| **Cleanup** | Delete source branch after merge. |
| **Tags** | On `main` only. SemVer: `v{major}.{minor}.{patch}`. |
| **Hotfix merge-back** | After `hotfix/*` PR to `main`, merge `main` into `develop` to keep them in sync. |
| **Release** | When `develop` is stable, open PR `develop → main`. Merge commit + SemVer tag. |
