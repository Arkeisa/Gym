# Managed-Hosting Provider Queue Deployment

This document describes how to configure the queue worker on managed hosting platforms (Forge, Vapor, Ploi, RunCloud, etc.).

## Laravel Forge

1. Go to your server → **Queue Workers** → **Add Worker**.
2. Connection: `database`
3. Queue: `videos,default`
4. Timeout: `3600`
5. Tries: `3`
6. Sleep: `3`
7. Max jobs per process: `100`
8. Max time: `3600`
9. PHP version: select your project's PHP version.
10. Click **Create Worker**.

Forge will create a Supervisor config automatically.

## Laravel Vapor (serverless)

Vapor does NOT support the `database` queue driver. Migrate to the `sqs` queue driver if deploying to Vapor.

## Ploi

1. Go to **Server** → **Queue Management** → **Add Queue Worker**.
2. Driver: `database`
3. Queue: `videos,default`
4. Timeout: `3600`
5. Tries: `3`
6. Sleep: `3`
7. Click **Create**.

## RunCloud

1. Go to **Web Application** → **Queue** → **Add Queue Job**.
2. Queue Connection: `database`
3. Queue Name: `videos,default`
4. Timeout: `3600`
5. Tries: `3`
6. Click **Save**.

## Shared hosting (no queue worker support)

See `README-SHARED-HOSTING.md` in this directory.
