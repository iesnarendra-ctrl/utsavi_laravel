<?php

namespace App\Http\Controllers\Api\Concerns;

/** Shared helpers for the Next.js API controllers. */
trait FormatsApi
{
    /** Absolute URL, alt text and real pixel size (so the page can reserve space and avoid layout shift). */
    protected function image(string $dir, ?string $file, ?string $alt): ?array
    {
        $file = trim((string) $file);
        if ($file === '') {
            return null;
        }
        $path = public_path($dir . '/' . $file);
        $size = is_file($path) ? @getimagesize($path) : false;

        return [
            'url'    => asset($dir . '/' . $file),
            'alt'    => (string) $alt,
            'width'  => $size ? $size[0] : null,
            'height' => $size ? $size[1] : null,
        ];
    }

    /** SEO fields stored on a record (title_tag, meta_description, meta_keyword). */
    protected function seoFields($record): array
    {
        return [
            'title'       => trim((string) ($record->title_tag ?? '')),
            'description' => trim((string) ($record->meta_description ?? '')),
            'keywords'    => trim((string) ($record->meta_keyword ?? '')),
        ];
    }

    /**
     * Editor HTML with relative links made absolute (src="images/a.jpg" -> https://laravel-host/images/a.jpg),
     * because the page is shown on the Next.js site, where files uploaded to Laravel do not exist.
     */
    protected function absoluteUrls(string $html): string
    {
        return preg_replace_callback(
            '/\b(src|href)=(["\'])(?!https?:|\/\/|#|mailto:|tel:|data:|javascript:)([^"\']+)\2/i',
            fn ($m) => $m[1] . '=' . $m[2] . asset(ltrim($m[3], '/')) . $m[2],
            $html
        ) ?? $html;
    }
}
