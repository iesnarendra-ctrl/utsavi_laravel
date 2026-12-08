<?php
namespace App\Http\Controllers;
use App\Models\Banner;
use App\Models\General;
use App\Models\Contant;
use App\Models\Testimonial;
use App\Models\Product;
use App\Models\Faq;
use App\Models\Video;
use App\Models\Cms;
use App\Models\Blog;
use App\Models\User;
use App\Rules\ReCaptcha;
use App\Mail\ConfirmMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\HomeEnquiry;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
class IndexController extends Controller
{
public function index(){
$general = General::where('id',1)->first();
$awards = Contant::where('title', 8)->first();
$whyuthsavi = Cms::where('status',1)->where('id',8)->first();
$upliftment = Cms::where('status',1)->where('id',5)->first();
$aboutus = Cms::where('front_cms',1)->where('status',1)->orderBy('sort_order','ASC')->first();
$sliders = Banner::where('status',1)->orderBy('sort_order','ASC')->limit(1)->get();
$blogs = Blog::publiclyVisible()->orderBy('sort_order','ASC')->limit(6)->get();
$categories = ProductCategory::where('status',1)->where('front_cats',1)->orderBy('sort_order','ASC')->limit(6)->get();
$products = Product::where('status',1)->where('featured_product',1)->orderBy('sort_order','ASC')->limit(8)->get();
return view('home',compact('general','sliders','categories','whyuthsavi','aboutus','upliftment','products','blogs'));
}

public function videos(){
$videos = Video::where('status',1)->orderBy('sort_order','ASC')->get();
return view('videos',compact('videos'));
}
  
public function testimonials(){
$contant = Contant::where('title', 5)->first();  
$testimonials  = Testimonial::where('status', 1)->orderBy('sort_order','ASC')->get();
return view('frontend.testimonials',compact('testimonials','contant'));
}

public function TopicTags($id = null){
$info = Tag::where('slug_url', $id)->first();
if(is_null($info)){ abort(404); } else {
return view('topic-tags',compact('info'));
}
}

public function ProductSearch(Request $request){
$contants = Contant::where('title', 11)->first();
$item = $request->search;
$products = Product::where('status',1)->where('title','LIKE',"%$item%")->get(); // 2026-12-07: hide inactive products
return view('frontend.product.search',compact('products','contants'));
}

public function faqs(){
$contant = Contant::where('title', 13)->first();  
$faqs  = Faq::where('status', 1)->orderBy('sort_order','ASC')->get();
return view('frontend.faqs',compact('faqs','contant'));
}

public function UserLogout(){
Auth::logout();
return redirect()->route('login');
}

public function UserProfile(){
$id=Auth::user()->id;
$user = User::find($id);
return view('frontend.profile.user_profile',compact('user'));
}

public function UserProfileStore(Request $request){
$data = User::find(Auth::user()->id);

$data->name = $request->name;
$data->email = $request->email;
$data->phone = $request->phone;

if($request->file('profile_photo_path')){
$file = $request->file('profile_photo_path');
@unlink(public_path('uploads/user_images/'.$data->profile_photo_path));
$filename = date('YmdHi').$file->getClientOriginalName();
$file->move(public_path('uploads/user_images'),$filename);
$data['profile_photo_path'] = $filename;
}
$data->save();
$notification = array(
'message' => 'User Profile Updated Successfully',
'alert_type' => 'Success'
);
return redirect()->route('dashboard')->with($notification);
}

public function UserChangePassword(){
$id=Auth::user()->id;
$user = User::find($id);
return view('frontend.profile.change_password',compact('user'));
}


public function UserPasswordUpadate(Request $request){

    $validationData =$request->validate([
        'oldpassword' => 'required',
        'password'    => 'required|confirmed',
    ]);

    $hashedPasword = Auth::user()->password;
    if(Hash::check($request->oldpassword,$hashedPasword)){
    $user =User::find(Auth::id());
    $user->password = Hash::make($request->password);
    $user->save();
    Auth::logout();
    return redirect()->route('user.logout');
    } else {
    return redirect()->back();
    }
    }//end method
 
 

}
