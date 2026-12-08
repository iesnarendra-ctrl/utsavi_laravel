<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Cms;
use App\Models\Faq;
use App\Models\General;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

/**
 * Data for the Next.js home page. Same queries as IndexController@index,
 * frontend/includes/faqList.blade.php (section 1) and the home part of metanames.blade.php.
 */
class HomeController extends Controller
{
    use Concerns\FormatsApi;

    public function index(): JsonResponse
    {
        $general = General::where('id', 1)->first();

        $banner = Banner::where('status', 1)->orderBy('sort_order', 'ASC')->first();
        $aboutus = Cms::where('front_cms', 1)->where('status', 1)->orderBy('sort_order', 'ASC')->first();
        $whyuthsavi = Cms::where('status', 1)->where('id', 8)->first();
        $upliftment = Cms::where('status', 1)->where('id', 5)->first();

        $categories = ProductCategory::where('status', 1)->where('front_cats', 1)
            ->orderBy('sort_order', 'ASC')->limit(6)->get()
            ->map(fn ($c) => [
                'title' => $c->title,
                'slug'  => $c->slug_url,
                'image' => $this->image('category_images', $c->image, $c->alt_tag ?: $c->title),
            ])->values();

        $products = Product::where('status', 1)->where('featured_product', 1)
            ->orderBy('sort_order', 'ASC')->limit(8)->get()
            ->map(fn ($p) => [
                'title' => $p->title,
                'slug'  => $p->slug_url,
                'image' => $this->image('product_images', $p->image, $p->alt_tag ?: $p->title),
            ])->values();

        $blogs = Blog::publiclyVisible()->orderBy('sort_order', 'ASC')->limit(6)->get()
            ->map(fn ($b) => [
                'title' => Str::words((string) $b->title, 5),
                'slug'  => $b->slug_url,
                'date'  => $b->blog_date ? date_format(date_create($b->blog_date), 'd M Y') : '',
                'image' => $this->image('blog_images', $b->image, $b->alt_tag ?: $b->title),
            ])->values();

        $faqs = Faq::where('status', 1)->where('section', 1)->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($f) => ['title' => $f->title, 'description_html' => (string) $f->description])->values();

        return response()->json([
            'banner' => $banner ? $this->image('banner_images', $banner->image, $banner->alt_tag ?: $banner->title) : null,

            // Str::words on the HTML, exactly like home.blade.php ({!! Str::words($aboutus->description, 102) !!})
            'about' => $aboutus ? [
                'slug'         => $aboutus->slug_url,
                'excerpt_html' => Str::words((string) $aboutus->description, 102),
            ] : null,

            'why' => $whyuthsavi ? [
                'excerpt_html' => Str::words((string) $whyuthsavi->description, 40),
            ] : null,

            'upliftment' => $upliftment ? [
                'title'   => $upliftment->title,
                'slug'    => $upliftment->slug_url,
                'excerpt' => Str::words(strip_tags((string) $upliftment->description), 45),
                'image'   => $this->image('cms_images', $upliftment->image, $upliftment->alt_tag ?: $upliftment->title),
            ] : null,

            'categories' => $categories,
            'products'   => $products,
            'blogs'      => $blogs,
            'faqs'       => $faqs,

            'seo' => [
                'title'       => $general->title_tag ?? '',
                'description' => $general->meta_description ?? '',
                'keywords'    => $general->meta_keyword ?? '',
                'og_image'    => $banner && $banner->image ? asset('banner_images/' . $banner->image) : asset('images/logo-black.webp'),
            ],
        ]);
    }
}
