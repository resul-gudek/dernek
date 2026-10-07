<?php

namespace App\Http\Middleware;

use App\Settings\GeneralSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Panelden açılan bakım modunda ziyaretçilere bakım sayfasını gösterir. Yönetim paneline giriş yapmış kullanıcılar etkilenmez.
 */
class CheckSiteMaintenance
{
    public function __construct(private GeneralSettings $settings) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->settings->maintenance_mode && ! auth('web')->check()) {
            return response()->view('site.maintenance', ['message' => $this->settings->maintenance_message], 503);
        }

        return $next($request);
    }
}
