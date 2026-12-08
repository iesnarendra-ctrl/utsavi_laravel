<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\GeneralHelper;
use Illuminate\Support\Carbon;

class ProductController extends Controller
{
public $directory="product_images";    
public $tmdirectory="product_more_images";

public function create(){
$categories = ProductCategory::orderBy('sort_order')->get(); 
$products = Product::all();
return view('admin.pages.addproduct',compact('products','categories'),['head' => 'Add Product']);
}

public function store(Request $request){
$validator = Validator::make($request->all(),[
'title'         => 'required',
'cat_id'        => 'required',
'slug_url' 		=> 'required|min:5|max:255|unique:products',
'image'         => 'mimes:jpeg,jpg,png,gif,webp',
'banner'        => 'mimes:jpeg,jpg,png,gif,webp',
]); 

if(!$validator->passes()){
return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
}else{
$data   = $request->all();
if(!empty($request->get('cat_id'))){
$data['cat_id'] = implode(",", $request->get('cat_id'));  
} else {
$data['cat_id'] = '';  	
}
 

if(!empty($request->get('rel_product'))){
$data['rel_product'] = implode(",", $request->get('rel_product'));  
} else { $data['rel_product'] = '';  }
 

$data["slug_url"] = Str::slug($request->slug_url);

if ($request->get('featured_product')) $data['featured_product']=1; else $data['featured_product']=0;	
if ($request->get('arrival_product')) $data['arrival_product']=1; else $data['arrival_product']=0;

if(!empty($request->file('image'))){    
$photo = GeneralHelper::uploadimage($request->file('image'),$this->directory,4);
$data['image'] = $photo;
}

if(!empty($request->file('banner'))){    
$banner = GeneralHelper::uploadimage($request->file('banner'),$this->directory,4);
$data['banner'] = $banner;
}



$user = Product::create($data);
Product::where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
Product::where('id', '=', $user->id)->update(['sort_order' => $request->sort_order+1]); 
if($user){
return response()->json(['status'=>1, 'msg'=>'Record created successfully']);
}
}
}

public function product(){
// 2026-12-08: the category id from the URL went into the SQL as typed (SQL injection). It is now a whole number
// passed as a bound value; anything else (text, SQL) shows the full list.
$ids = (int) request()->query('cat_id', 0);
$categories = ProductCategory::orderBy('sort_order')->where('parent_id',0)->get();
if($ids > 0) {
$datas = Product::whereRaw('find_in_set(?, cat_id)', [$ids])->paginate(100);
} else {
$datas = Product::orderBy('sort_order', 'ASC')->paginate(100);	
}
return view('admin.pages.product',['datas'=>$datas,'categories'=>$categories], ['head' => 'Product']);
}

public function edit($id){
$get_record= Product::find($id);
$categories = ProductCategory::orderBy('sort_order')->get(); 
$products = Product::where('id', '!=', $id)->get();
if(!empty($get_record)){
return view('admin.pages.addproduct',compact('get_record','products','categories'),['head' => 'Edit Product']);
}else{
return redirect()->action('admin\ProductController@product');
}
}
 

public function update(Request $request){
$validator = Validator::make($request->all(),[
'title'         => 'required',
'slug_url' 		=> 'required|unique:products,slug_url,' . $request->id,
'image'         => 'mimes:jpeg,jpg,png,gif,webp',
'banner'         => 'mimes:jpeg,jpg,png,gif,webp'
]); 
if(!$validator->passes()){
return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
}else{
$data   = $request->all();
 
if(!empty($request->get('cat_id'))){
$data['cat_id'] = implode(",", $request->get('cat_id'));  
} else {
$data['cat_id'] = '';  	
}


$data["slug_url"] = Str::slug($request->slug_url);

if ($request->get('featured_product'))
$data['featured_product']=1;
else
$data['featured_product']=0;	

if ($request->get('arrival_product')) 
$data['arrival_product']=1; 
else 
$data['arrival_product']=0;


if(!empty($request->get('rel_product'))){
$data['rel_product'] = implode(",", $request->get('rel_product'));  
} else { $data['rel_product'] = '';  }

$update_record = Product::find($data['id']);
if(!empty($update_record)){
if(!empty($request->file('image'))){    
$photo = GeneralHelper::uploadimage($request->file('image'),$this->directory,4);
$data['image'] = $photo;
if(!empty($update_record->image) && file_exists(public_path('/').$this->directory.'/'.$update_record->image)){
unlink(public_path('/').$this->directory.'/'.$update_record->image);
}
}
 
$update_record->update($data);
$update_record->where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
$update_record->where('id', '=', $update_record->id)->update(['sort_order' => $request->sort_order+1]); 
return response()->json(['status'=>1, 'msg'=>'Record updated successfully']);
}
}
}
 

public function delete($id){
$del_record = Product::find($id);
$del_img= ProductImage::where('product_id', '=', $id);
$get_imgs = ProductImage::where('product_id', $id)->get();

if(!empty($del_record)){
$del_record->delete();
$del_img->delete();
if(!empty($del_record->image)){
unlink(public_path('/').$this->directory.'/'.$del_record->image);
}
if(!empty($del_record->banner)){
unlink(public_path('/').$this->directory.'/'.$del_record->banner);
}
foreach($get_imgs as $imgs){
unlink(public_path('/').$this->tmdirectory.'/'.$imgs->image);
} 
return response()->json(['status'=>'Record deleted successfully.']);
} else {
return response()->json(['status'=>'Delete record failed.']);
}
}

public function ProductStock(){
$products = Product::latest()->get();
return view('admin.product.product_stock',compact('products'));
}

public function changeStatus(Request $request)  {
$result=GeneralHelper::status($request->input('id'),$request->input('status'),$request->input('table'));
if($result){
return response()->json(['success'=>'Status change successfully.']);
} else {
return response()->json(['failed'=>'Status failed.']);
}
}


public function addimages(Request $request){
    $validator = Validator::make($request->all(),[
    'product_id'  => 'required',
    'title'       => 'required',
    'image'       => 'required|mimes:jpeg,jpg,png,gif,webp'
    ]); 
    if(!$validator->passes()){
    return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
    }else{
    $data   = $request->all();
    if(!empty($request->file('image'))){    
    $photo = GeneralHelper::uploadimage($request->file('image'),$this->tmdirectory,4);
    $data['image'] = $photo;
    }
    $user = ProductImage::create($data);
    $data['id'] = $user->id;
    return response()->json(['success'=>1, 'msg'=>'Record updated successfully','datas'=>$data]);
    }
}

public function imgdelete($id){
$del_imgs = ProductImage::find($id);	
if(!empty($del_imgs)){
$del_imgs->delete();
if(!empty($del_imgs->image)){
unlink(public_path('/').$this->tmdirectory.'/'.$del_imgs->image);
}
return response()->json(['status'=>'Record deleted successfully.']);
} else {
return response()->json(['status'=>'deleted failed.']);
}
}
 

public function getimages($id)
{
$products = Product::find($id);
$datas = $products->product_images()->get();
return view('admin.pages.model_product_images',['data' => $products,'datas' => $datas]);
}

public function searchrelprods(Request $request)
{
$data = Product::select("title","id")->where('title', 'LIKE', '%'. $request->get('filter_name'). '%')->limit(10)->get();
return response()->json($data);
}
 
}
