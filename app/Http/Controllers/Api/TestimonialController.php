<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contant;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

/** /testimonials for Next.js. Same data as IndexController@testimonials with frontend/testimonials.blade.php. */
class TestimonialController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/testimonials */
    public function index(): JsonResponse
    {
        $contant = Contant::where('title', 5)->first();

        $testimonials = Testimonial::where('status', 1)->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($t) => [
                'name'        => trim((string) $t->title),
                'designation' => trim((string) $t->designation),
                // The page shows the review as plain text (strip_tags in the Blade view)
                'text'        => trim(html_entity_decode(strip_tags((string) $t->description), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
                'image'       => $this->image('testimonial_images', $t->image, $t->title),
            ])->values();

        return response()->json([
            'description_html' => (string) ($contant->description ?? ''),
            'testimonials'     => $testimonials,
            'seo'              => $this->seoFields($contant) + [
                'og_image' => $contant && $contant->image ? asset('contant_images/' . $contant->image) : null,
            ],
        ]);
    }
}
