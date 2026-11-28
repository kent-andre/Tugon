<?php

namespace App\Jobs;

use App\Support\PhotoCheck\PhotoCheckService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

// Queued from ConcernController, so the resident gets the tracking code right away
// while a queue worker (php artisan queue:work) runs the slow AI check.
class CheckConcernPhoto implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    /** Seconds the worker allows: the AI call can take up to about a minute with its retry. */
    public int $timeout = 120;

    public function __construct(public string $trackingCode) {}

    public function handle(PhotoCheckService $service): void
    {
        $service->run($this->trackingCode);
    }
}
