<?php
namespace App\Http\Controllers;
use App\Models\Color;
use App\Models\Contant;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeProductController extends Controller
{
public function categories(){
$contant = Contant::where('title', 1)->first();
$categories = ProductCategory::where('status', 1)->where('parent_id',0)->orderBy('sort_order','ASC')->get();
return view('frontend.products',compact('categories','contant'));
}

public function subcategories(Request $request,$id=null){
$info = ProductCategory::where('slug_url', $id)->first();
if (is_null($info)) { abort(404); }
$products = Product::whereRaw("find_in_set('$info->id',cat_id)")->where('status', 1)->orderBy('sort_order','ASC')->paginate(20);

if ($request->ajax()) {
$list_view = view('frontend.pages.list_view_product',compact('products'))->render();
return response()->json([$list_view]);
}
if(is_null($info)){ abort(404); } else {
return view('frontend.products',compact('info','products'));
}
}

public function productdetails($pid=null){
$info = Product::where('slug_url', $pid)->first();
if(is_null($info)){ abort(404); } else {
return view('frontend.product-details',compact('info'));
}
}

public function NewArrival(){
$contant = Contant::where('title', 10)->first();
$arrivals = Product::where('status',1)->where('arrival_product',1)->orderBy('sort_order','ASC')->get();
return view('frontend.new-arrival',compact('arrivals','contant'));
}

public function FilterProducts(Request $request){

    $products = DB::table('products as pd')->where('pd.status', 1)->groupBy('pd.id');
    if (isset($request->color)) {
    $products->whereIn('pd.color_related',$request->color);
     }
    if (isset($request->size)) {
    $products->join('product_sizes as ps','pd.id','=','ps.product_id')->select('pd.*','ps.size_id')->whereIn('ps.size_id', $request->size);
    }

    if(isset($request->cat_id))
    {
    $products->whereRaw("find_in_set(?,pd.cat_id)", [(int) $request->cat_id]);
    }
    // $products = Product::whereBetween('price', [50, 100])->orWhere('price', '<', 50)->orWhere('price', '>', 100)
    //         ->get();
    $products = $products->get();
    if ($request->ajax()) {
    $list_products = view('frontend.pages.list_view_product',compact('products'))->render();
    return response()->json([$list_products]);
    }
    }
}
