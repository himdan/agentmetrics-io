# 08 — Deployment

## Docker Compose services

| Service | Image/Dockerfile | Port(s) | Command |
|---|---|---|---|
| `nginx` | nginx:alpine | 443, 80 | `docker/nginx/entrypoint.sh` |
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
└── nginx/
    ├── default.conf         # server block with 4 location proxies
    ├── entrypoint.sh        # SSL cert generation + nginx launch
    └── ssl/
        ├── cert.pem         # generated
        └── key.pem          # generated
```

### default.conf layout

- `listen 443 ssl http2`
- `server_name agentmetrics.loc`
- `location /` → `proxy_pass http://angular:4200`
- `location /api/` → `proxy_pass http://php:9000` + `rewrite ^/api(/.*)$ $1 break`
- `location /auth/` → `proxy_pass http://keycloak:8080`
- `location /broker/` → `proxy_pass http://rabbitmq:15672` + `rewrite ^/broker(/.*)$ $1 break`
- `server { listen 80; return 301 https://$host$request_uri; }`

## Volume mounts

| Container | Host path | Container path | Purpose |
|---|---|---|---|
| `php` | `./app` | `/var/www/app` | Symfony source + live reload |
| `worker` | `./app` | `/var/www/app` | Symfony source |
| `scheduler` | `./app` | `/var/www/app` | Symfony source |
| `angular` | `./front` | `/var/www/front` | SPA source + live reload |
| `nginx` | `./app/public` | `/var/www/app/public:ro` | Production static files |
| `nginx` | `./front/dist` | `/var/www/front/dist:ro` | Angular build output |
| `postgres` | `postgres_data` | `/var/lib/postgresql/data` | Persistent DB volume |

## SSL certificate generation (entrypoint)

```bash
#!/bin/sh
# docker/nginx/entrypoint.sh

mkdir -p /etc/nginx/ssl
if [ ! -f /etc/nginx/ssl/cert.pem ]; then
  openssl req -x509 -nodes -days 365 \
    -subj "/CN=agentmetrics.loc/O=agentmetrics/C=US" \
    -newkey rsa:2048 \
    -keyout /etc/nginx/ssl/key.pem \
    -out /etc/nginx/ssl/cert.pem
fi
nginx -g 'daemon off;'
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
GET /api/health → { status: "ok", services: { db: "connected", rmq: "connected" } }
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
