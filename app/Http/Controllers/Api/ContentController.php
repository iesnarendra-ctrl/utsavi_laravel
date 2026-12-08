<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contant;
use Illuminate\Http\JsonResponse;

/**
 * Text and SEO of fixed content pages (the "contants" table, /utpanel content) for Next.js.
 * Each page reads one row by its "title" number, as in AboutController.
 */
class ContentController extends Controller
{
    use Concerns\FormatsApi;

    /** Page slug => contants.title (AboutController@ContactUs reads title 4). */
    private const PAGES = [
        'contact-us'           => 4,
        'the-artisans-process' => 14, // AboutController@artisansprocess
        // The admin names title 16 "Wholesale & Export" (GeneralHelper::getcontant). AboutController@wholesaleexport
        // read 17 ("Inside the Workshop") by mistake, so the old page showed the workshop's SEO text.
        'wholesale-export'     => 16,
        'our-workshop'         => 17, // "Inside the Workshop" (the old page read 16 by the same mistake)
    ];

    /** GET /api/content/{slug} */
    public function show(string $slug): JsonResponse
    {
        if (!array_key_exists($slug, self::PAGES)) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $contant = Contant::where('title', self::PAGES[$slug])->first();
        $image = $contant ? $this->image('contant_images', $contant->image, $contant->alt_tag) : null;

        return response()->json([
            'description_html' => $this->absoluteUrls((string) ($contant->description ?? '')),
            'image'            => $image,
            'seo'              => $this->seoFields($contant) + ['og_image' => $image['url'] ?? null],
        ]);
    }
}
