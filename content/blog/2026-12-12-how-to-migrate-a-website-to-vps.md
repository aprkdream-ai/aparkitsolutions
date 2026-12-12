---
title: How to Migrate a Website to a VPS Safely
description: Move a website from shared hosting to a VPS in clear steps: inventory, test copy, DNS timing, final database sync, email records, and checks afterwards.
date: 2026-12-12
author: apark-team
category: Servers & Cloud
tags: migration, vps, dns
services: server-migration, vps-server-setup, server-maintenance
---

A good migration is mostly preparation. The moment when visitors move to the new server should be the least interesting part.

## Make an inventory

List everything the current hosting does, not only the website:

- Sites, subdomains, and redirects
- Databases and their sizes
- Scheduled jobs
- Mailboxes and forwarding
- SSL certificates
- Outside services that call your site, such as payment webhooks
- The PHP version and extensions in use

Items missed here become the problems you find a week later.

## Build and test a copy

Set up the VPS, copy the files and database, and open the site through your computer's hosts file or a temporary address. Test forms, login, search, uploads, and checkout. Keep the copy away from search engines, and make sure it cannot email real customers.

## Lower the DNS lifetime

A day or two before the move, reduce the TTL on the records you will change to around 300 seconds. Visitors will then follow the change sooner.

## Protect your email

Email breaks more migrations than websites do. If your mailboxes are staying where they are, change only the website's A and AAAA records. Leave MX, SPF, DKIM, and DMARC as they are, unless the new server will also send mail.

## Cut over

1. Choose a quiet hour and tell your team.
2. Put the old site in maintenance mode if it stores data.
3. Copy the database and changed files one last time.
4. Change DNS.
5. Confirm SSL, then open the new site to visitors.

Maintenance mode matters. Without it, an order placed on the old server during the change can be lost.

## Afterwards

Watch the error logs, submit every form, and check scheduled jobs the next morning. Keep the old hosting for at least two weeks, and take a final backup before cancelling it.

## Need a second opinion?

Read about our [server migration](/server-migration) work, or [tell us about your situation](/server-enquiry) and we will suggest a practical next step.
