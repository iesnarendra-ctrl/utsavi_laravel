<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Redirection;
use Illuminate\Http\JsonResponse;

/**
 * Active redirects from /utpanel/redirection, for the Next.js proxy.
 * Same matching rules as the 404 handler in app/Exceptions/Handler.php:
 * the old URL's path, URL-decoded, lowercased, without leading/trailing slashes; newest rule wins.
 */
class RedirectController extends Controller
{
    public function index(): JsonResponse
    {
        $list = [];
        foreach (Redirection::where('status', 1)->orderBy('id', 'DESC')->get(['old_url', 'new_url']) as $r) {
            $from = (string) (parse_url(trim((string) $r->old_url), PHP_URL_PATH) ?? '');
            $from = strtolower(trim(rawurldecode($from), '/'));
            $to = trim((string) $r->new_url);
            if ($from === '' || $to === '' || isset($list[$from])) {
                continue;
            }
            // Internal targets stay relative, so they point at the Next.js site and not at this API's domain.
            $list[$from] = preg_match('#^https?://#i', $to) ? $to : '/' . ltrim($to, '/');
        }

        $out = [];
        foreach ($list as $from => $to) {
            $out[] = ['from' => $from, 'to' => $to];
        }

        return response()->json($out);
    }
}
