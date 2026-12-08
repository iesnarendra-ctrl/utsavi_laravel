@php

$topcategories = App\Models\ProductCategory::where('status',1)->where('parent_id', 0)->orderBy('sort_order','ASC')->limit(10)->get();

@endphp





<header class="header d-none d-sm-block">

<div class="header-inner">

<div class="container">

<div class="row">

<div class="col-lg-4">



<nav class="navbar navbar-default">

<div class="navbar-collapse">

<ul id="nav" class="nav menu navbar-nav">

<?php /*?> <li><a href="{{ url('page/about-us') }}">About Us</a> </li><?php */?>

<li><a href="{{route('products')}}">Collection  </a>

<li><a href="{{route('new-arrival')}}">New Arrivals </a> </li>

<?php /*?> 

@if(!$topcategories->isEmpty())

<ul class="dropdown">

@foreach($topcategories as $cates)    

<li><a href="{{ url('products/'.$cates->slug_url) }}">{{$cates->title}}</a></li>

@endforeach

</ul>

@endif

<?php */?>

 



<li class="d-block d-sm-none"><a href="{{route('order-with-uthsavi')}}">How to Order </a></li>   

<li class="d-block d-sm-none"><a href="{{route('contact-us')}}">Contact </a></li>

</ul> 

</div> 

</nav>

</div>

<div class="col-lg-4">

<div class="logo">

<a href="{{route('index')}}">Uthsavi</a><p>An Artisan Collection</p>

</div>

</div>

<div class="col-lg-4">

<!-- social -->

<div class="content">

<ul>

 

<li>

<a class="" href="{{route('order-with-uthsavi')}}">

How to Order</a>

</li>

<li class="">

<a class="" href="{{route('contact-us')}}">

Contact Us</a>

</li>

</ul>

</div>

</div>

</div>

</div>

</div>

</header>



<header class="header d-block d-sm-none"> 

<div class="header-inner">

<div class="container">

<div class="row">

<div class="col-lg-4 col-12"> 

<div class="logo">

<a href="{{route('index')}}">Uthsavi</a><p>An Artisan Collection</p>

</div>

<div class="mobile-menu"></div>

</div>

<div class="col-lg-8 col-12">

<div class="header-menu">

<div class="container">

<div class="row">

<div class="col-12">

<nav class="navbar navbar-default">

<div class="navbar-collapse">

<ul id="nav" class="nav menu navbar-nav">

<li><a href="{{ url('page/about-us') }}">About </a> </li>

<li><a href="{{route('products')}}">Collection </a></li>

<li><a href="{{route('new-arrival')}}">New Arrivals</a></li>

<li><a href="{{url('page/order-with-uthsavi')}}">How To Order</a></li>

<li><a href="{{route('contact-us')}}">Contact Us</a></li>

</ul> 

</div> 

</nav>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</header> 





<!--<header>-->

<!--<div class="container-fluid"> -->

<!--<div class="row align-items-center">-->

<!--<div class="col-sm-3 col-10">-->

<!--<div class="logo">-->

<!--<a href="{{route('index')}}"><img src="{{asset('images/logo.jpg')}}" /></a></div>-->

<!--</div>-->

<!--<div class="col-sm-8 col-12">-->

<!--<div class="header-nav d-none  d-sm-block">-->

<!--<ul>-->

<!--<li><a href="{{ url('page/about-us') }}">About Us</a></li>-->

<!--<li><a href="{{route('products')}}">Collection</a></li>-->

<!--<li><a href="{{route('new-arrival')}}">New Arrivals</a></li>-->

<!--<li><a href="{{url('page/order-with-uthsavi')}}">How To Order</a></li>-->

<!--<li><a href="{{route('contact-us')}}">Contact Us</a></li>-->

<!--</ul>-->

<!--</div>-->

<!--</div>-->

<!--<div class="col-sm-1 col-2 nav">-->

<!--<input type='checkbox' id='toggle' style='display:none;'>-->

<!--<label class='toggle-btn toggle-btn__cross' for='toggle'>-->

<!--<div class="bar"></div> -->

<!--<div class="bar"></div>-->

<!--<div class="bar"></div>-->

<!--</label>-->

<!--<nav>-->

<!--<div class="nav_wrap">-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-5 offset-md-1"> <ul>-->

<!--<li><a href="{{route('index')}}">Home</a></li>-->

<!--<li><a href="{{ url('page/about-us') }}">About Us</a></li>-->

<!--<li><a href="{{ url('products') }}"> Collection</a></li> -->

<!--<li><a href="{{route('new-arrival')}}">New Arrival</a></li>              -->

<!--<li><a href="{{route('testimonials')}}">Testimonial</a></li> -->

<!--</ul>-->

<!--</div>-->

<!--<div class="col-md-5">-->

<!--<ul> -->

<!--<li><a href="{{route('photos')}}">Gallery</a></li>-->

<!--<li><a href="{{route('videos')}}">Videos</a></li> -->

<!--<li><a href="{{route('blog')}}">Blog</a></li>-->

<!--<li><a href="{{route('contact-us')}}">Contact Us</a></li>-->

<!--</ul>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</nav>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</header> -->

<!-- End Header -->   