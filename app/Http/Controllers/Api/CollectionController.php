<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CatFaq;
use App\Models\Contant;
use App\Models\Faq;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Collection pages for Next.js. Same data as HomeProductController@categories (/products)
 * and HomeProductController@subcategories (/products/{slug}) with frontend/products.blade.php.
 */
class CollectionController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/collection: the /products page. */
    public function index(): JsonResponse
    {
        $contant = Contant::where('title', 1)->first(); // "Product Category" page content

        $categories = ProductCategory::where('status', 1)->where('parent_id', 0)
            ->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($c) => [
                'title'        => $c->title,
                'slug'         => $c->slug_url,
                'image'        => $this->image('category_images', $c->image, $c->alt_tag ?: $c->title),
                'excerpt_html' => Str::words((string) $c->description, 125),
            ])->values();

        // frontend/includes/faqcatList.blade.php (FAQ section 2)
        $faqs = Faq::where('status', 1)->where('section', 2)->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($f) => ['title' => $f->title, 'description_html' => (string) $f->description])->values();

        $firstImage = $categories->first()['image']['url'] ?? null;

        return response()->json([
            'description_html' => (string) ($contant->description ?? ''),
            'categories'       => $categories,
            'faqs'             => $faqs,
            'seo'              => $this->seoFields($contant) + [
                'og_image' => $contant && $contant->image ? asset('contant_images/' . $contant->image) : $firstImage,
            ],
        ]);
    }

    /** GET /api/collection/{slug}?page=N: one category with its products, 20 per page. */
    public function show(Request $request, string $slug): JsonResponse
    {
        // 2026-12-08: inactive categories are 404 (Laravel still showed them to anyone with the link).
        $info = ProductCategory::where('slug_url', $slug)->where('status', 1)->first();
        if (is_null($info)) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $products = Product::whereRaw('find_in_set(?, cat_id)', [$info->id])
            ->where('status', 1)->orderBy('sort_order', 'ASC')
            ->paginate(20);

        // Only this category's own FAQs. Laravel's cat_faq relation also picked up blog FAQs
        // (sec_id = 'blog') whose blog id equals the category id; that is left out on purpose.
        $faqs = CatFaq::where('cat_id', $info->id)->whereNull('sec_id')->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($f) => ['title' => $f->title, 'description_html' => (string) $f->description])->values();

        $image = $this->image('category_images', $info->image, $info->alt_tag ?: $info->title);

        return response()->json([
            'title'            => $info->title,
            'slug'             => $info->slug_url,
            'description_html' => (string) $info->description,
            'faqs'             => $faqs,
            'products'         => collect($products->items())->map(fn ($p) => [
                'title' => $p->title,
                'slug'  => $p->slug_url,
                'price' => trim((string) $p->price),
                'image' => $this->image('product_images', $p->image, $p->alt_tag ?: $p->title),
            ])->values(),
            'pagination' => [
                'page'      => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total'     => $products->total(),
            ],
            'seo' => $this->seoFields($info) + ['og_image' => $image['url'] ?? null],
        ]);
    }
}
