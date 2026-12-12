<?php

namespace App\Http\Middleware;

use App\Support\Cms;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Admin pages exist only with database content, and are never cached or indexed. */
class AdminArea
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(Cms::enabled(), 404);

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
