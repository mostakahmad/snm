# Setup Instructions (Phase 1)

## 1. Prerequisites

- **PHP**: 8.3+
- **Composer**: latest stable
- **Node.js**: 18+ (works with newer too)
- **Database**: **MySQL 8+** (or MariaDB 10.6+)
- **PHP extensions** (minimum):
  - `pdo_mysql` (required)
  - `mbstring`, `openssl`, `tokenizer`, `ctype`, `json`
  - `intl` (recommended)

## 2. Environment config

Copy `.env.example` to `.env` and configure:

- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=snm`
- `DB_USERNAME=...`
- `DB_PASSWORD=...`

## 3. Install dependencies

```bash
composer install
php artisan key:generate
```

### Node dependencies note (important on some filesystems)

If your project directory is on a filesystem that **does not support symlinks** (common on some removable drives), install Node dependencies without bin symlinks:

```bash
npm install --no-bin-links
npm run build
```

This repository’s `package.json` already runs Vite via `node ./node_modules/...` so it works without `.bin` links.

## 4. Database

Create the database, then run:

```bash
php artisan migrate
php artisan db:seed
```

Default seeded user:

- Email: `test@example.com`
- Password: depends on factory defaults (change in seeder for production)
- Role: `super_admin`

## 5. Run the app

```bash
php artisan serve
```

Then open `APP_URL` and log in.

