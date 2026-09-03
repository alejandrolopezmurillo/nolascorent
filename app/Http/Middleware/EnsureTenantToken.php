<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token');
        if (! $token || ! Tenant::findByAccessKey($token)) {
            abort(404, 'Invalid tenant portal link.');
        }

        return $next($request);
    }
}
