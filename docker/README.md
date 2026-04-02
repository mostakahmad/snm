# Docker setup

Stack: **Nginx** → **PHP 8.3-FPM** (Composer, extensions for Laravel + Excel/PDF) → **MySQL 8**, plus **queue worker** and optional **Vite** (dev profile).

## Quick start

1. **Environment**

   ```bash
   cp .env.example .env
   ```

   Set at least (or copy from `docker/env.docker.example`):

   - `APP_URL=http://localhost:8080` (or match `APP_PORT` if you change it)
   - `DB_HOST=mysql`
   - `DB_DATABASE=snm`
   - `DB_USERNAME=snm`
   - `DB_PASSWORD=secret` (must match what Compose uses for the MySQL user)
   - `DB_ROOT_PASSWORD=root` (used by Compose for the MySQL container’s root password)

   `docker-compose.yml` forces `DB_CONNECTION=mysql` for the `app` and `queue` services so the app uses MySQL inside the stack even if your local `.env` still mentions SQLite.

2. **Start containers**

   ```bash
   docker compose up -d
   # or: make up
   ```

   The `app` container runs Composer on first boot if `vendor/` is missing, then PHP-FPM. Wait until `app` is healthy (or run `make wait-app`).

3. **App key, migrations, frontend build**

   ```bash
   make install
   ```

   Or manually:

   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --force
   docker run --rm -v "$(pwd):/var/www/html" -w /var/www/html node:22-bookworm-slim sh -c "npm ci && npm run build"
   ```

4. **Open the app**

   Browser: **http://localhost:8080** (override with `APP_PORT` in `.env`).

## Ports

| Variable        | Default | Use                          |
|----------------|---------|------------------------------|
| `APP_PORT`      | 8080    | HTTP (Nginx)                 |
| `APP_DB_PORT`   | 3306    | MySQL on the host            |
| `VITE_PORT`     | 5173    | Vite dev server (dev profile)|

## Useful commands

```bash
docker compose logs -f app nginx    # follow logs
docker compose exec app bash        # shell
docker compose exec app php artisan migrate
make assets                         # production Vite build only
```

### Vite dev server (HMR)

```bash
make dev
# or: docker compose --profile dev up -d vite
```

Then open the app URL; ensure `VITE_*` / `@vite` work with the dev server URL (typically `http://localhost:5173`).

### Queue worker

A `queue` service runs `php artisan queue:work database`. It starts after `app` is healthy and MySQL is ready.

## Makefile targets

Run `make help` for `up`, `down`, `build`, `install`, `migrate`, `seed`, `assets`, `dev`, `shell`, `logs`, `test`.

## Troubleshooting

- **`.env` missing**: Compose requires `.env` for `env_file`. Create it from `.env.example` first.
- **Permission errors on `storage/` or `bootstrap/cache/`**: From the host, `chmod -R ug+rwx storage bootstrap/cache` or fix ownership to match `www-data` inside the container if needed.
- **MySQL connection refused**: Wait for MySQL healthcheck; confirm `DB_HOST=mysql` and credentials match `docker-compose.yml` / `MYSQL_*` variables.
