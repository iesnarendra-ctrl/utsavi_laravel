<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Blogcat;
use App\Models\Author;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Helpers\GeneralHelper;

class BlogController extends Controller{
public $directory="blog_images";

private function authors(){
    if (!Blog::hasPublishColumns()) { return collect(); }
    try { return Author::orderBy('is_default','DESC')->orderBy('name','ASC')->get(); } catch (\Throwable $e) { return collect(); }
}

public function create(){
$blogcates = Blogcat::all();
$authors = $this->authors();
return view('admin.pages.addblog', ['blogcates'=>$blogcates,'authors'=>$authors,'head' => 'Add Blog']);
}

// IST "Y-m-d\TH:i" (datetime-local) -> UTC Carbon, or null
private function istToUtc($v){
    $v = trim((string) $v);
    if ($v === '') { return null; }
    foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i', 'Y-m-d H:i:s', 'Y-m-d'] as $f) {
        try {
            $c = Carbon::createFromFormat($f, $v, 'Asia/Kolkata');
            if ($c !== false) { if ($f === 'Y-m-d') { $c->startOfDay(); } return $c->setTimezone('UTC'); }
        } catch (\Throwable $e) {}
    }
    return null;
}

// Validation for the Publishing box. Returns an error array (empty when fine).
private function publishErrors(Request $request){
    if (!Blog::hasPublishColumns()) { return []; }
    $st = $request->input('publish_status', 'draft');
    $err = [];
    if (!in_array($st, ['draft','scheduled','published'], true)) { $err['publish_status'] = ['Please choose Draft, Scheduled or Published.']; }
    if ($request->filled('_publish_at_ist') && $this->istToUtc($request->input('_publish_at_ist')) === null) { $err['_publish_at_ist'] = ['Publish date-time is not valid.']; }
    if ($st === 'scheduled') {
        $at = $this->istToUtc($request->input('_publish_at_ist'));
        if ($at === null) { $err['_publish_at_ist'] = ['A Scheduled blog needs a publish date and time (IST).']; }
        elseif ($at->lte(now())) { $err['_publish_at_ist'] = ['Scheduled time must be in the future. To publish now, choose Published.']; }
    }
    return $err;
}

// Applies Author + Publishing fields to $data. $old = existing record on update.
private function applyPublishing(array $data, Request $request, $old = null){
    if (!Blog::hasPublishColumns()) {
        unset($data['author_id'], $data['publish_status']);
        return $data;
    }
    $st = $request->input('publish_status', 'draft');
    $data['publish_status'] = $st;
    $at = $this->istToUtc($request->input('_publish_at_ist'));
    if ($st === 'published') {
        $data['published_at'] = $at ?: (($old && !empty($old->published_at) && Carbon::parse($old->published_at)->lte(now())) ? $old->published_at : now());
        if (Carbon::parse($data['published_at'])->gt(now())) { $data['published_at'] = now(); }
    } elseif ($st === 'scheduled') {
        $data['published_at'] = $at;
    } else {
        $data['published_at'] = $at;
    }
    $aid = (int) $request->input('author_id');
    if ($aid <= 0) { $def = Author::defaultAuthor(); $aid = $def ? $def->id : null; }
    $data['author_id'] = $aid ?: null;
    if ($old) {
        $lu = $this->istToUtc($request->input('_last_updated_ist'));
        $oldLu = !empty($old->last_updated_at) ? Carbon::parse($old->last_updated_at)->setTimezone('Asia/Kolkata')->format('Y-m-d\TH:i') : '';
        if ($lu && trim((string) $request->input('_last_updated_ist')) !== $oldLu) {
            $data['last_updated_at'] = $lu;
        } else {
            $data['last_updated_at'] = now();
        }
    }
    return $data;
}

public function store(Request $request){
$validator = Validator::make($request->all(),[
'title' => 'required',
'blog_date' => 'required',
'slug_url' => 'required|min:5|max:255|unique:blogs',
'image' => 'required|mimes:jpeg,jpg,png,gif,webp'
]);
$pubErr = $this->publishErrors($request);
if(!$validator->passes() || $pubErr){
return response()->json(['status'=>0, 'error'=>array_merge($validator->errors()->toArray(), $pubErr)]);
}else{

$data = $request->all();
if(!empty($request->get('blogcat_id'))){
$data['blogcat_id'] = implode(",", $request->get('blogcat_id'));
} else {
$data['blogcat_id'] = '';
}
$data["slug_url"] = Str::slug($request->slug_url);
$data = $this->applyPublishing($data, $request, null);

if(!empty($request->file('image'))){
$photo = GeneralHelper::uploadimage($request->file('image'),$this->directory);
$data['image'] = $photo;
}
if(!empty($request->file('banner'))){
$banner = GeneralHelper::uploadimage($request->file('banner'),$this->directory);
$data['banner'] = $banner;
}

$user = Blog::create($data);
Blog::where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
Blog::where('id', '=', $user->id)->update(['sort_order' => $request->sort_order+1]);
if($user){
return response()->json(['status'=>1, 'msg'=>'Record created successfully']);
}
}
}

// Status filter: all | published | scheduled | draft
private function applyStatusFilter($q, $ps){
    if (!Blog::hasPublishColumns()) { return $q; }
    $now = now();
    if ($ps === 'draft') {
        $q->where('publish_status', 'draft');
    } elseif ($ps === 'scheduled') {
        $q->where(function ($w) { $w->whereNull('publish_status')->orWhere('publish_status', '<>', 'draft'); })
          ->whereNotNull('published_at')->where('published_at', '>', $now);
    } elseif ($ps === 'published') {
        $q->where(function ($w) { $w->whereNull('publish_status')->orWhere('publish_status', '<>', 'draft'); })
          ->where(function ($w) use ($now) { $w->whereNull('published_at')->orWhere('published_at', '<=', $now); });
    }
    return $q;
}

public static function statusCounts(){
    $c = ['all' => 0, 'published' => 0, 'scheduled' => 0, 'draft' => 0];
    try {
        $self = new static;
        $c['all'] = Blog::count();
        foreach (['published','scheduled','draft'] as $k) { $c[$k] = $self->applyStatusFilter(Blog::query(), $k)->count(); }
    } catch (\Throwable $e) {}
    return $c;
}

public function blog(Request $request){
$ps = in_array($request->query('ps'), ['published','scheduled','draft'], true) ? $request->query('ps') : 'all';
$q = Blog::orderBy('sort_order', 'ASC');
if (Blog::hasPublishColumns()) { $q->with('author'); }
$this->applyStatusFilter($q, $ps);
$blogpage = $q->paginate(100)->appends($request->only('ps'));
$counts = self::statusCounts();
return view('admin.pages.blog',compact('blogpage','ps','counts'),['head' => 'Blog']);
}

public function edit($id){
$get_record= Blog::find($id);
$blogcates = Blogcat::all();
$authors = $this->authors();
if(!empty($get_record)){
return view('admin.pages.addblog',compact('blogcates','get_record','authors'),['head' => 'Edit Blog']);
}else{
return redirect()->route('admin.blog');
}
}

public function update(Request $request){
$validator = Validator::make($request->all(),[
'title' => 'required',
'blog_date' => 'required',
'slug_url' => 'required|unique:blogs,slug_url,' . $request->id,
'image' => 'mimes:jpeg,jpg,png,gif,webp'
]);
$pubErr = $this->publishErrors($request);
if(!$validator->passes() || $pubErr){
return response()->json(['status'=>0, 'error'=>array_merge($validator->errors()->toArray(), $pubErr)]);
}else{
$data = $request->all();
if(!empty($request->get('blogcat_id'))){
$data['blogcat_id'] = implode(",", $request->get('blogcat_id'));
} else {
$data['blogcat_id'] = '';
}
$data["slug_url"] = Str::slug($request->slug_url);
$update_record = Blog::find($data['id']);
if(!empty($update_record)){
$data = $this->applyPublishing($data, $request, $update_record);
if(!empty($request->file('image'))){
$photo = GeneralHelper::uploadimage($request->file('image'),$this->directory);
$data['image'] = $photo;
if(!empty($update_record->image) && file_exists(public_path('/').$this->directory.'/'.$update_record->image)){
unlink(public_path('/').$this->directory.'/'.$update_record->image);
}
}
if(!empty($request->file('banner'))){
$banner = GeneralHelper::uploadimage($request->file('banner'),$this->directory);
$data['banner'] = $banner;
if(!empty($update_record->banner) && file_exists(public_path('/').$this->directory.'/'.$update_record->banner)){
unlink(public_path('/').$this->directory.'/'.$update_record->banner);
}
}

$update_record->update($data);
$update_record->where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
$update_record->where('id', '=', $update_record->id)->update(['sort_order' => $request->sort_order+1]);
}
if($update_record){
return response()->json(['status'=>1, 'msg'=>'Record updated successfully']);
}
}
}

public function delete($id){
$get_blog = Blog::find($id);
if(!empty($get_blog)){
$get_blog->delete();
if(!empty($get_blog->image) && file_exists(public_path('/').$this->directory.'/'.$get_blog->image)){
unlink(public_path('/').$this->directory.'/'.$get_blog->image);
}
return response()->json(['status'=>'Record deleted successfully.']);
} else {
return response()->json(['status'=>'Delete record failed.']);
}
}

public function changeStatus(Request $request) {
$result=GeneralHelper::status($request->input('id'),$request->input('status'),$request->input('table'));
if($result){
return response()->json(['success'=>'Status change successfully.']);
} else {
return response()->json(['failed'=>'Status failed.']);
}
}
}
