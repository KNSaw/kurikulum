<?php

namespace App\Providers;

use App\Models\CustomPersonalAccessToken;
use App\Models\TrLessonPlan;
use App\Observers\LessonPlanObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Daftarkan custom token model agar Sanctum
        // bisa resolve tokenable_id sebagai string (NIP_KARYAWAN)
        Sanctum::usePersonalAccessTokenModel(CustomPersonalAccessToken::class);

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            $identifier = strtolower((string) ($request->input('email') ?: $request->input('nisn') ?: 'guest'));

            return Limit::perMinute(5)
                ->by($identifier . '|' . $request->ip())
                ->response(function () {
                    return response()->json([
                        'message' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.',
                    ], 429);
                });
        });

        TrLessonPlan::observe(LessonPlanObserver::class);
    }
}