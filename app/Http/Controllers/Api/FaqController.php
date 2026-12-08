<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contant;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

/** The FAQs page for Next.js (IndexController@faqs + frontend/faqs.blade.php). */
class FaqController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/faqs: every active FAQ (all sections, as on Laravel), the intro and SEO of Contant 13. */
    public function index(): JsonResponse
    {
        $contant = Contant::where('title', 13)->first();

        $faqs = Faq::where('status', 1)->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($f) => ['title' => (string) $f->title, 'description_html' => (string) $f->description])->values();

        return response()->json([
            'description_html' => $this->absoluteUrls((string) ($contant->description ?? '')),
            'faqs'             => $faqs,
            'seo'              => $this->seoFields($contant) + [
                'og_image' => $contant && $contant->image ? asset('contant_images/' . $contant->image) : null,
            ],
        ]);
    }
}
