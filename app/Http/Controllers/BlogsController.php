<?php
namespace App\Http\Controllers;
use App\Models\Contant;
use App\Models\Blog;
use App\Models\Blogcat;
use App\Models\Experience;
use Illuminate\Support\Facades\Auth;

class BlogsController extends Controller
{
public function blogs(){
$contant = Contant::where('title', 7)->first();
$blogcats = Blogcat::where('status', 1)->orderBy('sort_order', 'ASC')->get();
$blogs = Blog::publiclyVisible()->orderBy('sort_order', 'ASC')->get();
$myblogs = Blog::publiclyVisible()->orderBy('blog_date', 'ASC')->get();
return view('frontend.blogs',compact('blogs','blogcats','myblogs','contant'));
}

public function blogdetail($id){
$blogcats = Blogcat::where('status', 1)->orderBy('sort_order', 'ASC')->get();
$info = Blog::where('slug_url', $id)->first();
if(is_null($info)){ abort(404); }
// Draft / Scheduled blogs: 404 for the public, noindex preview for a logged-in admin.
$preview = false;
if(!$info->isPublished()){
    if(Auth::guard('admin')->check()){ $preview = true; } else { abort(404); }
}
$myblogs = Blog::publiclyVisible()->orderBy('blog_date', 'ASC')->get();
return view('frontend.blog-detail',compact('blogcats','info','myblogs','preview'));
}

public function blogbycates($id){
$info = Blogcat::where('slug_url', $id)->first();
$blogcats = Blogcat::where('status', 1)->orderBy('sort_order', 'ASC')->get();
$myblogs = Blog::publiclyVisible()->orderBy('blog_date', 'ASC')->get();
if(is_null($info)){ abort(404); } else {
$blogscates = Blog::publiclyVisible()->whereRaw("find_in_set(?,blogcat_id)", [(int) $info->id])->get();
return view('frontend.blogs',compact('blogscates','myblogs','blogcats','info'));
}
}

}
