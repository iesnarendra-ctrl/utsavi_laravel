@extends('layouts.nav')

@section('content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li><a href="{{route('products')}}">Collection</a></li>
@if(!empty($info)) /
<li class="active">  {{$info->title}}</li>  
@endif 
</ul>
</div>
</div>	 



<section class="inner">

<div class="container">



<div class="page-title">

<div class="row">

<div class="col-md-12 mx-md-auto">

@if(!isset($info))

<h1>Solid Wood Furniture Collection</h1> 

@if(!empty($contant->description))

<p>{!! $contant->description !!}</p> 

@endif 

@else 

<h1>{{$info->title}}</h1> 


@endif

</div>

</div>

</div>



@if(!isset($info))

@include('frontend.pages.main_categories')

@else

@if(sizeof($info->subcategory))

@include('frontend.pages.sub_categories')

@else

<div class="row filter_data"></div>

<div class="row" id="list_view_product">

@include('frontend.pages.list_view_product')

</div>

<div class="ajax-loadmore-product text-center" style="display:none;">

<img src="{{asset('images/loading.svg')}}" style="width: 120px; height:120px;">

</div>

@endif 

@endif

 
@if(isset($info))

@if(!empty($info->description))

<p>{!! $info->description !!}</p> 

@endif 
 @endif 




@if(isset($info))    
@if(!$info->cat_faq->isEmpty())
@php
$__faqLd = ['@' . 'context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($info->cat_faq)->map(function ($f) { return ['@type' => 'Question', 'name' => trim(html_entity_decode(strip_tags((string) $f->title), ENT_QUOTES, 'UTF-8')), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $f->description), ENT_QUOTES, 'UTF-8')))]]; })->values()->all()];
@endphp
<script type="application/ld+json">{!! json_encode($__faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PARTIAL_OUTPUT_ON_ERROR) !!}</script>
<section class="mainfaq section"> 
<h2>Faq's</h2>
<div class="faq-content">
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true"> 
@php($key=1) @foreach($info->cat_faq as $faqlist)
<div class="panel panel-default {{$key==1?'active':''}}">
<!-- Single Faq -->
<div class="faq-heading" id="FaqTitle{{$key}}">
<div class="faq-title">
<a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#faq{{$key}}" aria-expanded="false">Q: {{$faqlist->title}}
</a>
</div>
</div>
<div id="faq{{$key}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="FaqTitle{{$key}}" style="">
<div class="faq-body">
<p>{!! $faqlist->description !!} </p>
</div>
</div>
<!--/ End Single Faq -->
</div>
@php($key++) @endforeach
</div>
</div> 
</section>
@endif 
@endif   

@if(!isset($info))
<div class="faqs">
<div class="faq-content">
@include('frontend.includes.faqcatList')
</div>
</div>
@endif

@include('frontend.includes.cta')

</div>

</section> 


<div class="seo-about">
@if(!isset($info))    
<div class="container">
<p>
    <strong>Premium Solidwood Furniture, Custom Crafted for Your Unique Spaces</strong><br>
    Welcome to UTHSAVI, your destination for premium solidwood furniture that blends timeless craftsmanship with modern aesthetics. We specialize in custom-crafted furniture that enhances your living and workspaces with luxury, comfort, and sustainability. As a proud Made in India brand, we provide a superior alternative to imported furniture, offering bespoke solutions tailored to your needs.<br><br>

With the largest collection of customizable wooden furniture in India, we bring you endless possibilities to personalize every piece according to your style preferences and space requirements. Whether you need furniture for your home, office, or hospitality space, UTHSAVI ensures that each creation is a perfect fit.<span id="dots">...</span><span id="more">


 <br>
<strong> Why Choose UTHSAVI?</strong><br>
 <strong>1. Premium Solidwood Furniture</strong><br>
At UTHSAVI, we use the finest solidwood such as teak, ashwood, and other sustainable materials. Designed for durability, our furniture is built to last, offering both aesthetic appeal and strength.<br><br>

<strong>2. Largest Collection of Customizable Wooden Furniture</strong><br>
We take pride in offering India’s most extensive range of customizable wooden furniture. Choose from a variety of designs, finishes, upholstery, and styles to create a piece that truly reflects your personality. Whether it’s a solidwood dining table, an elegant bed, or a luxurious armchair, we have it all.<br><br>

<strong>3. Sustainable Furniture for a Greener Future</strong><br>
Our commitment to sustainability is reflected in our responsible sourcing and eco-friendly manufacturing practices. We ensure minimal environmental impact while creating long-lasting furniture that enhances your space.<br><br>

<strong>4. Custom Furniture Designed for You</strong><br>
Every space is unique, and so are your furniture needs. UTHSAVI offers custom-made furniture, allowing you to define the design, size, material, and finishes to match your vision perfectly.<br><br>

<strong>5. Proudly Made in India</strong><br>
A celebration of Indian craftsmanship, UTHSAVI merges traditional woodworking techniques with modern technology, resulting in furniture that is both functional and aesthetically refined.<br><br>

<strong>6. Quick Delivery Across India</strong><br>
With a state-of-the-art facility in Pithampur (Madhya Pradesh), we ensure quick and efficient delivery across India, whether you're ordering from our ready stock or customizing a piece to perfection.<br><br>

<strong>7. A Decade of Expertise</strong><br>
With over 10 years of experience, UTHSAVI has built a reputation for excellence in crafting premium solidwood furniture. Our attention to detail and commitment to quality have made us a trusted choice for customers nationwide.<br><br>

<strong>8. A Superior Alternative to Imported Furniture</strong><br>
Experience the elegance of handcrafted Indian furniture that rivals global standards while supporting local artisans. With customization, sustainability, and faster delivery, UTHSAVI offers the best alternative to imported furniture.<br><br>

<strong>9. Exceptional Customer Service</strong><br>
From design consultation to post-sale support, our team is dedicated to providing an effortless furniture shopping experience. We help you select, customize, and create furniture that complements your lifestyle. <br><br>
<strong>Explore UTHSAVI’s Customizable Furniture Collection</strong><br>
.Living Room Furniture – Sofas, coffee tables, TV units, and accent chairs designed for elegance and comfort.<br>
.Dining Room Furniture – Customizable dining tables, chairs, and bar units to create an inviting dining experience.<br>
.Bedroom Furniture – Luxurious beds, nightstands, and wardrobes that blend functionality with style.<br>
.Office Furniture – Ergonomic desks, chairs, and storage solutions for a productive workspace.<br>
. Home Décor Accessories – Unique bookshelves, bar cabinets, and statement pieces to elevate your interiors.<br><br>


<strong>Sustainable, Custom Furniture for Modern Living</strong><br>
At UTHSAVI, we believe your furniture should be a reflection of your personality. Every piece is designed with craftsmanship, sustainability, and longevity in mind. Our expert designers work closely with you to create furniture that harmonizes with your space.<br><br>


<strong>Discover UTHSAVI’s Furniture Collection Online</strong><br>
While UTHSAVI does not offer direct online shopping, our website serves as a showcase for our premium furniture collection. Customers can explore our designs, submit an inquiry, and request customization options based on their specific requirements. Our team will assist you in bringing your vision to life with bespoke furniture tailored to your needs.<br><br>


<strong>Elevate Your Space with UTHSAVI’s Premium Custom Furniture</strong><br>
Whether you seek timeless elegance or contemporary sophistication, UTHSAVI has the perfect solidwood furniture for you. Our handcrafted pieces seamlessly integrate into your space, offering both aesthetic appeal and functional excellence. Begin your journey with UTHSAVI today and create a home that truly represents you.


</span><a onclick="myFunction()" id="myBtn">[+]</a></p>   

</div>
@endif
</div>

<!--<div class="container">-->
<!--@include('frontend.includes.commonform')-->
<!--</div>-->

<script>

function loadmoreProduct(page){
$.ajax({
type: "get",
url: "?page="+page,
beforeSend: function(response){
if(response == 0){    
$('.ajax-loadmore-product').show();
}
    
}
})
.done(function(data){
if (data == " ") {
$('.ajax-loadmore-product').hide();
return;
}
$('.ajax-loadmore-product').hide();
$('#list_view_product').append(data);
})
.fail(function(){
$('.ajax-loadmore-product').hide();
})
}

var page = 1;
$(window).scroll(function (){
if($(window).scrollTop() +$(window).height() >= $(document).height()-300){
page ++;
loadmoreProduct(page);
}
});

</script>

@endsection