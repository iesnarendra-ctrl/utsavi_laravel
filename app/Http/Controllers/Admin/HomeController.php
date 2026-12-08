<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\EnquiryFilter;

class HomeController extends Controller
{
public function index(){
    // Dashboard counts (added 2026-12-04). Every block is optional so the dashboard can never break.
    $enquiries = [];
    try {
        $enquiries[] = ['label' => 'Website enquiries (contact, product and quick enquiry forms)', 'counts' => EnquiryFilter::counts('contact_enquiries'), 'url' => route('admin.general.enquiry')];
        $enquiries[] = ['label' => 'Home page enquiries (old form)', 'counts' => EnquiryFilter::counts('home_enquiries'), 'url' => route('admin.common.enquiry')];
        $enquiries[] = ['label' => 'Cart orders', 'counts' => EnquiryFilter::counts('orders'), 'url' => null];
    } catch (\Throwable $e) { report($e); }
    $blogCounts = null;
    try {
        if (\App\Models\Blog::hasPublishColumns()) { $blogCounts = BlogController::statusCounts(); }
    } catch (\Throwable $e) { report($e); }
    return view('admin.dashboard', compact('enquiries', 'blogCounts'));
}
}
