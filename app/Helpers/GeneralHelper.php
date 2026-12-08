<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
class GeneralHelper{

public static function Generals(){
return DB::table('generals')->where('id', 1)->first();
}

public static function getsize($title='') {
$array=array(1 => 'Banner',2 => 'Cms Page',3 => 'Category',4 => 'Product',5 => 'Logo',6 => 'Review');
if($title!="")
return $array[$title];
else
return $array;
}


public static function SubCategories($id=null){
return DB::table('product_categories')->where('parent_id', $id)->where('status', 1)->orderBy('sort_order','ASC')->get();
}



public static function multicatsvalids($eid,$catsid){
if($eid!=$catsid)
return true;
else
return false;
}

public static function getcontant($title=''){
$array= array(1 => 'Product Category',2 => 'Photo Gallery',3 => 'Video Gallery',4 => 'Contact us',5 => 'Testimonials',6 => 'Why The Woods by Uthsavi',7 => 'Blog',8 => 'Mission',9 => 'Vision',10 => 'New Arrival',11 => 'Search Products',12 => 'Owner',13 => 'FAQ',14 => 'The Artisans Process',15 => 'Order with Uthsavi',16 => 'Wholesale & Export',17 => 'Inside the Workshop');
if($title!="")
return $array[$title];
else
return $array;
}

public static function getfaqsection($title=''){
$array= array(1 => 'Home Page',2 => 'Product Category',3 => 'Photo Gallery',4 => 'Video Gallery',5 => 'Contact us',6 => 'Testimonials',7 => 'Why The Woods by Uthsavi',8 => 'Blog',9 => 'Mission',10 => 'Vision',11 => 'New Arrival',12 => 'Search Products',13 => 'Owner');
if($title!="")
return $array[$title];
else
return $array;
}

public static function sortfqOrderwhrids($id,$table,$field,$wid,$title,$sec,$orderpos='')
{
$positions=DB::table($table)->where($field,$wid)->where('sec_id',$sec)->orderBy('sort_order', 'ASC')->get();
$order_list=array(array(0,"First"));
$selected_pos=-1;
$default_position=$orderpos?$orderpos:"first"; 
foreach($positions as $position)
{
if($id==$position->id)
$selected_pos=count($order_list);
else	
$order_list[]=array($position->sort_order,'After '.$position->$title.'');
}
$selected_pos=($selected_pos==-1 && $default_position=='Last')?count($order_list):$selected_pos;
$lstcounter=1;
foreach($order_list as $ck => $cv)
{
echo "<option value='$cv[0]' ".(($selected_pos==$lstcounter)?" selected='selected' ":"").">$cv[1]</option>";
$lstcounter++;
}
} 	

public static function ConvertCurrency($amount = null){
if(@session()->get('currency')['code'] == 'USD'){
$value = round(session()->get('currency')['value']);
$converted= ($amount/$value);
return round($converted,2);
} else {
Session::forget('currency');
return round($amount,2);
}
}

public static function curIcons(){
if(isset(session()->get('currency')['code']) == 'USD'){
return 'usd';
} else {
return 'rupee';
}
}

public static function sortOrder($id,$table,$field,$title,$orderpos='')
{
$positions=DB::table($table)->orderBy('sort_order', 'ASC')->get();
$order_list=array(array(0,"First"));
$selected_pos=-1;
$default_position=$orderpos?$orderpos:"first";
foreach($positions as $position)
{
if($id==$position->$field)
$selected_pos=count($order_list);
else
$order_list[]=array($position->sort_order,'After '.$position->$title.'');
}
$selected_pos=($selected_pos==-1 && $default_position=='Last')?count($order_list):$selected_pos;
$lstcounter=1;
foreach($order_list as $ck => $cv)
{
echo "<option value='$cv[0]' ".(($selected_pos==$lstcounter)?" selected='selected' ":"").">$cv[1]</option>";
$lstcounter++;
}
}

public static function sortOrderwhrids($id,$table,$field,$wid,$title,$orderpos='')
{
$positions=DB::table($table)->where($field,$wid)->orderBy('sort_order', 'ASC')->get();
$order_list=array(array(0,"First"));
$selected_pos=-1;
$default_position=$orderpos?$orderpos:"first";
foreach($positions as $position)
{
if($id==$position->id)
$selected_pos=count($order_list);
else
$order_list[]=array($position->sort_order,'After '.$position->$title.'');
}
$selected_pos=($selected_pos==-1 && $default_position=='Last')?count($order_list):$selected_pos;
$lstcounter=1;
foreach($order_list as $ck => $cv)
{
echo "<option value='$cv[0]' ".(($selected_pos==$lstcounter)?" selected='selected' ":"").">$cv[1]</option>";
$lstcounter++;
}
}

public static function getimagesize($secid=null){
return DB::table('resize_images')->where('sec_id', $secid)->first();
}
public static function uploadimage($file=null,$dir=null,$sizid=null){
if(!empty($file)){
$size = self::getimagesize($sizid);
$file_arr       = explode(".", $file->getClientOriginalName());
$ext            = array_pop($file_arr);
$image          = Str::slug(implode(".",$file_arr),'-').'-'.time().'.'.$ext;
// Laravel 13 binds 'image' to its own Illuminate\Image manager, so call Intervention Image v2 directly (2026-12-05).
                $image_resize = (new \Intervention\Image\ImageManager(['driver' => 'gd']))->make($file->getRealPath());
$file->move(public_path('/').$dir.'/',$image);
if(!empty($size)){
$image_resize->resize($size->sec_width,$size->sec_height);
$image_resize->save(public_path($dir.'/'.$image));
}
return $image;
} else {
return null;
}
}

public static function uploadpdf($file=null,$dir=null){
if(!empty($file)){
$file_arr       = explode(".", $file->getClientOriginalName());
$ext            = array_pop($file_arr);
$image          = Str::slug(implode(".",$file_arr),'-').'-'.time().'.'.$ext;
$file->move(public_path('/').$dir.'/',$image);
return $image;
} else {
return null;
}
}

public static function status($id,$status,$table)  {
$get_query = DB::table($table)->where('id', $id)->update(['status' => $status]);
if($get_query) {
return true;
} else {
return false;
}
}
public static function match($first='',$second='')
{
if($first==$second)
return "selected";
}
}