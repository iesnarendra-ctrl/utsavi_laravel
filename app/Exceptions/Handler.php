<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        // 2026-12-04: admin "Redirections" module. Only used when a page is not found, so live pages are never affected.
        $this->renderable(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, $request) {
            try {
                if (!in_array($request->method(), ['GET', 'HEAD']) || !\Illuminate\Support\Facades\Schema::hasTable('redirections')) {
                    return null;
                }
                $path = strtolower(trim(rawurldecode($request->getPathInfo()), '/'));
                foreach (\App\Models\Redirection::where('status', 1)->orderBy('id', 'DESC')->get() as $r) {
                    $old = (string) (parse_url(trim($r->old_url), PHP_URL_PATH) ?? '');
                    if ($old === '' || strtolower(trim(rawurldecode($old), '/')) !== $path) {
                        continue;
                    }
                    $to = trim((string) $r->new_url);
                    if ($to === '') {
                        return null;
                    }
                    $to = preg_match('#^https?://#i', $to) ? $to : url('/' . ltrim($to, '/'));
                    if (rtrim($to, '/') === rtrim($request->url(), '/')) {
                        return null;
                    }
                    return redirect()->to($to, 301);
                }
            } catch (\Throwable $x) {
                report($x);
            }
            return null;
        });
        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
