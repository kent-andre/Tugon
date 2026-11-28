<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => EnsureRole::class]);

        // Language picked on the public site (English / Filipino / Bisaya)
        $middleware->web(append: [SetLocale::class]);

        // Trust the Cloudflare Tunnel in front of the app.
        // This lets Laravel see the real https address, so links,
        // styles and redirects use the tunnel link instead of http.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Log Out after the session already expired: the CSRF token is stale, but the
        // person is logged out anyway, so send them to the login page instead of a 419 error.
        // Laravel turns TokenMismatchException into a 419 HttpException before render
        // callbacks run, so the callback has to match the 419 and not the original exception.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }
            if ($request->is('logout')) {
                return redirect()->route('login')->with('status', __('You have logged out successfully.'));
            }
            if ($request->is('admin/logout')) {
                return redirect('/admin-login')->with('status', __('You have logged out successfully.'));
            }
        });
    })->create();
