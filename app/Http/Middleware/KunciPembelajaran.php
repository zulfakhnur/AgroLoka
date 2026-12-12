<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KunciPembelajaran
{
    public function handle(Request $request, Closure $next, string $jenis = null): Response
    {
        return $next($request);
    }
}
