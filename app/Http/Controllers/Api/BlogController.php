<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Blog;
use App\Models\Blogcat;
use App\Models\Contant;
use App\Models\Faq;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

/** Blog pages for Next.js (BlogsController with frontend/blogs.blade.php and pages/all_blogs.blade.php). */
class BlogController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/blog-slugs: slugs of all public blogs (pages Next.js builds ahead of time). */
    public function slugs(): JsonResponse
    {
        return response()->json(
            Blog::publiclyVisible()->whereNotNull('slug_url')->where('slug_url', '!=', '')
                ->orderBy('sort_order', 'ASC')->pluck('slug_url')->values()
        );
    }

    /**
     * GET /api/blog/{slug}: one blog (BlogsController@blogdetail + frontend/blog-detail.blade.php).
     * Draft and not-yet-due scheduled blogs are 404, as for a visitor on Laravel (the admin preview stays on Laravel).
     */
    public function show(string $slug): JsonResponse
    {
        $info = Blog::where('slug_url', $slug)->first();
        if (is_null($info) || !$info->isPublished()) {
            return response()->json(['message' => 'Not found'], 404);
        }

        // Byline dates, same rules as blog-detail.blade.php (shown in India time)
        $published = null;
        $updated = null;
        try {
            if (!empty($info->published_at)) {
                $published = Carbon::parse($info->published_at, 'UTC')->setTimezone('Asia/Kolkata');
            } elseif (!empty($info->blog_date)) {
                $published = Carbon::parse($info->blog_date, 'Asia/Kolkata');
            }
            if (!empty($info->last_updated_at)) {
                $updated = Carbon::parse($info->last_updated_at, 'UTC')->setTimezone('Asia/Kolkata');
            }
        } catch (\Throwable $e) {
            $published = $updated = null;
        }
        // "Last updated" is shown only when it is a later day than the publish date
        $showUpdated = $updated && (!$published || $updated->format('Y-m-d') > $published->format('Y-m-d'));

        $author = null;
        try {
            $au = (Blog::hasPublishColumns() && !empty($info->author_id)) ? $info->author : null;
            if ($au && (int) $au->status === 1) {
                $author = $this->author($au);
            }
        } catch (\Throwable $e) {
            $author = null;
        }

        // Wide tables scroll sideways on phones instead of breaking the layout
        $html = preg_replace(['~<table\b~i', '~</table>~i'], ['<div class="uth-table-scroll"><table', '</table></div>'], (string) $info->description);

        $image = $this->image('blog_images', $info->image, $info->alt_tag ?: $info->title);
        $faqs = $info->page_faqs->map(fn ($f) => ['title' => $f->title, 'description_html' => (string) $f->description])->values();

        return response()->json([
            'title'            => (string) $info->title,
            'slug'             => $info->slug_url,
            'description_html' => $this->absoluteUrls($html),
            'image'            => $image,
            'author'           => $author,
            // Plain name when the blog has no active author profile
            'author_name'      => $author ? $author['name'] : trim((string) ($info->author_name ?? '')),
            'published'        => $published ? ['iso' => $published->toIso8601String(), 'text' => $published->format('j M Y')] : null,
            'updated'          => $showUpdated ? ['iso' => $updated->toIso8601String(), 'text' => $updated->format('j M Y')] : null,
            // For structured data: always the last change, even on the publish day
            'modified_iso'     => $updated ? $updated->toIso8601String() : null,
            'faqs'             => $faqs,
            'seo'              => $this->seoFields($info) + ['og_image' => $image['url'] ?? null],
        ]);
    }

    /** Author fields used on blog pages (Author model: photoUrl, socialList). */
    private function author(Author $au): array
    {
        $photo = null;
        if (!empty($au->photo)) {
            $photo = preg_match('~^https?://~i', $au->photo)
                ? ['url' => $au->photo, 'alt' => $au->name, 'width' => null, 'height' => null]
                : $this->image(dirname($au->photo), basename($au->photo), $au->name);
        }
        return [
            'name'        => (string) $au->name,
            'slug'        => (string) $au->slug,
            'designation' => trim((string) $au->designation),
            'short_bio'   => trim((string) $au->short_bio),
            'photo'       => $photo,
        ];
    }

    /** GET /api/blog: every public blog (Laravel showed them all on one page), the intro and the blog FAQs. */
    public function index(): JsonResponse
    {
        $contant = Contant::where('title', 7)->first();

        $blogs = Blog::publiclyVisible()->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($b) => $this->card($b))->values();

        // includes/faqblogList.blade.php: FAQ section 8
        $faqs = Faq::where('status', 1)->where('section', 8)->orderBy('sort_order', 'ASC')->get()
            ->map(fn ($f) => ['title' => $f->title, 'description_html' => (string) $f->description])->values();

        return response()->json([
            'description_html' => (string) ($contant->description ?? ''),
            'blogs'            => $blogs,
            'faqs'             => $faqs,
            'seo'              => $this->seoFields($contant) + [
                'og_image' => $contant && $contant->image ? asset('contant_images/' . $contant->image) : null,
            ],
        ]);
    }

    /** GET /api/blog-category-slugs: slugs of the active blog categories. */
    public function categorySlugs(): JsonResponse
    {
        return response()->json(
            Blogcat::where('status', 1)->whereNotNull('slug_url')->where('slug_url', '!=', '')
                ->orderBy('sort_order')->pluck('slug_url')->values()
        );
    }

    /**
     * GET /api/blogs/{slug}: one blog category (BlogsController@blogbycates + frontend/blogs.blade.php with
     * pages/blog_by_cates.blade.php). The boxes there show no date.
     */
    public function category(string $slug): JsonResponse
    {
        // 2026-12-08: inactive blog categories are 404
        $info = Blogcat::where('slug_url', $slug)->where('status', 1)->first();
        if (is_null($info)) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $blogs = Blog::publiclyVisible()->whereRaw('find_in_set(?, blogcat_id)', [(int) $info->id])->get()
            ->map(fn ($b) => ['date' => ''] + $this->card($b))->values();

        return response()->json([
            'title'            => (string) $info->title,
            'slug'             => $info->slug_url,
            'description_html' => (string) ($info->description ?? ''),
            'blogs'            => $blogs,
            'seo'              => $this->seoFields($info) + [
                'og_image' => !empty($info->image) ? asset('blog_images/' . $info->image) : null,
            ],
        ]);
    }

    /** GET /api/author-slugs: slugs of the active authors. */
    public function authorSlugs(): JsonResponse
    {
        if (!Blog::hasPublishColumns()) {
            return response()->json([]);
        }
        return response()->json(Author::where('status', 1)->pluck('slug')->values());
    }

    /** GET /api/author/{slug}: author profile and their articles, newest first (AuthorController@show + frontend/author.blade.php). */
    public function authorPage(string $slug): JsonResponse
    {
        if (!Blog::hasPublishColumns()) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $au = Author::where('slug', $slug)->where('status', 1)->first();
        if (is_null($au)) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $blogs = Blog::publiclyVisible()->where('author_id', $au->id)
            ->orderByRaw('COALESCE(published_at, blog_date, created_at) DESC')->get()
            ->map(fn ($b) => ['date' => ''] + $this->card($b))->values();

        $list = fn ($v) => array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', (string) $v))));

        return response()->json($this->author($au) + [
            'full_bio'       => trim((string) $au->full_bio),
            'expertise'      => trim((string) $au->expertise),
            'expertise_list' => $list($au->expertise),
            'languages'      => trim((string) $au->languages),
            'languages_list' => $list($au->languages),
            'social'         => $au->socialList(),
            'blogs'          => $blogs,
        ]);
    }

    /** One blog box: date as "25 Nov 2026" and the first 10 words of the text, like all_blogs.blade.php. */
    private function card(Blog $b): array
    {
        $date = $b->blog_date ? date_create((string) $b->blog_date) : false;
        $text = html_entity_decode(strip_tags((string) $b->description), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return [
            'title'   => (string) $b->title,
            'slug'    => $b->slug_url,
            'date'    => $date ? $date->format('d M Y') : '',
            'excerpt' => trim(Str::words(trim(preg_replace('/\s+/u', ' ', $text)), 10)),
            'image'   => $this->image('blog_images', $b->image, $b->alt_tag ?: $b->title),
        ];
    }
}
