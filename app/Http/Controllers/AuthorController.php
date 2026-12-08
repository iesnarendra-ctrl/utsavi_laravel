<?php
namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Blog;

class AuthorController extends Controller
{
    // Public author page: /author/{slug}
    public function show($slug)
    {
        if (!Blog::hasPublishColumns()) {
            abort(404);
        }
        $info = Author::where('slug', $slug)->where('status', 1)->first();
        if (is_null($info)) {
            abort(404);
        }
        $blogscates = Blog::publiclyVisible()->where('author_id', $info->id)
            ->orderByRaw('COALESCE(published_at, blog_date, created_at) DESC')->get();
        return view('frontend.author', compact('info', 'blogscates'));
    }
}
