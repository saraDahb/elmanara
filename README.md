# مركز المنارة

Laravel 13 application with a PHP-only local toolchain. Phase 1 development and tests use SQLite. No Node.js, npm, Vite, Breeze, or Jetstream is required.

## Requirements

- PHP 8.3+ with `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, `fileinfo`, `intl`, `ctype`, `tokenizer`, `xml`, `curl`, `zip`, and `gd`.
- Composer 2.
- PowerShell on Windows for the documented Tailwind commands.

## Setup

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
```

Set `DB_CONNECTION=sqlite` in `.env`. The default SQLite file is `database/database.sqlite`.

## Build CSS without Node.js

The local executable is intentionally ignored by Git (`tools/`). Download the official Tailwind CSS standalone Windows x64 release v4.3.5 and verify its checksum:

```powershell
New-Item -ItemType Directory -Force tools | Out-Null
Invoke-WebRequest `
  -Uri 'https://github.com/tailwindlabs/tailwindcss/releases/download/v4.3.5/tailwindcss-windows-x64.exe' `
  -OutFile '.\tools\tailwindcss.exe'
$expected = '2803583268c53f4713e89943e211081fddb186c0a4a7d07b5c342c6ae853ec95'
if ((Get-FileHash -Algorithm SHA256 '.\tools\tailwindcss.exe').Hash.ToLowerInvariant() -ne $expected) {
    throw 'Tailwind CLI checksum mismatch.'
}
```

The executable is from the official [Tailwind CSS v4.3.5 GitHub release](https://github.com/tailwindlabs/tailwindcss/releases/tag/v4.3.5). SHA-256: `2803583268c53f4713e89943e211081fddb186c0a4a7d07b5c342c6ae853ec95`.

Build the production stylesheet:

```powershell
.\tools\tailwindcss.exe -i .\resources\css\app.css -o .\public\build\app.css --minify
```

Watch and rebuild during development:

```powershell
.\tools\tailwindcss.exe -i .\resources\css\app.css -o .\public\build\app.css --watch
```

Alpine.js CSP build v3.17.6 is self-hosted at `public/js/alpine-csp.min.js`. Its source is the official `@alpinejs/csp` package tarball at `https://registry.npmjs.org/@alpinejs%2fcsp/-/csp-3.17.6.tgz`, verified with SHA-512 SRI `sha512-QK16UCE0RKyjeq2adGJkXsnDJ86hMensjw93+BybnEgcUz4dMy+e0lhucWjCZpNoKqfiyUBqYHckwVMOCanNuQ==`. No CDN is used. Arabic IBM Plex Sans and Noto Kufi font files and their OFL license texts are in `public/fonts/`.

## Checks

```powershell
composer audit
composer test
vendor\bin\pint.bat --test
vendor\bin\phpstan.bat analyse --no-progress
```

CI runs the same Composer audit, tests, Pint and Larastan checks and builds CSS using the pinned standalone Tailwind release. Re-test migrations and append-only audit behavior on the target MySQL 8 or PostgreSQL engine before Phase 2.
