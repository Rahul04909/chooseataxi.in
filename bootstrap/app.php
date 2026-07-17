<?php

use App\Http\Middleware\CheckStatus;
use App\Http\Middleware\Cors;
use App\Http\Middleware\ForceJsonResponse;
use App\Jobs\BookingCompleteJob;
use App\Jobs\BookingNotificationJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Stringable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        using: function () {
            Route::domain('api.chooseataxi.in')
                ->middleware('api')->group(base_path('routes/api.php'));
            Route::domain('admin.chooseataxi.in')
                ->middleware('web')->group(base_path('routes/admin.php'));
            Route::middleware('web')->group(base_path('routes/web.php'));

        },
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->group('api', [
            \App\Http\Middleware\ForceJsonResponse::class,
            \App\Http\Middleware\Cors::class,
        ]);

        $middleware->alias([
            'check.status' => CheckStatus::class,
            'cors' => Cors::class,
            'json.response' => ForceJsonResponse::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {

        $schedule->command('sitemap:generate')->daily();

        // $schedule->job(new BookingNotificationJob())
        //     ->everyFiveMinutes();
    
        $schedule->job(new BookingCompleteJob())
            ->daily()
            ->onSuccess(function (Stringable $output) {
                \Log::channel('booking-complete')->info('Success');
            })
            ->onFailure(function (Stringable $output) {
                \Log::channel('booking-complete')->error('Failed');
            });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();