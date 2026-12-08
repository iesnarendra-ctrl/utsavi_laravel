<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contant;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

/** /new-arrival for Next.js. Same data as HomeProductController@NewArrival with frontend/new-arrival.blade.php. */
class NewArrivalController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/new-arrival */
    public function index(): JsonResponse
    {
        $contant = Contant::where('title', 10)->first();

        $products = Product::where('status', 1)->where('arrival_product', 1)->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($p) => [
                'title' => $p->title,
                'slug'  => $p->slug_url,
                'price' => trim((string) $p->price),
                'image' => $this->image('product_images', $p->image, $p->alt_tag ?: $p->title),
            ])->values();

        return response()->json([
            'description_html' => (string) ($contant->description ?? ''),
            'products'         => $products,
            'seo'              => $this->seoFields($contant) + [
                'og_image' => $contant && $contant->image ? asset('contant_images/' . $contant->image) : null,
            ],
        ]);
    }
}
