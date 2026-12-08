<?php
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogcatController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ChangePasswordController;
use App\Http\Controllers\Admin\CkeditorController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\ContantController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FaqCatController;
use App\Http\Controllers\Admin\FaqPageController;
use App\Http\Controllers\Admin\GeneralController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GcatController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ResizeImageController;
use App\Http\Controllers\Admin\RedirectionController;
use App\Http\Controllers\Admin\AuthorController as AdminAuthorController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\StatesController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\User\CartPageController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeProductController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Artisan;
 

 
Route::get('/dashboard', function () {
return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// 2026-12-05: public /clear-cache route removed (owner approved) - anyone could clear the cache.


Route::get('/',[IndexController::class,'index'])->name('index');
Route::post('/contact',[AboutController::class,'sendcontact'])->name('contact.send'); 
Route::get('/testimonials',[IndexController::class,'testimonials'])->name('testimonials');
Route::get('/page/{id}',[AboutController::class,'aboutus']);
Route::get('/photos',[PhotoController::class,'photos'])->name('photos');
Route::get('/videos',[PhotoController::class,'videos'])->name('videos');
Route::get('/the-artisans-process',[AboutController::class,'artisansprocess'])->name('the-artisans-process');
Route::get('/order-with-uthsavi',[AboutController::class,'orderwithuthsavi'])->name('order-with-uthsavi');
Route::get('/our-workshop',[AboutController::class,'ourworkshop'])->name('our-workshop');
Route::get('/wholesale-export',[AboutController::class,'wholesaleexport'])->name('wholesale-export');


Route::get('/products',[HomeProductController::class,'categories'])->name('products');
Route::get('/products/{id}',[HomeProductController::class,'subcategories']);
Route::get('/product/{pid}',[HomeProductController::class,'productdetails']);
Route::get('/new-arrival',[HomeProductController::class,'NewArrival'])->name('new-arrival');
Route::get('/corporate-social-responsibility',[AboutController::class,'csr'])->name('corporate-social-responsibility');
Route::get('/quality-process',[AboutController::class,'quality'])->name('quality-process');

Route::get('/blog',[BlogsController::class,'blogs'])->name('blog');
Route::get('/blog/{id}',[BlogsController::class,'blogdetail']);
Route::get('/blogs/{id}',[BlogsController::class,'blogbycates']);
Route::get('/sitemap.xml',[SitemapController::class,'index'])->name('sitemap');
Route::get('/image-sitemap.xml',[SitemapController::class,'images'])->name('sitemap.images');
Route::get('/author/{slug}',[AuthorController::class,'show'])->name('author.show');
Route::get('/contact-us',[AboutController::class,'ContactUs'])->name('contact-us');

Route::get('/product/view/modal/{id}',[IndexController::class, 'ProductViewAjax']);
Route::post('/cart/data/store/{id}',[CartController::class, 'AddToCart']);
Route::get('/mycart',[CartPageController::class, 'MyCart'])->name('mycart');
Route::get('/user/get-cart-product',[CartPageController::class, 'GetCartProduct']);
Route::get('/user/cart-remove/{rowId}',[CartPageController::class, 'RemoveCartProduct']);
Route::get('/cart-increment/{rowId}',[CartPageController::class, 'CartIncrement']);
Route::get('/cart-decrement/{rowId}',[CartPageController::class, 'CartDecrement']);

Route::get('/minicart/product-remove/{rowId}',[CartController::class, 'RemoveMiniCart']);
 
Route::post('/search', [IndexController::class, 'ProductSearch'])->name('product.search');
Route::post('/filter/product', [HomeProductController::class, 'FilterProducts'])->name('filter.product');
Route::get('/faqs',[IndexController::class,'faqs'])->name('faqs');
 
  
Route::get('/admin/dashboard', function () {
return view('admin.dashboard');
})->middleware(['auth:admin', 'verified'])->name('admin.dashboard.legacy'); // renamed 2026-12-05: name clashed with utpanel dashboard, blocked route:cache

require __DIR__.'/adminauth.php';


Route::namespace('Admin')->prefix('utpanel')->name('admin.')->group(function(){
Route::middleware('admin')->group(function(){    
Route::get('dashboard',[HomeController::class,'index'])->name('dashboard');
Route::get('/', [HomeController::class,'index'])->name('admin.home');
Route::get('/banner',[BannerController::class,'banner'])->name('banner');
Route::get('/banner/create',[BannerController::class,'create'])->name('banner.create');
Route::post('/banner/store',[BannerController::class,'store'])->name('banner.store');
Route::get('/banner/changeStatus',[BannerController::class,'changeStatus']);
Route::get('/banner/edit/{id}',[BannerController::class,'edit'])->name('banner.edit');
Route::patch('/banner/update',[BannerController::class,'update'])->name('banner.update');
Route::get('/banner/delete/{id}',[BannerController::class,'delete'])->name('banner.delete');

Route::get('/contant',[ContantController::class,'contant'])->name('contant');
Route::get('/contant/create',[ContantController::class,'create'])->name('contant.create');
Route::post('/contant/store',[ContantController::class,'store'])->name('contant.store');
Route::get('/contant/changeStatus',[ContantController::class,'changeStatus']);
Route::get('/contant/edit/{id}',[ContantController::class,'edit'])->name('contant.edit');
Route::patch('/contant/update',[ContantController::class,'update'])->name('contant.update');
Route::get('/contant/delete/{id}',[ContantController::class,'delete'])->name('contant.delete');

Route::get('/cms',[CmsController::class,'cms'])->name('cms');
Route::get('/cms/create',[CmsController::class,'create'])->name('cms.create');
Route::post('/cms/store',[CmsController::class,'store'])->name('cms.store');
Route::get('/cms/changeStatus',[CmsController::class,'changeStatus']);
Route::get('/cms/edit/{id}',[CmsController::class,'edit'])->name('cms.edit');
Route::patch('/cms/update',[CmsController::class,'update'])->name('cms.update');
Route::get('/cms/delete/{id}',[CmsController::class,'delete'])->name('cms.delete');
Route::get('/cms/commonenquiry',[CmsController::class,'commonenquiry'])->name('common.enquiry');
Route::get('/cms/commondelete/{id}',[CmsController::class,'commondelete'])->name('common.delete');

Route::get('/general',[GeneralController::class,'general'])->name('general');
Route::get('/general/create',[GeneralController::class,'create'])->name('general.create');
Route::post('/general/store',[GeneralController::class,'store'])->name('general.store');
Route::get('/general/changeStatus',[GeneralController::class,'changeStatus']);
Route::get('/general/edit/{id}',[GeneralController::class,'edit'])->name('general.edit');
Route::patch('/general/update',[GeneralController::class,'update'])->name('general.update');
Route::get('/general/delete/{id}',[GeneralController::class,'delete'])->name('general.delete');
Route::get('/general/enquiry',[GeneralController::class,'generalenquiry'])->name('general.enquiry');
Route::get('/general/enquiry/delete/{id}',[GeneralController::class,'generaldelete'])->name('general.enquiry.delete'); // 2026-12-07: was a duplicate of /general/delete/{id}, so deleting a General record deleted a contact enquiry instead
 
Route::get('/category',[ProductCategoryController::class,'category'])->name('category');
Route::get('/category/create',[ProductCategoryController::class,'create'])->name('category.create');
Route::post('/category/store',[ProductCategoryController::class,'store'])->name('category.store');
Route::get('/category/changeStatus',[ProductCategoryController::class,'changeStatus']);
Route::get('/category/edit/{id}',[ProductCategoryController::class,'edit'])->name('category.edit');
Route::patch('/category/update',[ProductCategoryController::class,'update'])->name('category.update');
Route::get('/category/delete/{id}',[ProductCategoryController::class,'delete'])->name('category.delete');

Route::get('/product',[ProductController::class,'product'])->name('product');
Route::get('/product/create',[ProductController::class,'create'])->name('product.create');
Route::post('/product/store',[ProductController::class,'store'])->name('product.store');
Route::get('/product/changeStatus',[ProductController::class,'changeStatus']);
Route::get('/product/edit/{id}',[ProductController::class,'edit'])->name('product.edit');
Route::patch('/product/update',[ProductController::class,'update'])->name('product.update');
Route::get('/product/delete/{id}',[ProductController::class,'delete'])->name('product.delete');
Route::get('/product/getimages/{id}',[ProductController::class,'getimages'])->name('product.getimages');
Route::post('/product/addimages', [ProductController::class,'addimages'])->name('product.addimages');
Route::get('/product/imgdelete/{id}',[ProductController::class,'imgdelete'])->name('product.imgdelete');
Route::get('/product/search',[ProductController::class,'search'])->name('product.search');
Route::post('/ckeditor/upload',[CkeditorController::class,'upload'])->name('ckeditor.upload');
Route::get('searchcolors', [ProductController::class, 'searchcolors'])->name('searchcolors');
Route::get('searchrelprods', [ProductController::class, 'searchrelprods'])->name('searchrelprods');

Route::get('/blogcat',[BlogcatController::class,'blogcat'])->name('blogcat');
Route::get('/blogcat/create',[BlogcatController::class,'create'])->name('blogcat.create');
Route::post('/blogcat/store',[BlogcatController::class,'store'])->name('blogcat.store');
Route::get('/blogcat/changeStatus',[BlogcatController::class,'changeStatus']);
Route::get('/blogcat/edit/{id}',[BlogcatController::class,'edit'])->name('blogcat.edit');
Route::patch('/blogcat/update',[BlogcatController::class,'update'])->name('blogcat.update');
Route::get('/blogcat/delete/{id}',[BlogcatController::class,'delete'])->name('blogcat.delete');
 
Route::get('/gcat',[GcatController::class,'gcat'])->name('gcat'); 
Route::get('/gcat/create',[GcatController::class,'create'])->name('gcat.create'); 
Route::post('/gcat/store',[GcatController::class,'store'])->name('gcat.store');
Route::get('/gcat/changeStatus',[GcatController::class,'changeStatus']);
Route::get('/gcat/edit/{id}',[GcatController::class,'edit'])->name('gcat.edit');
Route::patch('/gcat/update',[GcatController::class,'update'])->name('gcat.update');
Route::get('/gcat/delete/{id}',[GcatController::class,'delete'])->name('gcat.delete');

Route::get('/gallery',[GalleryController::class,'gallery'])->name('gallery'); 
Route::get('/gallery/create',[GalleryController::class,'create'])->name('gallery.create'); 
Route::post('/gallery/store',[GalleryController::class,'store'])->name('gallery.store');
Route::get('/gallery/changeStatus',[GalleryController::class,'changeStatus']);
Route::get('/gallery/edit/{id}',[GalleryController::class,'edit'])->name('gallery.edit');
Route::patch('/gallery/update',[GalleryController::class,'update'])->name('gallery.update');
Route::get('/gallery/delete/{id}',[GalleryController::class,'delete'])->name('gallery.delete');

Route::get('/testimonial',[TestimonialController::class,'testimonial'])->name('testimonial'); 
Route::get('/testimonial/create',[TestimonialController::class,'create'])->name('testimonial.create'); 
Route::post('/testimonial/store',[TestimonialController::class,'store'])->name('testimonial.store');
Route::get('/testimonial/changeStatus',[TestimonialController::class,'changeStatus']);
Route::get('/testimonial/edit/{id}',[TestimonialController::class,'edit'])->name('testimonial.edit');
Route::patch('/testimonial/update',[TestimonialController::class,'update'])->name('testimonial.update');
Route::get('/testimonial/delete/{id}',[TestimonialController::class,'delete'])->name('testimonial.delete');



Route::get('/blog',[BlogController::class,'blog'])->name('blog');
Route::get('/blog/create',[BlogController::class,'create'])->name('blog.create');
Route::post('/blog/store',[BlogController::class,'store'])->name('blog.store');
Route::get('/blog/changeStatus',[BlogController::class,'changeStatus']);
Route::get('/blog/edit/{id}',[BlogController::class,'edit'])->name('blog.edit');
Route::patch('/blog/update',[BlogController::class,'update'])->name('blog.update');
Route::get('/blog/delete/{id}',[BlogController::class,'delete'])->name('blog.delete');
 
Route::get('/video',[VideoController::class,'video'])->name('video');
Route::get('/video/create',[VideoController::class,'create'])->name('video.create');
Route::post('/video/store',[VideoController::class,'store'])->name('video.store');
Route::get('/video/changeStatus',[VideoController::class,'changeStatus']);
Route::get('/video/edit/{id}',[VideoController::class,'edit'])->name('video.edit');
Route::patch('/video/update',[VideoController::class,'update'])->name('video.update');
Route::get('/video/delete/{id}',[VideoController::class,'delete'])->name('video.delete');
 

Route::get('/product/getproductfaq/{id}',[FaqPageController::class,'getproductfaq'])->name('product.getproductfaq');

Route::get('/blog/getblogfaq/{id}',[FaqPageController::class,'getblogfaq'])->name('blog.getblogfaq');


Route::get('/cat/getfaq/{id}',[FaqCatController::class,'getfaq'])->name('cat.getfaq');
Route::post('/cat/addfaq',[FaqCatController::class,'addfaq'])->name('cat.addfaq');
Route::get('/cat/faqdelete/{id}',[FaqCatController::class,'faqdelete'])->name('cat.faqdelete');
Route::get('/cat/editfaq/{id}',[FaqCatController::class,'editfaq'])->name('cat.editfaq');
Route::patch('/cat/updatefaq',[FaqCatController::class,'updatefaq'])->name('cat.updatefaq');

Route::get('/faq',[FaqController::class,'faq'])->name('faq'); 
Route::get('/faq/create',[FaqController::class,'create'])->name('faq.create'); 
Route::post('/faq/store',[FaqController::class,'store'])->name('faq.store');
Route::get('/faq/changeStatus',[FaqController::class,'changeStatus']);
Route::get('/faq/edit/{id}',[FaqController::class,'edit'])->name('faq.edit');
Route::patch('/faq/update',[FaqController::class,'update'])->name('faq.update');
Route::get('/faq/delete/{id}',[FaqController::class,'delete'])->name('faq.delete');

// Disabled 2026-12-04: CouponController does not exist (page gave 500). Route::get('/coupon',[CouponController::class,'coupon'])->name('coupon');
// Disabled 2026-12-04: CouponController does not exist (page gave 500). Route::get('/coupon/create',[CouponController::class,'create'])->name('coupon.create');
// Disabled 2026-12-04: CouponController does not exist (page gave 500). Route::post('/coupon/store',[CouponController::class,'store'])->name('coupon.store');
// Disabled 2026-12-04: CouponController does not exist (page gave 500). Route::get('/coupon/changeStatus',[CouponController::class,'changeStatus']);
// Disabled 2026-12-04: CouponController does not exist (page gave 500). Route::get('/coupon/edit/{id}',[CouponController::class,'edit'])->name('coupon.edit');
// Disabled 2026-12-04: CouponController does not exist (page gave 500). Route::patch('/coupon/update',[CouponController::class,'update'])->name('coupon.update');
// Disabled 2026-12-04: CouponController does not exist (page gave 500). Route::get('/coupon/delete/{id}',[CouponController::class,'delete'])->name('coupon.delete');
 
 
Route::get('/authors',[AdminAuthorController::class,'index'])->name('authors');
Route::get('/authors/create',[AdminAuthorController::class,'create'])->name('authors.create');
Route::post('/authors/store',[AdminAuthorController::class,'store'])->name('authors.store');
Route::get('/authors/edit/{id}',[AdminAuthorController::class,'edit'])->name('authors.edit');
Route::post('/authors/update/{id}',[AdminAuthorController::class,'update'])->name('authors.update');
Route::post('/authors/delete/{id}',[AdminAuthorController::class,'delete'])->name('authors.delete');

Route::get('/redirection',[RedirectionController::class,'redirection'])->name('redirection');
Route::get('/redirection/create',[RedirectionController::class,'create'])->name('redirection.create');
Route::post('/redirection/store',[RedirectionController::class,'store'])->name('redirection.store');
Route::get('/redirection/changeStatus',[RedirectionController::class,'changeStatus']);
Route::get('/redirection/edit/{id}',[RedirectionController::class,'edit'])->name('redirection.edit');
Route::patch('/redirection/update',[RedirectionController::class,'update'])->name('redirection.update');
Route::get('/redirection/delete/{id}',[RedirectionController::class,'delete'])->name('redirection.delete'); 
 
 
Route::get('/resize/createsize',[ResizeImageController::class,'createsize'])->name('resize.createsize');
Route::post('/resize/storesize',[ResizeImageController::class,'storesize'])->name('resize.storesize');
Route::patch('/resize/updatesize',[ResizeImageController::class,'updatesize']);
Route::get('/resize/editsize/{id}',[ResizeImageController::class,'editsize'])->name('resize.editsize');
Route::get('/resize/deletesize/{id}',[ResizeImageController::class,'deletesize'])->name('resize.deletesize');
// Disabled 2026-12-07: TagController does not exist (broke route:list / route:cache). Route::get('searchtags', [TagController::class, 'searchtags'])->name('searchtags');

Route::get('/changepassword/create',[ChangePasswordController::class,'create'])->name('changepassword.create');
Route::post('/changepassword/store',[ChangePasswordController::class,'store'])->name('changepassword.store');
});
});