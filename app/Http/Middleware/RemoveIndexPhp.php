<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RemoveIndexPhp
{
    public function handle(Request $request, Closure $next): Response
    {
        $uri = $request->server('REQUEST_URI', '/');

        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        if (preg_match('#^/index\.php(?:/|$)#i', $path)) {
            $newPath = substr($path, strlen('/index.php'));

            if ($newPath === '') {
                $newPath = '/';
            }

            $query = parse_url($uri, PHP_URL_QUERY);

            $url = $request->getSchemeAndHttpHost() . $newPath;

            if ($query !== null && $query !== '') {
                $url .= '?' . $query;
            }

                        return redirect()->away($url, 301);
        }

        return $next($request);
    }
}
