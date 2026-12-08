<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceWwwHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        // 2026-12-07: local development (php artisan serve / Next.js calling the API) must not be sent to the live site.
        if (in_array($request->getHost(), ['localhost', '127.0.0.1'], true)) {
            return $next($request);
        }

        if (
            $request->getHost() === 'uthsavi.com' ||
            ! $request->isSecure()
        ) {
            return redirect()->to(
                'https://www.uthsavi.com' . $request->getRequestUri(),
                301
            );
        }

        return $next($request);
    }
}