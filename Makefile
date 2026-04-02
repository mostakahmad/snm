# SNM — Docker helpers (requires Docker Compose v2)
.PHONY: help up down build logs shell install migrate seed assets dev test wait-app

help:
	@echo "Targets:"
	@echo "  make up        - Start nginx, PHP-FPM, MySQL, queue worker"
	@echo "  make down      - Stop containers"
	@echo "  make build     - Build PHP image"
	@echo "  make install   - Wait for app, key, migrate, npm build (after up)"
	@echo "  make migrate   - php artisan migrate"
	@echo "  make seed      - php artisan db:seed"
	@echo "  make assets    - npm ci && npm run build (Node in disposable container)"
	@echo "  make dev       - Start Vite dev server (profile dev, port 5173)"
	@echo "  make shell     - Bash inside app container"
	@echo "  make logs      - Tail app + nginx + queue logs"

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build

logs:
	docker compose logs -f app nginx queue

shell:
	docker compose exec app bash

wait-app:
	@echo "Waiting for PHP app (Composer + vendor)..."
	@until docker compose exec -T app test -f /var/www/html/vendor/autoload.php 2>/dev/null; do sleep 2; done

install: up wait-app
	docker compose exec app php artisan key:generate
	docker compose exec app php artisan migrate --force
	$(MAKE) assets

migrate:
	docker compose exec app php artisan migrate --force

seed:
	docker compose exec app php artisan db:seed

assets:
	docker run --rm -v "$$(pwd):/var/www/html" -w /var/www/html node:22-bookworm-slim sh -c "npm ci && npm run build"

dev:
	docker compose --profile dev up -d vite

test:
	docker compose exec app php artisan test
