<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Gcat;
use App\Models\Video;
use Illuminate\Http\JsonResponse;

/**
 * Photo and video gallery pages for Next.js (PhotoController + frontend/photos.blade.php, videos.blade.php).
 * No SEO fields: on Laravel these pages borrowed other pages' records (Blog intro on /photos, "Mission" on
 * /videos), so Next.js uses its own titles and no intro text (the user's choice, 2026-12-08).
 */
class GalleryController extends Controller
{
    use Concerns\FormatsApi;

    /** GET /api/photos: every active photo ("All" tab) and the active categories with their active photos. */
    public function photos(): JsonResponse
    {
        $photo = fn (Gallery $g) => $this->image('gallery_images', $g->image, $g->alt_tag ?: ($g->title ?? ''));

        $photos = Gallery::where('status', 1)->orderBy('sort_order', 'ASC')->get();

        $categories = Gcat::where('status', 1)->orderBy('sort_order', 'ASC')->get()
            ->map(fn (Gcat $c) => [
                'title'  => (string) $c->title,
                // Laravel showed inactive photos here too; only active ones now
                'photos' => $photos->where('cat_id', $c->id)->map($photo)->filter()->values(),
            ])->values();

        return response()->json([
            'photos'     => $photos->map($photo)->filter()->values(),
            'categories' => $categories,
        ]);
    }

    /**
     * GET /api/videos: active videos with their cover picture and the uploaded MP4 file (/utpanel video),
     * both in public/video_images. Laravel's page linked to YouTube with a column that does not exist.
     */
    public function videos(): JsonResponse
    {
        $videos = Video::where('status', 1)->orderBy('sort_order', 'ASC')->get()
            ->map(fn (Video $v) => [
                'title' => (string) $v->title,
                'image' => $this->image('video_images', $v->image, $v->alt_tag ?: ($v->title ?? '')),
                'video' => !empty($v->video_mp) && is_file(public_path('video_images/' . $v->video_mp))
                    ? asset('video_images/' . $v->video_mp) : null,
            ])
            ->filter(fn ($v) => $v['video'])->values();

        return response()->json(['videos' => $videos]);
    }
}
