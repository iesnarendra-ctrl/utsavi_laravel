<ul class="nav">
<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#banner" aria-expanded="false" aria-controls="banner">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Banner Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/banner/create')) ? 'show' : '' }} {{ (request()->is('admin/banner')) ? 'show' : '' }}" id="banner">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.banner.create') }}">Add Banner</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.banner') }}">All Banners</a></li>
</ul>
</div>
</li>
<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#contant" aria-expanded="false" aria-controls="contant">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Content Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/contant/create')) ? 'show' : '' }} {{ (request()->is('admin/contant')) ? 'show' : '' }}" id="contant">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.contant.create') }}">Add Content</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.contant') }}">All Content</a></li>
</ul>
</div>
</li>
<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#cms" aria-expanded="false" aria-controls="cms">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">CMS Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/cms/create')) ? 'show' : '' }} {{ (request()->is('admin/cms')) ? 'show' : '' }}" id="cms">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.cms.create') }}">Add CMS Page</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.cms') }}">All CMS Pages</a></li>
</ul>
</div>
</li>
<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#category" aria-expanded="false" aria-controls="category">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Product Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/category/create')) ? 'show' : '' }} {{ (request()->is('admin/category')) ? 'show' : '' }} {{ (request()->is('admin/product/create')) ? 'show' : '' }} {{ (request()->is('admin/product')) ? 'show' : '' }} " id="category">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.category.create') }}">Add Category</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.category') }}">All Categories</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.product.create') }}">Add Product</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.product') }}">All Products</a></li>
</ul>
</div>
</li>


<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#gallery" aria-expanded="false" aria-controls="gallery">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Gallery Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/gcat/create')) ? 'show' : '' }} {{ (request()->is('admin/gcat')) ? 'show' : '' }} {{ (request()->is('admin/gallery/create')) ? 'show' : '' }} {{ (request()->is('admin/gallery')) ? 'show' : '' }} " id="gallery">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.gcat.create') }}">Add Category</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.gcat') }}">All Categories</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.gallery.create') }}">Add Gallery</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.gallery') }}">All Gallery</a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#blog" aria-expanded="false" aria-controls="blog">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Blog Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/blogcat/create')) ? 'show' : '' }} {{ (request()->is('admin/blogcat')) ? 'show' : '' }} {{ (request()->is('admin/blog/create')) ? 'show' : '' }} {{ (request()->is('admin/blog')) ? 'show' : '' }} " id="blog">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.blogcat.create') }}">Add Category</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.blogcat') }}">All Categories</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.blog.create') }}">Add Blog</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.blog') }}">All Blogs</a></li>
</ul>
</div>
</li>
 
<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#video" aria-expanded="false" aria-controls="video">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Video Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/video/create')) ? 'show' : '' }} {{ (request()->is('admin/video')) ? 'show' : '' }}" id="video">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.video.create') }}">Add Video</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.video') }}">All Videos</a></li>
</ul>
</div>
</li>
 
<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#testimonial" aria-expanded="false" aria-controls="testimonial">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Testimonial Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/testimonial/create')) ? 'show' : '' }} {{ (request()->is('admin/testimonial')) ? 'show' : '' }}" id="testimonial">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.testimonial.create') }}">Add Testimonial</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.testimonial') }}">All Testimonials</a></li>
</ul>
</div>
</li> 

<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#faq" aria-expanded="false" aria-controls="faq">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">FAQ Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/faq/create')) ? 'show' : '' }} {{ (request()->is('admin/faq')) ? 'show' : '' }}" id="faq">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.faq.create') }}">Add FAQ</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.faq') }}">All FAQs</a></li>
</ul>
</div>
</li> 


<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#general" aria-expanded="false" aria-controls="general">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">General Master</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/general/create')) ? 'show' : '' }} {{ (request()->is('admin/resize')) ? 'show' : '' }}" id="general">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.general.enquiry') }}">Enquiry</a></li>    
    
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.general.create') }}">Add General</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.general') }}">All General</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.resize.createsize') }}">All Sizes</a></li>
</ul>
</div>
</li>   

<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#authors" aria-expanded="false" aria-controls="authors">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">Authors</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ request()->is('utpanel/authors*') ? 'show' : '' }}" id="authors">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.authors.create') }}">Add Author</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.authors') }}">All Authors</a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#seotools" aria-expanded="false" aria-controls="seotools">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">SEO Tools</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse" id="seotools">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.redirection.create') }}">Add Redirection</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.redirection') }}">All Redirections</a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#change" aria-expanded="false" aria-controls="change">
<i class="typcn typcn-th-small-outline menu-icon"></i>
<span class="menu-title">User Settings</span>
<i class="menu-arrow"></i>
</a>
<div class="collapse {{ (request()->is('admin/changepassword/create')) ? 'show' : '' }}" id="change">
<ul class="nav flex-column sub-menu">
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.changepassword.create') }}">Change Password</a></li>
<li class="nav-item"> <a class="nav-link" href="{{ route('admin.logout') }}" onclick="event.preventDefault();
document.getElementById('admin-form').submit();">Logout User</a></li>
</ul>
</div>
</li>
 </ul>