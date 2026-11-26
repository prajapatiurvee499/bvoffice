<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Only the platform admin (Super Admin without a company) may pass. */
class PlatformAdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isPlatformAdmin(), 403, 'Platform administrator access required.');
        return $next($request);
    }
}
