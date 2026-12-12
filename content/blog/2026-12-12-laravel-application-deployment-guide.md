---
title: Laravel Application Deployment Guide for Production
description: A practical Laravel deployment checklist: document root, environment file, caches, migrations, queue workers, scheduler, permissions, and rollback.
date: 2026-12-12
author: apark-team
category: Servers & Cloud
tags: laravel, deployment, php
services: laravel-deployment, devops-services, vps-server-setup
---

A Laravel application that works locally can still fail in production for a handful of predictable reasons. This is the order we suggest working in.

## 1. Point the web server at `public`

The document root must be the `public` folder. If it is the project folder, your `.env` file and source code may be reachable from a browser.

## 2. Set the environment

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://example.com
```

Debug mode in production can reveal credentials on an error page. Generate `APP_KEY` once and keep it safe: changing it later makes existing encrypted data and sessions unreadable.

## 3. Install and build

```
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

After `config:cache`, calls to `env()` outside the config files return nothing. Read settings through `config()` instead.

## 4. Fix permissions, narrowly

Only `storage` and `bootstrap/cache` need to be writable by the web server. Setting the whole project to 777 hides the real problem and creates a new one.

## 5. Keep workers alive

Run queue workers under Supervisor so they restart after a crash, and run `php artisan queue:restart` on every release. Otherwise workers continue running the old code.

The scheduler needs one cron entry:

```
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

## 6. Plan the way back

Keep each release in its own folder and switch a symbolic link. Rolling back code then takes seconds. Database changes are harder to reverse, so add columns first and remove old ones in a later release.

## 7. Test what matters

Log in, upload a file, trigger an email, run a queued job, and complete a test payment. Then deploy a second time. A process is only reliable once it has worked twice.

## Need a second opinion?

Read about our [Laravel deployment](/laravel-deployment) work, or [tell us about your situation](/server-enquiry) and we will suggest a practical next step.
