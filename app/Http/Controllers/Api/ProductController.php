<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CatFaq;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;

/**
 * Product detail for Next.js. Same data as HomeProductController@productdetails with
 * frontend/product-details.blade.php and the product part of metanames.blade.php.
 */
class ProductController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/product-slugs: slugs of all active products (pages Next.js builds ahead of time). */
    public function slugs(): JsonResponse
    {
        return response()->json(
            Product::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')
                ->orderBy('sort_order', 'ASC')->pluck('slug_url')->values()
        );
    }

    /** GET /api/product/{slug} */
    public function show(string $slug): JsonResponse
    {
        // 2026-12-08: inactive products are 404 (Laravel still showed them to anyone with the link).
        $info = Product::where('slug_url', $slug)->where('status', 1)->first();
        if (is_null($info)) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $title = (string) $info->title;
        $image = $this->image('product_images', $info->image, $info->alt_tag ?: $title);

        $gallery = ProductImage::where('product_id', $info->id)->get()
            ->map(fn ($img) => $this->image('product_more_images', $img->image, $title))
            ->filter()->values();

        // rel_product is a comma-separated list of product ids (Product::rel_prod: whereIn, limit 10)
        $relatedIds = array_values(array_filter(array_map('intval', explode(',', (string) $info->rel_product))));
        $related = $relatedIds
            ? Product::whereIn('id', $relatedIds)->where('status', 1)->limit(10)->get()->map(fn ($p) => [
                'title' => $p->title,
                'slug'  => $p->slug_url,
                'price' => trim((string) $p->price),
                'image' => $this->image('product_images', $p->image, $p->alt_tag ?: $p->title),
            ])->values()
            : [];

        // Product FAQs (/utpanel/product -> FAQ). Same rows as Product::page_faqs.
        $faqs = CatFaq::where('cat_id', $info->id)->where('sec_id', 'product')->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($f) => ['title' => $f->title, 'description_html' => (string) $f->description])->values();

        // Prices are stored as text such as "1,50,000". Laravel's discount maths failed on the commas;
        // here the commas are removed first, so a discounted price is shown correctly.
        $price = $this->numeric($info->price);
        $discount = $this->numeric($info->discount);
        $final = ($price !== null && $discount) ? $price - ($price * $discount / 100) : $price;

        return response()->json([
            'title'         => $title,
            'slug'          => $info->slug_url,
            'code'          => trim((string) $info->product_code),
            'price'         => trim((string) $info->price),
            'price_final'   => ($discount && $final !== null) ? $this->inr($final) : null,
            'price_value'   => $final !== null ? round($final, 2) : null,
            'short_desc_html'  => (string) $info->short_desc,
            'materials_html'   => (string) $info->materials,
            'dimensions_html'  => (string) $info->dimensions,
            'additional_html'  => (string) $info->care_longority,
            'description_html' => (string) $info->description,
            'material'      => trim((string) $info->material),
            'image'         => $image,
            'gallery'       => $gallery,
            'related'       => $related,
            'faqs'          => $faqs,
            'seo'           => $this->seoFields($info) + ['og_image' => $image['url'] ?? null],
        ]);
    }

    /** "1,50,000" -> 150000.0; empty or not a number -> null */
    private function numeric($value): ?float
    {
        $clean = str_replace([',', ' '], '', trim((string) $value));
        return ($clean !== '' && is_numeric($clean)) ? (float) $clean : null;
    }

    /** Indian digit grouping: 51300 -> "51,300", 150000 -> "1,50,000" */
    private function inr(float $amount): string
    {
        $rounded = round($amount, 2);
        $whole = (string) (int) floor($rounded);
        $decimals = $rounded - floor($rounded) > 0 ? '.' . str_pad((string) round(($rounded - floor($rounded)) * 100), 2, '0', STR_PAD_LEFT) : '';
        if (strlen($whole) > 3) {
            $last3 = substr($whole, -3);
            $rest = substr($whole, 0, -3);
            $whole = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $last3;
        }
        return $whole . $decimals;
    }
}
