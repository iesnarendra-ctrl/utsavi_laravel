<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Cms;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * Dynamic sitemaps (2026-12-04, image sitemap 2026-12-05). Lists only live pages (status = 1, published blogs),
 * with real lastmod dates.
 *
 * 2026-12-08: the lists are built once (pageEntries / imageEntries, with paths like "/product/x") and served two ways:
 * as XML on this Laravel site (/sitemap.xml, /image-sitemap.xml) and as JSON for the Next.js site
 * (/api/sitemap, /api/image-sitemap), which adds its own domain.
 */
class SitemapController extends Controller
{
    /** GET /sitemap.xml */
    public function index()
    {
        $xml = Cache::remember('sitemap_xml_v2', 600, function () {
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($this->pageEntries() as $u) {
                $out .= "  <url>\n    <loc>" . htmlspecialchars(url($u['path']), ENT_XML1) . "</loc>\n";
                if ($u['lastmod']) { $out .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n"; }
                $out .= '    <priority>' . $u['priority'] . "</priority>\n  </url>\n";
            }
            return $out . "</urlset>\n";
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** GET /image-sitemap.xml */
    public function images()
    {
        $xml = Cache::remember('image_sitemap_xml_v1', 600, function () {
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
            foreach ($this->imageEntries() as $page) {
                $out .= "  <url>\n    <loc>" . htmlspecialchars(url($page['path']), ENT_XML1) . "</loc>\n";
                foreach ($page['images'] as $i) { $out .= "    <image:image><image:loc>" . htmlspecialchars($i, ENT_XML1) . "</image:loc></image:image>\n"; }
                $out .= "  </url>\n";
            }
            return $out . "</urlset>\n";
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** GET /api/sitemap: [{path, lastmod, priority}] */
    public function pagesJson(): JsonResponse
    {
        return response()->json(Cache::remember('sitemap_json_v1', 600, fn () => $this->pageEntries()));
    }

    /** GET /api/image-sitemap: [{path, images: [absolute image URL]}] */
    public function imagesJson(): JsonResponse
    {
        return response()->json(Cache::remember('image_sitemap_json_v1', 600, fn () => $this->imageEntries()));
    }

    /** Every public page: path, last change (ISO 8601 or null) and priority. */
    private function pageEntries(): array
    {
        $urls = [];
        $add = function ($path, $lastmod = null, $priority = '0.6') use (&$urls) {
            $urls[$path] = ['path' => $path, 'lastmod' => $lastmod, 'priority' => $priority];
        };
        $fmt = function ($d) {
            try { return $d ? \Carbon\Carbon::parse($d)->toAtomString() : null; } catch (\Throwable $e) { return null; }
        };

        $add('/', null, '1.0');
        foreach (['products', 'new-arrival', 'order-with-uthsavi', 'contact-us', 'blog', 'testimonials', 'the-artisans-process', 'wholesale-export', 'our-workshop'] as $p) {
            $add('/' . $p, null, '0.8');
        }
        // 2026-12-08: /faqs is now linked from the Next.js footer
        $add('/faqs', null, '0.6');
        foreach (Cms::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')->get(['slug_url', 'updated_at']) as $c) {
            if ($c->slug_url === 'order-with-uthsavi') { continue; } // canonical is /order-with-uthsavi
            $add('/page/' . $c->slug_url, $fmt($c->updated_at), '0.7');
        }
        foreach (ProductCategory::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')->orderBy('sort_order')->get(['slug_url', 'updated_at']) as $c) {
            $add('/products/' . $c->slug_url, $fmt($c->updated_at), '0.8');
        }
        foreach (Product::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')->orderBy('sort_order')->get(['slug_url', 'updated_at']) as $p) {
            $add('/product/' . $p->slug_url, $fmt($p->updated_at), '0.7');
        }
        foreach (\App\Models\Blogcat::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')->get(['slug_url', 'updated_at']) as $c) {
            $add('/blogs/' . $c->slug_url, $fmt($c->updated_at), '0.5');
        }
        if (Blog::hasPublishColumns()) {
            foreach (\App\Models\Author::where('status', 1)->get(['slug', 'updated_at']) as $a) {
                $add('/author/' . $a->slug, $fmt($a->updated_at), '0.4');
            }
        }
        foreach ($this->publicBlogs()->orderByDesc('id')->get() as $b) {
            $add('/blog/' . $b->slug_url, $fmt($b->last_updated_at ?? $b->updated_at), '0.6');
        }

        return array_values($urls);
    }

    /** Pages with their pictures: only live pages, only image files that exist. */
    private function imageEntries(): array
    {
        $pages = [];
        $img = function ($dir, $file) {
            $file = trim((string) $file);
            if ($file === '' || !is_file(public_path($dir . '/' . $file))) { return null; }
            return asset($dir . '/' . $file);
        };
        $add = function ($path, array $imgs) use (&$pages) {
            $imgs = array_values(array_unique(array_filter($imgs)));
            if (!$imgs) { return; }
            $pages[$path] = array_values(array_unique(array_merge($pages[$path] ?? [], $imgs)));
        };

        $home = [];
        foreach (\App\Models\Banner::where('status', 1)->orderBy('sort_order')->get(['image']) as $b) { $home[] = $img('banner_images', $b->image); }
        $cats = ProductCategory::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')->orderBy('sort_order')->get(['slug_url', 'image', 'banner']);
        foreach ($cats as $c) {
            $home[] = $img('category_images', $c->image);
            $add('/products/' . $c->slug_url, [$img('category_images', $c->image), $img('category_images', $c->banner)]);
        }
        $add('/', $home);

        $products = Product::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')->orderBy('sort_order')->get(['id', 'slug_url', 'image']);
        $more = \App\Models\ProductImage::whereIn('product_id', $products->pluck('id'))->get(['product_id', 'image'])->groupBy('product_id');
        foreach ($products as $p) {
            $list = [$img('product_images', $p->image)];
            foreach ($more->get($p->id, collect()) as $m) { $list[] = $img('product_more_images', $m->image); }
            $add('/product/' . $p->slug_url, $list);
        }

        foreach ($this->publicBlogs()->orderByDesc('id')->get(['slug_url', 'image', 'banner']) as $b) {
            $add('/blog/' . $b->slug_url, [$img('blog_images', $b->image), $img('blog_images', $b->banner)]);
        }

        $out = [];
        foreach ($pages as $path => $images) {
            $out[] = ['path' => $path, 'images' => $images];
        }
        return $out;
    }

    /** Active blogs with a slug that the public may see (published, or scheduled and due). */
    private function publicBlogs()
    {
        $blogs = Blog::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '');
        if (method_exists(Blog::class, 'scopePubliclyVisible')) { $blogs->publiclyVisible(); }
        return $blogs;
    }
}
