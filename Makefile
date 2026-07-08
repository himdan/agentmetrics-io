DOCKER_COMPOSE = docker compose
PHP_EXEC = $(DOCKER_COMPOSE) exec php
WORKER_EXEC = $(DOCKER_COMPOSE) exec worker
ANGULAR_EXEC = $(DOCKER_COMPOSE) exec angular

.PHONY: help up down build build-php build-angular install install-php install-js \
        migrate diff console shell php-shell worker-shell angular-shell \
        lint lint-fix test cc logs

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | \
		awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

up: ## Start all services
	$(DOCKER_COMPOSE) up -d

down: ## Stop all services
	$(DOCKER_COMPOSE) down

build: ## Build all Docker images
	$(DOCKER_COMPOSE) build

build-php: ## Build PHP Docker image only
	$(DOCKER_COMPOSE) build php

build-angular: ## Build Angular Docker image only
	$(DOCKER_COMPOSE) build angular

install: install-php install-js ## Install all dependencies

install-php: ## Install PHP dependencies (composer)
	$(DOCKER_COMPOSE) run --rm --no-deps php composer install

install-js: ## Install JS dependencies (npm ci)
	$(ANGULAR_EXEC) npm ci

migrate: ## Run Doctrine migrations
	$(PHP_EXEC) php bin/console doctrine:migrations:migrate --no-interaction

diff: ## Generate Doctrine migration diff
	$(PHP_EXEC) php bin/console doctrine:migrations:diff

console: ## Symfony console (usage: make console CMD="debug:router")
	$(PHP_EXEC) php bin/console $(CMD)

shell: php-shell ## Open shell in PHP container (alias)

php-shell: ## Open shell in PHP container
	$(PHP_EXEC) sh

worker-shell: ## Open shell in worker container
	$(WORKER_EXEC) sh

angular-shell: ## Open shell in Angular container
	$(ANGULAR_EXEC) sh

lint: ## Run PHP-CS-Fixer dry-run
	$(PHP_EXEC) php vendor/bin/php-cs-fixer fix --dry-run --diff

lint-fix: ## Run PHP-CS-Fixer and fix
	$(PHP_EXEC) php vendor/bin/php-cs-fixer fix

test: ## Run PHPUnit tests
	$(PHP_EXEC) php vendor/bin/phpunit

cc: ## Clear Symfony cache
	$(PHP_EXEC) php bin/console cache:clear

logs: ## Tail logs from all services
	$(DOCKER_COMPOSE) logs -f

ps: ## show all containers
	docker ps --format 'table {{.Names}}\t\t{{.Status}}'

logs-nginx: ## Tail logs from all services
	$(DOCKER_COMPOSE) logs -f nginx

refresh:
	$(DOCKER_COMPOSE) restart nginx

logs-auth:
	$(DOCKER_COMPOSE) logs -f keycloak

logs-front:
	$(DOCKER_COMPOSE) logs -f angular

logs-php:
	$(DOCKER_COMPOSE) exec php sh -c "tail -f /var/www/app/var/log/dev.log"

logs-worker:
	$(DOCKER_COMPOSE) logs -f worker

shell-front:
	$(DOCKER_COMPOSE) exec -u root angular sh -l

refresh-front:
	$(DOCKER_COMPOSE) restart angular

php-cc:
	$(DOCKER_COMPOSE) exec -u 1000 php php bin/console c:c 