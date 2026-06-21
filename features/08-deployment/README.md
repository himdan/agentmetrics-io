# 08 — Deployment

## Docker Compose services

| Service | Image/Dockerfile | Port(s) | Command |
|---|---|---|---|
| `nginx` | nginx:alpine | 443, 80 | default nginx entrypoint |
| `php` | `docker/phpDockerfile` | 9000 | PHP-FPM |
| `worker` | `docker/phpDockerfile` | — | `messenger:consume async -vv` |
| `scheduler` | `docker/phpDockerfile` | — | `crond -f` |
| `angular` | `docker/angularDockerfile` | 4200 | `ng serve --host 0.0.0.0` |
| `postgres` | postgres:16-alpine | 5432 | Default |
| `keycloak` | quay.io/keycloak/keycloak:25.0 | 8080 | `start-dev --import-realm` |
| `rabbitmq` | rabbitmq:3-management-alpine | 5672, 15672 | Default |

## Nginx config structure

```
docker/
├── phpDockerfile
├── angularDockerfile
├── fpm/
│   └── fpm.conf             # PHP-FPM pool config (listen 0.0.0.0:9000)
└── nginx/
    ├── default.conf         # server blocks with internal backend + 4 location proxies
    ├── ssl.sh               # SSL cert generation (run manually before compose up)
    └── ssl/
        ├── cert.pem         # generated
        └── key.pem          # generated
```

### default.conf layout

- `listen 443 ssl http2`
- `server_name agentmetrics.loc`
- `resolver 127.0.0.11` (Docker DNS for variable-based proxy_pass)
- `location /` → `proxy_pass http://angular:4200`
- `location /backend/` → `proxy_pass http://127.0.0.1:8090` + `rewrite ^/backend(/.*)$ $1 break`
- `location /bundles/` → `proxy_pass http://127.0.0.1:8090`
- `location /auth/` → `proxy_pass http://keycloak:8080` (with WebSocket support)
- `location /broker/` → `proxy_pass http://rabbitmq:15672` + `rewrite ^/broker(/.*)$ $1 break`
- `server { listen 127.0.0.1:8090; }` internal backend that proxies to PHP-FPM (`fastcgi_pass php:9000`) via `index.php`
- `server { listen 80; return 301 https://$host$request_uri; }`

## Volume mounts

| Container | Host path | Container path | Purpose |
|---|---|---|---|
| `php` | `./app` | `/var/www/app` | Symfony source + live reload |
| `worker` | `./app` | `/var/www/app` | Symfony source |
| `scheduler` | `./app` | `/var/www/app` | Symfony source |
| `angular` | `./front` | `/var/www/front` | SPA source + live reload |
| `nginx` | `./app` | `/var/www/app` | Symfony app (for internal backend) |
| `nginx` | `./front/dist` | `/var/www/front/dist:ro` | Angular build output |
| `postgres` | `postgres_data` | `/var/lib/postgresql/data` | Persistent DB volume |

## SSL certificate generation

Generated manually via `ssl.sh` before starting the stack:

```bash
#!/bin/bash
# docker/nginx/ssl.sh

mkdir -p ./docker/nginx/ssl
if [ ! -f ./docker/nginx/ssl/cert.pem ]; then
  openssl req -x509 -nodes -days 365 \
    -subj "/CN=agentmetrics.loc/O=agentmetrics/C=US" \
    -newkey rsa:2048 \
    -keyout ./docker/nginx/ssl/key.pem \
    -out ./docker/nginx/ssl/cert.pem
fi
```

## Environment variables

| Variable | Purpose | Source |
|---|---|---|
| `APP_ENV` | `dev` / `prod` | `app/.env` |
| `APP_SECRET` | Symfony secret + encryption key | `app/.env.local` |
| `DATABASE_URL` | PostgreSQL DSN | `app/.env` |
| `MESSENGER_TRANSPORT_DSN` | RabbitMQ DSN | `app/.env` |
| `KEYCLOAK_URL` | Keycloak base URL | `app/.env` |
| `KEYCLOAK_REALM` | Keycloak realm name | `app/.env` |
| `KEYCLOAK_CLIENT_ID` | API client ID in Keycloak | `app/.env` |
| `GITHUB_CLIENT_ID` | GitHub OAuth App ID | `app/.env.local` |
| `GITHUB_CLIENT_SECRET` | GitHub OAuth secret | `app/.env.local` |

## Startup order

```mermaid
flowchart LR
    Postgres["postgres:16"] --> Keycloak["keycloak"]
    Postgres --> PHP["php-fpm"]
    Postgres --> Worker["worker"]
    RabbitMQ["rabbitmq"] --> PHP
    RabbitMQ --> Worker
    PHP --> Nginx["nginx"]
    Keycloak --> Nginx
    Angular["angular"] --> Nginx
```

## First deploy

```bash
docker compose build
docker compose up -d
docker compose exec php bin/console doctrine:migrations:migrate
docker compose exec php bin/console messenger:setup-transports
```

## Health check

```
GET /backend/health → { status: "ok", services: { db: "connected", rmq: "connected" } }
```

## API Platform package config

```yaml
# app/config/packages/api_platform.yaml
api_platform:
  title: 'Agentmetrics API'
  version: '1.0.0'
  mapping:
    paths:
      - '%kernel.project_dir%/src/Context/Identity/Infrastructure/ApiPlatform/resources.yaml'
      - '%kernel.project_dir%/src/Context/Integration/Infrastructure/ApiPlatform/resources.yaml'
      - '%kernel.project_dir%/src/Context/Ingestion/Infrastructure/ApiPlatform/resources.yaml'
      - '%kernel.project_dir%/src/Context/ProjectManagement/Infrastructure/ApiPlatform/resources.yaml'
```
