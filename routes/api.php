<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public read API for the Next.js frontend (2026-12-07).
Route::get('/layout', [\App\Http\Controllers\Api\LayoutController::class, 'index']);
Route::get('/home', [\App\Http\Controllers\Api\HomeController::class, 'index']);
Route::get('/redirects', [\App\Http\Controllers\Api\RedirectController::class, 'index']);
Route::get('/collection', [\App\Http\Controllers\Api\CollectionController::class, 'index']);
Route::get('/collection/{slug}', [\App\Http\Controllers\Api\CollectionController::class, 'show']);
Route::get('/product/{slug}', [\App\Http\Controllers\Api\ProductController::class, 'show']);
Route::get('/product-slugs', [\App\Http\Controllers\Api\ProductController::class, 'slugs']);
Route::get('/page/{slug}', [\App\Http\Controllers\Api\PageController::class, 'show']);
Route::get('/page-slugs', [\App\Http\Controllers\Api\PageController::class, 'slugs']);
Route::get('/new-arrival', [\App\Http\Controllers\Api\NewArrivalController::class, 'index']);
Route::get('/content/{slug}', [\App\Http\Controllers\Api\ContentController::class, 'show']);
// Enquiry forms of the Next.js site (bot traps, spam filter, reCAPTCHA, save and mails: AboutController@sendcontact).
// throttle:enquiry = 3 a minute and 20 an hour per IP (RouteServiceProvider).
Route::post('/contact', [\App\Http\Controllers\AboutController::class, 'sendcontact'])->middleware('throttle:enquiry');
Route::get('/testimonials', [\App\Http\Controllers\Api\TestimonialController::class, 'index']);
Route::get('/blog', [\App\Http\Controllers\Api\BlogController::class, 'index']);
Route::get('/blog-slugs', [\App\Http\Controllers\Api\BlogController::class, 'slugs']);
Route::get('/blog/{slug}', [\App\Http\Controllers\Api\BlogController::class, 'show']);
Route::get('/blog-category-slugs', [\App\Http\Controllers\Api\BlogController::class, 'categorySlugs']);
Route::get('/blogs/{slug}', [\App\Http\Controllers\Api\BlogController::class, 'category']);
Route::get('/author-slugs', [\App\Http\Controllers\Api\BlogController::class, 'authorSlugs']);
Route::get('/author/{slug}', [\App\Http\Controllers\Api\BlogController::class, 'authorPage']);
Route::get('/faqs', [\App\Http\Controllers\Api\FaqController::class, 'index']);
Route::get('/photos', [\App\Http\Controllers\Api\GalleryController::class, 'photos']);
Route::get('/videos', [\App\Http\Controllers\Api\GalleryController::class, 'videos']);
// Sitemaps of the Next.js site (same lists as /sitemap.xml and /image-sitemap.xml, as paths)
Route::get('/sitemap', [\App\Http\Controllers\SitemapController::class, 'pagesJson']);
Route::get('/image-sitemap', [\App\Http\Controllers\SitemapController::class, 'imagesJson']);
