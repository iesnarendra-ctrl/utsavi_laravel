<?php

namespace App\Http\Controllers\Admin;
use App\Models\Redirection;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class RedirectionController extends Controller
{
public function create(){
return view('admin.pages.addredirection', ['head' => 'Add Redirection']);
}
public function store(Request $request){
$validator = Validator::make($request->all(),[
'old_url'         => 'required',
'new_url'         => 'required',
]); 
if(!$validator->passes()){
return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
}else{
$data   = $request->all();
$user = Redirection::create($data);
if($user){
return response()->json(['status'=>1, 'msg'=>'Record created successfully']);
}
}
}
public function redirection(){
$datas = Redirection::orderBy('id', 'DESC')->get();
return view('admin.pages.redirection',compact('datas'),['head' => 'Url Redirections']);
}
public function edit($id){
$get_record= Redirection::find($id);
if(!empty($get_record)){
return view('admin.pages.addredirection',compact('get_record'), ['head' => 'Edit Redirection']);
}else{
return redirect()->action('admin\RedirectionController@redirection');
}
}
public function update(Request $request){
$validator = Validator::make($request->all(),[
'old_url'         => 'required',
'new_url'         => 'required',
]); 
if(!$validator->passes()){
return response()->json(['status'=>0, 'error'=>$validator->errors()->toArray()]);
}else{
$data   = $request->all();
$get_record = Redirection::find($data['id']);
if(!empty($get_record)){
$get_record->update($data);
}
if($get_record){
return response()->json(['status'=>1, 'msg'=>'Record updated successfully']);
}
}
}
public function delete($id){
$get_record = Redirection::find($id);
if(!empty($get_record)){
$get_record->delete();
return response()->json(['status'=>'Record deleted successfully.']);
} else {
return response()->json(['status'=>'Record failed.']);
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
