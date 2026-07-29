# Shared-Hosting Queue Worker Setup

Shared hosting typically does NOT allow persistent processes (no Supervisor, no systemd, no Windows Scheduled Task). The only option is a **cron-based approach** that relies on Laravel's scheduler.

## How it works

1. The server's crontab runs `php artisan schedule:run` every minute.
2. Laravel's scheduler launches the queue worker via `queue:work --once`.
3. The worker picks up **one job** and exits, avoiding memory leaks.

## Required crontab entry

Add this line to your hosting control panel's crontab (usually cPanel → Cron Jobs or similar):

```
* * * * * /usr/local/bin/php /home/username/public_html/artisan schedule:run >> /dev/null 2>&1
```

> Adjust the PHP path and project path to match your hosting environment.

## Enable the cron-based worker

The scheduler command `queue:work-once` will be registered automatically when you run `schedule:run`, but it runs **only if** `QUEUE_WORKER_CRON=true` is set in your `.env`:

```dotenv
QUEUE_WORKER_CRON=true
QUEUE_WORKER_TIMEOUT=3600
QUEUE_WORKER_TRIES=3
QUEUE_WORKER_SLEEP=3
```

## Limitations

- Throughput is limited (one job per minute). This is **intentional** — shared hosting is not designed for video processing.
- If you need higher throughput, upgrade to a VPS or dedicated server and use Supervisor (see `database/scripts/supervisor-queue-worker.conf`).

## What the scheduler does each minute

When `QUEUE_WORKER_CRON=true` and `schedule:run` fires:

1. It runs `php artisan queue:work --once --queue=videos,default --timeout=3600 --tries=3 --sleep=3`.
2. If there is a job on the `videos` queue, it processes it and exits.
3. If there are no jobs, it exits immediately.
4. All output is logged to `storage/logs/queue-worker.log`.

This is a **fallback** for environments where Supervisor/systemd is not available.
