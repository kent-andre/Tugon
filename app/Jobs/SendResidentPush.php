<?php

namespace App\Jobs;

use App\Models\PushSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/**
 * Phone notification to every device a resident turned notifications on for
 * (Settings > Notifications). Queued so the admin's save is not slowed down.
 * Phones that unsubscribed or expired are removed.
 */
class SendResidentPush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 60;

    public function __construct(
        public int $residentId,
        public string $title,
        public string $body,
        public string $url,
        public string $tag,
    ) {}

    /** Queues the notification only when push is set up and the resident has a subscribed phone. */
    public static function toResident(?int $residentId, string $title, string $body, string $url, string $tag): void
    {
        try {
            if ($residentId === null || ! config('services.webpush.public_key')
                || ! PushSubscription::where('resident_id', $residentId)->exists()) {
                return;
            }
        } catch (\Throwable $e) {
            report($e); // the push_subscriptions table may not be migrated yet

            return;
        }

        self::dispatch($residentId, $title, $body, $url, $tag);
    }

    public function handle(WebPush $webPush): void
    {
        $payload = json_encode([
            'title' => $this->title,
            'body' => $this->body,
            'url' => $this->url,
            'tag' => $this->tag,
        ]);

        foreach (PushSubscription::where('resident_id', $this->residentId)->get() as $device) {
            $webPush->queueNotification(new Subscription($device->endpoint, $device->public_key, $device->auth_token, 'aes128gcm'), $payload);
        }

        foreach ($webPush->flush() as $report) {
            if ($report->isSubscriptionExpired()) {
                PushSubscription::where('endpoint', $report->getEndpoint())->delete();
            }
        }
    }
}
