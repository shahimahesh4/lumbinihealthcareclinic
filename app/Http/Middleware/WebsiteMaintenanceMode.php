<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class WebsiteMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        // Keep the Filament panel available so administrators can turn the mode off.
        if ($request->is('stnapanel') || $request->is('stnapanel/*') || ! Schema::hasTable('site_settings')) {
            return $next($request);
        }

        $settings = SiteSetting::query()->first();

        if ($settings?->maintenance_enabled) {
            return response()->view('maintenance', compact('settings'), 503);
        }

        return $next($request);
    }
}
