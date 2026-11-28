<?php

namespace App\Providers;

use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Support\ServiceProvider;
use Minishlink\WebPush\WebPush;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Phone notifications (App\Jobs\SendResidentPush), signed with the VAPID keys in .env
        $this->app->bind(WebPush::class, fn () => new WebPush(['VAPID' => [
            'subject' => config('services.webpush.subject'),
            'publicKey' => config('services.webpush.public_key'),
            'privateKey' => config('services.webpush.private_key'),
        ]]));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // `php artisan serve` starts PHP with only a short list of environment variables.
        // On Windows that list drops TEMP/TMP, so PHP cannot save uploaded files and every
        // photo upload (valid ID, concern evidence) fails. Pass them through.
        ServeCommand::$passthroughVariables = array_merge(ServeCommand::$passthroughVariables, ['TEMP', 'TMP', 'TMPDIR']);
    }
}
