<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\CatFaq;
use App\Models\Tour;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\GeneralHelper;

class FaqCatController extends Controller{
  
	public function addfaq(Request $request){
    $validator = Validator::make($request->all(),[
    'cat_id'  => 'required',
    'title'    => 'required',
    ]); 
    if(!$validator->passes()){
    return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
    }else{
    $data   = $request->all();
    $user = CatFaq::create($data);
    $data['id'] = $user->id;
    CatFaq::where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
    CatFaq::where('id', '=', $user->id)->update(['sort_order' => $request->sort_order+1]); 
    return response()->json(['success'=>1, 'msg'=>'Record updated successfully','datas'=>$data]);
    }
}

 public function getfaq($id)
    {
    $faqdata = ProductCategory::find($id);
    $catfaq = $faqdata->cat_faq()->orderBy('sort_order','ASC')->get();
    return view('admin.pages.addcatfaq',['data' => $faqdata,'catfaq' => $catfaq,'head' => 'Add Category Faq']);
    }

    public function editfaq($id){
    $get_record= CatFaq::find($id);
    if(!empty($get_record)){
    return view('admin.pages.editcatfaq',['get_record'=>$get_record], ['head' => 'Edit Category Faq']);
    }else{
    return redirect()->action('admin\CatFaqController@faq');
    }
    }
    
    public function updatefaq(Request $request){
    $validator = Validator::make($request->all(),[
    'cat_id'  => 'required',
    'title'    => 'required',
    ]); 
    if(!$validator->passes()){
    return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
    }else{
    $data   = $request->all();
    $update_record = CatFaq::find($data['id']);
    if(!empty($update_record)){
    $update_record->update($data);
    $update_record->where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
    $update_record->where('id', '=', $update_record->id)->update(['sort_order' => $request->sort_order+1]); 
    return response()->json(['success'=>1, 'msg'=>'Record updated successfully','datas'=>$data]);
    }
}
}
public function faqdelete($id){
$record = CatFaq::find($id);	
if(!empty($record)){
$record->delete();
return response()->json(['status'=>'Record deleted successfully.']);
} else {
return response()->json(['status'=>'deleted failed.']);
}
}
	
}
 ?>