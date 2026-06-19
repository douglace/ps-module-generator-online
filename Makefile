# =============================================================================
# PS Module Generator - Makefile
# =============================================================================
# Usage:
#   make         # Start everything (Traefik + app)
#   make stop    # Stop app containers
#   make restart # Restart app containers
#   make logs    # Follow all logs
#   make shell   # Shell into PHP container
# =============================================================================

.PHONY: up stop restart build logs shell queue-restart fresh down nuke

COMPOSE = docker compose -f docker-compose.yml -f docker-compose.traefik.yml
TRAEFIK_DIR = $(HOME)/docker/traefik
PRESTASHOP_DIR = $(HOME)/docker/prestashop

# Default target: start everything
up:
	@echo "Starting Traefik..."
	@cd $(TRAEFIK_DIR) && docker compose up -d
	@echo "Starting PS Module Generator..."
	$(COMPOSE) up -d --build
	@echo ""
	@echo "Ready: https://ps-generator.local"

# Stop app containers only (Traefik stays running)
stop:
	$(COMPOSE) stop

# Restart app containers
restart:
	$(COMPOSE) restart

# Rebuild and restart
build:
	$(COMPOSE) up -d --build

# Follow logs
logs:
	$(COMPOSE) logs -f

# Follow specific service logs
logs-app:
	$(COMPOSE) logs -f app

logs-vite:
	$(COMPOSE) logs -f vite

logs-nginx:
	$(COMPOSE) logs -f nginx

logs-queue:
	$(COMPOSE) logs -f queue

# Shell into PHP container
shell:
	$(COMPOSE) exec app bash

# Run artisan commands
artisan:
	$(COMPOSE) exec app php artisan $(filter-out $@,$(MAKECMDGOALS))

# Run migrations
migrate:
	$(COMPOSE) exec app php artisan migrate

# Restart queue worker
queue-restart:
	$(COMPOSE) restart queue

# Fresh install (rebuild + fresh DB)
fresh:
	$(COMPOSE) down -v
	@cd $(TRAEFIK_DIR) && docker compose up -d
	$(COMPOSE) up -d --build
	@echo ""
	@echo "Ready: https://ps-generator.local"

# Stop and remove containers (keep volumes)
down:
	$(COMPOSE) down

# Stop and remove everything including volumes
nuke:
	$(COMPOSE) down -v

# Container status
ps:
	$(COMPOSE) ps

# Catch-all for artisan arguments
%:
	@:
