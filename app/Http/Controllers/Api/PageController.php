<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cms;
use App\Models\Contant;
use Illuminate\Http\JsonResponse;

/**
 * CMS pages (/page/{slug}) for Next.js. Same data as AboutController@aboutus with
 * frontend/about-us.blade.php and the CMS part of metanames.blade.php.
 */
class PageController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/page-slugs: slugs of all CMS pages (pages Next.js builds ahead of time). */
    public function slugs(): JsonResponse
    {
        return response()->json(
            Cms::whereNotNull('slug_url')->where('slug_url', '!=', '')
                ->orderBy('sort_order', 'ASC')->pluck('slug_url')->values()
        );
    }

    /** GET /api/page/{slug} */
    public function show(string $slug): JsonResponse
    {
        // 2026-12-08: inactive pages are 404 (Laravel still showed them to anyone with the link).
        $info = Cms::where('slug_url', $slug)->where('status', 1)->first();
        if (is_null($info)) {
            return response()->json(['message' => 'Not found'], 404);
        }

        // The About Us page also shows Mission, Vision, About Owner and Why Choose (Contant titles 8, 9, 12, 6).
        $about = null;
        if ($info->slug_url === 'about-us') {
            $mission = Contant::where('title', 8)->first();
            $vision = Contant::where('title', 9)->first();
            $owner = Contant::where('title', 12)->first();
            $whywood = Contant::where('title', 6)->first();
            $about = [
                'mission_html' => (string) ($mission->description ?? ''),
                'vision_html'  => (string) ($vision->description ?? ''),
                'owner_html'   => (string) ($owner->description ?? ''),
                'owner_image'  => $owner ? $this->image('contant_images', $owner->image, $owner->alt_tag ?: 'About Owner') : null,
                'why_html'     => (string) ($whywood->description ?? ''),
            ];
        }

        $image = $this->image('cms_images', $info->image, $info->alt_tag ?: $info->title);

        return response()->json([
            'title'            => (string) $info->title,
            'slug'             => $info->slug_url,
            'description_html' => (string) $info->description,
            'about'            => $about,
            // metanames.blade.php: the CMS copy of "Order With Uthsavi" points to the main /order-with-uthsavi page.
            'canonical_path'   => $info->slug_url === 'order-with-uthsavi' ? '/order-with-uthsavi' : '/page/' . $info->slug_url,
            'seo'              => $this->seoFields($info) + ['og_image' => $image['url'] ?? null],
        ]);
    }
}
