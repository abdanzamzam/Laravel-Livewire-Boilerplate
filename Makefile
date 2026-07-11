#!/usr/bin/env sh

# ═══════════════════════════════════════════════════════════════
# Makefile — Laravel + Livewire 4 Boilerplate
# Usage: make [command]
# ═══════════════════════════════════════════════════════════════

.PHONY: help install dev build test lint clean prod-up prod-down

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | \
		awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

# ── Docker ────────────────────────────────────────────────────

install: ## Install project from scratch
	docker compose build
	docker compose up -d postgres redis mailpit
	@sleep 3
	docker compose run --rm app composer install
	docker compose run --rm app cp .env.example .env || true
	docker compose run --rm app php artisan key:generate
	docker compose run --rm app php artisan storage:link
	docker compose run --rm app php artisan migrate --seed
	docker compose run --rm node npm install
	docker compose run --rm node npm run build
	@echo "✅ Installed! Run 'make dev' to start."

dev: ## Start development environment
	docker compose up -d
	@echo "🌐 App: http://localhost"
	@echo "📬 Mailpit: http://localhost:8025"
	@echo "🗄️  Adminer: http://localhost:8080"

down: ## Stop all containers
	docker compose down

prod-up: ## Production build
	cp .env.production .env || true
	docker compose run --rm app php artisan optimize
	docker compose run --rm node npm ci --production
	docker compose run --rm node npm run build
	docker compose up -d nginx app worker scheduler

prod-down: ## Stop production
	docker compose down

# ── Development ───────────────────────────────────────────────

build: ## Build assets
	docker compose run --rm node npm run build

dev-assets: ## Watch assets (Vite hot reload)
	docker compose up -d node

# ── Artisan ───────────────────────────────────────────────────

artisan: ## Run artisan command: make artisan cmd="route:list"
	docker compose run --rm app php artisan $(cmd)

migrate: ## Run database migrations
	docker compose run --rm app php artisan migrate

seed: ## Seed database
	docker compose run --rm app php artisan db:seed

tinker: ## Open Laravel tinker
	docker compose run --rm app php artisan tinker

# ── Testing ───────────────────────────────────────────────────

test: ## Run tests
	docker compose run --rm app php artisan test

test-coverage: ## Run tests with coverage
	docker compose run --rm app php artisan test --coverage

pint: ## Run Laravel Pint (code style fix)
	docker compose run --rm app ./vendor/bin/pint

# ── Composer ──────────────────────────────────────────────────

composer: ## Run composer: make composer cmd="require spatie/laravel-medialibrary"
	docker compose run --rm app composer $(cmd)

# ── Node ──────────────────────────────────────────────────────

npm: ## Run npm: make npm cmd="install vue"
	docker compose run --rm node npm $(cmd)

# ── Cleanup ───────────────────────────────────────────────────

clean: ## Remove all generated files
	docker compose down -v
	rm -rf vendor node_modules
	rm -f .env
	@echo "✅ Cleaned. Run 'make install' to start fresh."

# ── Queue ─────────────────────────────────────────────────────

horizon: ## Open Horizon dashboard
	@echo "🔗 http://localhost/horizon"

queue: ## Run queue worker manually
	docker compose run --rm app php artisan queue:work --queue=high,default
