---
title: How to Manage Application Backups You Can Actually Restore
description: How to plan application backups: what to include, how often, where to keep them, how long, and how to test a restore before you need one in an emergency.
date: 2026-12-12
author: apark-team
category: Servers & Cloud
tags: backups, maintenance, recovery
services: server-maintenance, software-maintenance-support, server-management
---

Many businesses have backups. Fewer have restored one. The difference becomes clear on the day it matters.

## Answer two questions first

**How much work can you afford to lose?** If the answer is an hour, a nightly backup is not enough.

**How long can you be offline?** Copying a large database back can take hours. A plan that ignores this is incomplete.

These answers decide the schedule and the budget, so they belong to the business and not only to the technical team.

## Include everything

- The database
- Uploaded files and generated documents
- Environment settings and encryption keys, stored securely
- Web server, cron, and worker configuration
- The code, which should already be in Git

The encryption key is easy to forget. Without it, some restored data may be unreadable.

## Follow the 3-2-1 idea

Keep three copies, on two kinds of storage, with one somewhere else. For a small application that can mean the live data, a provider snapshot, and an encrypted copy in separate object storage. Use different credentials for the last one, so that a compromised server cannot delete its own backups.

## Decide how long to keep them

A common pattern is daily copies for two weeks, weekly for two months, and monthly for a year. Problems are sometimes discovered late, and a single nightly file may already contain the damage. Personal data should not be kept longer than your privacy commitments allow.

## Copy databases correctly

Copying the files of a running database can produce a broken backup. Use the database's own tools, such as `mysqldump --single-transaction` for InnoDB tables or `pg_dump` for PostgreSQL.

## Test the restore

Every few months, restore to a separate server. Log in, open recent records, and note how long it took. Write the steps down so that someone else could follow them.

Finally, set an alert for when a backup does **not** run. Silence is not a sign of success.

## Need a second opinion?

Read about our [server maintenance](/server-maintenance) work, or [tell us about your situation](/server-enquiry) and we will suggest a practical next step.
