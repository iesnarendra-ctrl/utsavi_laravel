<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gcat;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Helpers\GeneralHelper;
class GcatController extends Controller{

public function create(){
return view('admin.pages.addgcat', ['head' => 'Add Gallery Category']);
}
public function store(Request $request){
$validator = Validator::make($request->all(),[
'title'         => 'required',
]); 
if(!$validator->passes()){
return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
}else{
$data   = $request->all();
$user = Gcat::create($data);
Gcat::where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
Gcat::where('id', '=', $user->id)->update(['sort_order' => $request->sort_order+1]); 
if($user){
return response()->json(['status'=>1, 'msg'=>'Record created successfully']);
}
}
}
public function gcat(){
$gcats = Gcat::orderBy('sort_order', 'ASC')->get();
return view('admin.pages.gcat',compact('gcats'),['head' => 'Gallery Category']);
}
 
public function edit($id){
$get_record= Gcat::find($id);
if(!empty($get_record)){
return view('admin.pages.addgcat',compact('get_record'),['head' => 'Edit Gallery Category']);
}else{
return redirect()->action('admin\GcatController@gcat');
}
}

public function update(Request $request){
$validator = Validator::make($request->all(),[
'title'         => 'required',
]); 
if(!$validator->passes()){
return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
}else{
$values = [
'title'=>$request->title,
];
$data   = $request->all();
$get_record = Gcat::find($data['id']);
if(!empty($get_record)){
$get_record->update($data);
$get_record->where('sort_order', '>', $request->sort_order)->update(['sort_order' => DB::raw('sort_order + 1')]);
$get_record->where('id', '=', $get_record->id)->update(['sort_order' => $request->sort_order+1]); 
}
if($get_record){
return response()->json(['status'=>1, 'msg'=>'Record updated successfully']);
}
}
}
public function delete($id){
$get_record = Gcat::find($id);
if(!empty($get_record)){
$get_record->delete();
return response()->json(['status'=>'Record deleted successfully.']);
} else {
return response()->json(['status'=>'Record deleted failed.']);
}
}

public function changeStatus(Request $request)  {
$result=GeneralHelper::status($request->input('id'),$request->input('status'),$request->input('table'));
if($result){
return response()->json(['success'=>'Status change successfully.']);
} else {
return response()->json(['failed'=>'Status failed.']);
}
}

}
?>