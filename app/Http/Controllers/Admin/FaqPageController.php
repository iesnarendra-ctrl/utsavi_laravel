<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Blog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\Helpers;

class FaqPageController extends Controller{
   
   public function getproductfaq($id)
    {
    $faqdata = Product::find($id);
    $catfaq = $faqdata->page_faqs()->orderBy('sort_order','ASC')->get();
    return view('admin.pages.addproductfaq',['data' => $faqdata,'catfaq' => $catfaq,'head' => 'Add Product Faq']);
    }
    
     public function getblogfaq($id)
    {
    $faqdata = Blog::find($id);
    $catfaq = $faqdata->page_faqs()->orderBy('sort_order','ASC')->get();
    return view('admin.pages.addblogfaq',['data' => $faqdata,'catfaq' => $catfaq,'head' => 'Add Blog Faq']);
    }
     
 
 
}
 ?>