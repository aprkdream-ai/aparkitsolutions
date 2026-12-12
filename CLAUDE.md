# APARK IT Solutions — corporate website

Read this first, then `docs/PROJECT_STATUS.md`. Open other docs only for the section you need:
[ARCHITECTURE](docs/ARCHITECTURE.md) · [DEPLOYMENT](docs/DEPLOYMENT.md) · [SEO_CHECKLIST](docs/SEO_CHECKLIST.md)

## Stack (confirmed)
- Laravel 13, PHP ^8.3, server-rendered Blade. File session/cache drivers.
- Content is edited in `/admin` and stored in the database when `CONTENT_DATABASE=true` (MySQL locally and live); read through `Content` and `Cms` as one cached snapshot. Admin fields are declared in `app/Support/AdminSchema.php`. Fixed page texts: `txt('page.key')`, defaults in `content/texts.php`.
- The files are the import source (`php artisan content:import`) and the fallback when the flag is off: `content/*.php` (services, projects, industries, tech, faqs, team, testimonials) and `content/blog/*.md`.
- Company facts, contact details, socials, SEO defaults, and feature flags: `config/site.php`, which reads `.env`.
- Front end is hand-written CSS/JS in `public/assets`. **No Node/Vite.** CSS is minified with `php artisan assets:build`.
- Target: shared hosting (Hostinger/cPanel). Nothing may require a long-running process.
- `composer.json` pins `config.platform.php = 8.3.0` so dependencies (Symfony 7.4) run on the live server's PHP 8.3/8.4. Don't remove it: a local PHP 8.4+ would otherwise pull Symfony 8 (needs 8.4.1) and break production.

## Rules
- Never invent business facts (clients, results, reviews, team, address, phone). Unverified content is marked `'draft' => true`. Drafts are hidden unless `CONTENT_SHOW_DRAFTS=true`, and are always noindexed.
- Empty config values hide their UI (WhatsApp, map, socials, testimonials, team).
- Escape output (`{{ }}`). Only Markdown rendered from `content/blog` uses `{!! !!}`.
- Edit `public/assets/css/app.css` or `admin.css`, then run `php artisan assets:build`. Never hand-edit the `.min.css` files.
- Keep docs short and update `docs/PROJECT_STATUS.md` after each work stage.
- Token economy: use targeted reads (grep, line ranges) and small edits. Don't dump whole files or trees.

## Commands
```sh
php artisan serve                 # local dev at http://127.0.0.1:8000
php artisan test                  # feature tests (tests/Feature)
php artisan assets:build          # minify CSS → public/assets/css/*.min.css
bash scripts/build-release.sh     # production zip in build/ (see docs/DEPLOYMENT.md)
```
