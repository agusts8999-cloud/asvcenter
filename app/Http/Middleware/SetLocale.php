<?php

namespace App\Http\Middleware;

use App\Services\SettingsService;
use App\Support\SettingKeys;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $available = config('app.available_locales', ['id', 'en']);

        $default = config('app.locale');
        try {
            if (Schema::hasTable('settings')) {
                $fromDb = app(SettingsService::class)->get(SettingKeys::LOCALE_DEFAULT);
                if (is_string($fromDb) && $fromDb !== '' && in_array($fromDb, $available, true)) {
                    $default = $fromDb;
                }
            }
        } catch (\Throwable) {
            // keep config default
        }

        $locale = session('locale', $default);

        if (! in_array($locale, $available, true)) {
            $locale = $default;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
