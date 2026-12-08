<?php
namespace App\Http\Controllers;
use App\Models\Contant;
use App\Models\Gcat;
use App\Models\Gallery;
use App\Models\Video;

class PhotoController extends Controller
{
public function photos(){
$contant = Contant::where('title', 7)->first();   
$gcats = Gcat::where('status',1)->orderBy('sort_order','ASC')->get();
$galleries = Gallery::where('status',1)->orderBy('sort_order','ASC')->get();
return view('frontend.photos',compact('gcats','contant','galleries'));
}

public function videos(){
$contant = Contant::where('title', 8)->first();    
$videos = Video::where('status',1)->get();  
return view('frontend.videos',compact('videos','contant'));
}
}
