<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanGuru
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isGuru(), 403, 'Anda tidak memiliki akses sebagai guru.');

        return $next($request);
    }
}