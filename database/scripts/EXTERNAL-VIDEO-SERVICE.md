# External Video-Processing Service Integration

The current queue system processes videos **in-process** using FFmpeg on the same server. If you want to offload video processing to an external service (e.g., AWS Elemental MediaConvert, Mux, Cloudinary), follow this guide.

## Architecture overview

```
[User uploads video] → [ProcessVideo job dispatched to 'videos' queue]
                              │
                    ┌─────────┴──────────┐
                    ▼                    ▼
          (current) In-process      (future) External service
          FFmpeg processing         API call → webhook callback
```

## To switch to an external service

1. **Create a new job handler** (e.g., `SendVideoToExternalService`) that dispatches the video to the external API.
2. **Update ProcessVideo** to conditionally dispatch to the external service instead of processing locally.
3. **Handle the webhook callback** — create a route/controller that receives the completion notification and updates the video status.

## Webhook endpoint

Add a route in `routes/api.php`:

```php
Route::post('/webhooks/video-processing', [VideoProcessingWebhookController::class, 'handle'])
    ->name('webhooks.video-processing');
```

> Protect this route with a secret token from the external service.

## Jobs table considerations

The `jobs` table can continue to hold `ProcessVideo` jobs. The external service flow would be:

1. `ProcessVideo::dispatch($videoId)` — dispatched to `videos` queue.
2. Worker picks up the job, sends the video to the external service.
3. External service processes the video and calls the webhook.
4. Webhook updates the video status in the database.

No changes to the queue infrastructure are needed.
