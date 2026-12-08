
@extends('layouts.nav')
@section('content')
<div class="home-slider"> 
 <?php /*?><div class="col-md-1 d-none  d-sm-block">
@if(!empty($general->social_data))  
<ul class="social-left clearfix"> 					    
@foreach(json_decode($general->social_data) as $instdt)  
<li><a href="{{$instdt->social_url}}"><i class="fab fa-{{$instdt->social_icon}}"></i></a></li>
@endforeach
</ul>
@endif
</div><?php */?>
 
<?php /*?><div class="fullwrap_video fullwrap_video2">
<video id="myvideo" width="100%" height="auto" autoplay="" loop="" muted="" controls="" playsinline="" disablepictureinpicture="" oncontextmenu="return false;" preload="auto" controlslist="nofullscreen nodownload noremoteplayback noplaybackrate foobar">
<source src="{{asset('images/slider.mp4')}}" type="video/mp4">
</video>
</div><?php */?>
@if(!$sliders->isEmpty())
<div class="slider-active"> 
@foreach($sliders as $banner)
<div class="single-slider">
@php $__isz = (!empty($banner->image) && is_file(public_path('banner_images/'.$banner->image))) ? @getimagesize(public_path('banner_images/'.$banner->image)) : false; @endphp<img fetchpriority="high" @if($__isz) width="{{ $__isz[0] }}" height="{{ $__isz[1] }}" style="height:auto" @endif src="<?= (isset($banner->image))?asset("banner_images/$banner->image"):''; ?>" alt="{{ $banner->alt_tag ?: ($banner->title ?? '') }}" class="img-fullwidth" /> 
</div> 
@endforeach
</div>
@endif
</div>

<div class="who-we-are">
<div class="vline d-none d-sm-block"></div>
<div class="container">
<div class="row">
<div class="col-lg-3">
<div class="sec-head">
<h1>Welcome to<Br><span>Uthsavi</span></h1>
</div>
</div>
<div class="col-lg-6">
@if(!empty($aboutus))
<div class="cont">
<p>{!! Str::words($aboutus->description, 102) !!}<br><br>
<a href="{{ url('page/'.$aboutus->slug_url) }}">Know More <i class="fa fa-angle-right"></i></a></p> 
</div>
@endif
</div>
<div class="col-lg-3">
<div class="states">
<ul class="rest">
    <li>
        <h2>Expert Craftsmanship</h2>
        <p>Skilled artisans<br> create unique pieces.</p>
    </li>
    <li>
        <h2>Personalized Design</h2>
        <p>Customized<br> solutions to fit your style.</p>
    </li>
    <li>
        <h2>Sustainable Practices</h2>
        <p>Eco-friendly<br> materials and processes.</p>
    </li>
</ul>
</div>
</div>
</div>
</div>
</div>
 


<div class="product-why">
<div class="container">

@if(!$categories->isEmpty())
<div class="imagination-product">
<div class="row">
<div class="col-md-3"> 
<h2>Imagination Into Reality</h2>
</div>
<div class="col-md-9">
<div class="row">
@foreach($categories as $cates)
<div class="col-md-4 col-6">
<div class="single-product">
<a href="{{ url('products/'.$cates->slug_url) }}">
@php $__csz = (!empty($cates->image) && is_file(public_path('category_images/'.$cates->image))) ? @getimagesize(public_path('category_images/'.$cates->image)) : false; @endphp<img @if($__csz) width="{{ $__csz[0] }}" height="{{ $__csz[1] }}" style="height:auto" @endif src="<?= (isset($cates->image))?asset("category_images/$cates->image"):asset('images/no_image.jpg') ?>" alt="{{ $cates->alt_tag ?: ($cates->title ?? '') }}" class="img-fullwidth" /> 
<h3>{{$cates->title}}</h3>
</a>
</div>
</div>
@endforeach
</div>
</div>
</div>
</div>
@endif


</div>
</div>


@if(!$products->isEmpty())
<div class="product-range">
<div class="container">
<p class="text-center text-uppercase mb-0">Best in Range</p>
<h2>Discover Our Collection	</h2>
<div class="row">
@foreach($products as $prods)    
<div class="col-md-3 col-6">
<div class="prbox">
<a href="{{ url('product/'.$prods->slug_url) }}">
<img loading="lazy" src="<?= (isset($prods->image))?asset("product_images/$prods->image"):asset('images/no_image.jpg') ?>" alt="{{ $prods->alt_tag ?: ($prods->title ?? '') }}" />
<h3>{{$prods->title}}</h3>
<?php /*?><p>Rs. {{$prods->price}}</p><?php */?>
</a>
</div>
</div>
@endforeach
</div>
</div>
</div>
@endif


<div class="product-why">
<div class="container">
@if(!empty($whyuthsavi))   
<div class="why-utshavi">
<div class="wu">
<div class="row flex-row-reverse">
<div class="col-md-7">
<video width="100%" height="auto" autoplay="autoplay" loop="loop"  muted controls  defaultMuted playsinline  oncontextmenu="return false;"  preload="auto">
    <source src="images/why-video.mp4" type="video/mp4">
</video>
<?php /*?><img src="<?= (isset($whyuthsavi->image))?asset("cms_images/$whyuthsavi->image"):''; ?>" alt="{{ $whyuthsavi->alt_tag ?: ($whyuthsavi->title ?? '') }}" class="img-fullwidth"><?php */?>
</div>
<div class="col-md-5">
<div class="whytext">
<div>
<h2>Why<br>
<span>Uthsavi</span></h2>
<p>{!! Str::words($whyuthsavi->description, 40) !!} </p>
<div class="button">
<a class="btn" href="page/about-us">Know More</a>
<?php /*?><a class="btn" href="{{ url('page/'.$whyuthsavi->slug_url) }}">Know More</a><?php */?>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
@endif
</div>
</div>


@if(!empty($upliftment))   
<?php /*?><section class="social-uplift">
<div class="container">
<div class="row">
<div class="col-md-9">
<img loading="lazy" src="<?= (isset($upliftment->image))?asset("cms_images/$upliftment->image"):''; ?>" alt="{{ $upliftment->alt_tag ?: ($upliftment->title ?? '') }}"  class="img-fullwidth"/>
</div>
<div class="col-md-3">
<div class="socialtext">
<div class="st">
<h2>{{$upliftment->title}}</h2>
<p>{!! Str::words($upliftment->description, 37) !!} <br><br>

<a href="{{ url('page/'.$upliftment->slug_url) }}">Know More <i class="fa fa-angle-right"></i></a></p> 

</div>
</div>
</div>
</div>
<</div>
</section><?php */?>
@endif

<div class="il">
<div class="container">
<div class="row">
    <div class="col-md-6">
        @if(!empty($upliftment))  
<div class="lonely"> 
<div class="lonely-in">
<div class="border">
<h3>{{$upliftment->title}}</h3> 
 
<div class="lbox">
<div class="row">
<div class="col-4">
<img loading="lazy" src="<?= (isset($upliftment->image))?asset("cms_images/$upliftment->image"):''; ?>" alt="{{ $upliftment->alt_tag ?: ($upliftment->title ?? '') }}"  class="img-fullwidth"/>
</div>
<div class="col-8">
<a href="{{ url('page/'.$upliftment->slug_url) }}">
<p>{!! Str::words(strip_tags($upliftment->description), 45) !!}    </p>
</a>
<div class="button">
<a class="btn" href="{{ url('page/'.$upliftment->slug_url) }}">Know More</a>
</div>
</div>
</div>
</div>  
   
</div>
</div> 
</div>
@endif
</div>
    <div class="col-md-6">@if(!$blogs->isEmpty())
<div class="lonely"> 
<div class="lonely-in">
<div class="border">
<h3>IN THE NEWS</h3>
<div class="news-slider">
@foreach($blogs as $blog)
<div class="lbox">
<div class="row">
<div class="col-4">
<img loading="lazy" src="<?php echo asset("blog_images/".$blog->image."")?>" alt="{{ $blog->alt_tag ?: ($blog->title ?? '') }}">
</div>
<div class="col-8">
<a href="{{url('blog/'.$blog->slug_url)}}">
<h4>{{Str::words($blog->title, 5)}}</h4>
<p>{{ date_format(date_create($blog->blog_date),'d M Y') }} | Read more... </p>
</a>
</div>
</div>
</div>  
@endforeach 
</div>
</div>
</div> 
</div>
@endif</div>
</div>
</div>
</div>


<div class="faqs"> 
<div class="container">   
<?php /*?><h6>Faq</h6>
<h2>Frequently Asked Questions</h2><?php */?>  
<hr>
<div class="content ofhide">  
<h3>An In-Depth Guide to Custom-Made Furniture Manufacturing With Uthsavi</h3>
<p>
Custom-made furniture is uniquely crafted to meet the specific needs and preferences of each customer. At Uthsavi, we specialize in designing and manufacturing custom-made furniture tailored to your exact specifications. Unlike mass-produced pieces, our custom-made furniture offers unique designs, personalized finishes and tailored dimensions, ensuring that each piece fits perfectly into your space.

Whether you're looking to buy premium solid wood furniture online in Jaipur, or seeking bespoke modern furniture that matches your style, Uthsavi makes it easy to find the perfect pieces for your home or office. Our expertly crafted furniture is designed to elevate the aesthetics and functionality of your environment, providing lasting value that enhances any room.
</p>

<strong>What Materials Are Commonly Used in Custom-Made Furniture?</strong>
<p>At Uthsavi, we use only the finest materials to create custom furniture that is durable, functional and visually appealing. Some of the common materials we use in our bespoke furniture include:</p>
<ul>
  <li>Wood: Hardwoods such as oak, maple, walnut and cherry are used for their beauty and strength. We also offer softwoods like pine and cedar for specific design needs, so you can buy wooden furniture online in Jaipur.</li>
  <li>Metal: Steel, aluminium and iron are incorporated for modern, industrial looks and are often used for frames, legs and accents.</li>
  <li>Glass: Tempered glass is used for tabletops, cabinet doors and decorative elements, adding elegance to contemporary designs.</li>
  <li>Upholstery Fabrics: We offer a wide range of upholstery materials such as leather, velvet and linen, perfect for sofas, chairs and cushions, combining comfort and style.</li>
  <li>Veneers: Thin layers of wood are applied to the surface of furniture, providing the look of solid wood at a fraction of the cost.</li>
  <li>Recycled Materials: We are committed to sustainability and use eco-friendly options like reclaimed wood and repurposed metals for environmentally-conscious designs.</li>
</ul>
<p>Each material is carefully selected to match the design vision, ensuring the final piece meets your exact needs and enhances the overall look of your space.</p>

 
<strong>Why Choose Custom-Made Furniture Over Mass-Produced Options?</strong>
<p >Choosing custom-made and luxury furniture online in Jaipur over mass-produced options comes with several distinct advantages. At Uthsavi, we provide made-to-order furniture that is specifically designed for you, ensuring the perfect fit for your space. You get to choose every detail, from the materials and finishes to the style, creating a truly personalized piece.</p>
<p >The craftsmanship behind custom-made furniture ensures superior quality and durability. Unlike mass-produced furniture, which often uses low-quality materials, our bespoke pieces are built to last, offering exceptional value. Additionally, we prioritize sustainability in our design and manufacturing processes, making our custom-made furniture an eco-friendly choice. Investing in custom-made furniture from Uthsavi means you&rsquo;ll have a unique, high-quality addition to your home or office.</p>


<strong>How Can You Collaborate with Designers for Custom-Made Furniture?</strong>
<p>Collaborating with the Uthsavi design team is simple and enjoyable. Here&rsquo;s how the process works:</p>
<ul>
  <li>
    <p><strong>Initial Consultation:</strong> Share your vision and requirements with our designers. Whether you're looking for a bed, sofa, chairs, dining table and many more we will listen to your needs and offer creative solutions.</p>
  </li>
  <li>
    <p><strong>Design Process:</strong> Our designers will create detailed sketches and 3D models of your furniture, allowing you to visualize the final product before it&rsquo;s crafted. So you can buy luxury designer furnitures Jaipur, India.</p>
  </li>
  <li>
    <p><strong>Personalization:</strong> We offer a wide range of customization options, including materials, finishes and dimensions, to ensure your furniture fits seamlessly into your space.</p>
  </li>
  <li>
    <p><strong>Crafting and Delivery: </strong>Once you approve the design, our expert craftsmen begin creating your custom furniture. After completion, we will ship it directly to your location, ensuring it arrives in perfect condition.</p>
  </li>
</ul>
<p>By working closely with Uthsavi, you can create bespoke furniture that perfectly aligns with your personal style and enhances the functionality of your home or office.</p>


<strong>What Trends Are Influencing Custom-Made Furniture Design?</strong>
<p>Several trends are shaping the world of custom-made furniture and we at Uthsavi are keeping pace with these innovations:</p>
<ul>
  <li>
    <p><strong>Minimalist Designs: </strong>Clean lines and simple forms are in demand, focusing on functionality and efficient use of space.</p>
  </li>
  <li>
    <p><strong>Natural Materials:</strong> More customers are opting for eco-friendly materials like reclaimed wood and bamboo, making sustainable design a priority.</p>
  </li>
  <li>
    <p><strong>Multifunctional Pieces:</strong> Space-saving furniture, such as storage beds or extendable dining tables, is increasingly popular for smaller homes and apartments.</p>
  </li>
  <li>
    <p><strong>Customization Options:</strong> With the growing demand for personalized designs, we offer extensive customization, allowing you to choose colors, fabrics and finishes that suit your interior decor.</p>
  </li>
  <li>
    <p><strong>Smart Furniture:</strong> Technology-driven features, such as built-in charging ports and adjustable functionalities are becoming a major part of furniture design.</p>
  </li>
  <li>
    <p><strong>Artisanal Craftsmanship:</strong> Handcrafted details and traditional techniques are highly valued for their uniqueness and the authenticity they bring to custom designs.</p>
  </li>
</ul>
<p>These trends demonstrate the shift towards creating sustainable, functional, and highly personalized furniture that enhances modern living spaces.</p>


<strong>How Do You Ensure Quality in Custom-Made Furniture Manufacturing?</strong>
<p>At Uthsavi, quality is at the heart of everything we do. From selecting premium materials to our meticulous design and crafting processes, we ensure every piece of custom-made furniture meets the highest standards. Our skilled craftsmen take great care to ensure precision in measurements, structural integrity, and finish quality.</p>
<p>Each piece of furniture undergoes thorough inspections at various stages of production. Whether it&rsquo;s a sofa, bed, chair, almirah or dining table, we guarantee that each item is built to last and will exceed your expectations in both beauty and functionality.</p>



<strong>What Are the Environmental Advantages of Custom-Made Furniture?</strong>
<p>When you choose custom-made furniture from Uthsavi, you are not only investing in a unique piece but also making a sustainable choice. Some of the key environmental advantages include:</p>
<ul>
  <li>
    <p><strong>Sustainable Materials:</strong> We prioritize the use of eco-friendly materials like reclaimed wood and FSC-certified lumber, reducing environmental impact.</p>
  </li>
  <li>
    <p><strong>Reduced Waste:</strong> Custom furniture manufacturing generates less waste since materials are tailored to fit the specific design requirements.</p>
  </li>
  <li>
    <p><strong>Durability and Longevity:</strong> Our furniture is designed to last longer than mass-produced alternatives, reducing the need for frequent replacements and lowering overall waste.</p>
  </li>
  <li>
    <p><strong>Local Production:</strong> We craft all our custom-made furniture locally in Jaipur, reducing transportation emissions and supporting local craftsmanship.</p>
  </li>
</ul>

 
<strong>How Does Custom-Made Furniture Add Value to Interior Design?</strong>
<p>Custom-made furniture from Uthsavi adds unparalleled value to any interior design project. With made-to-order furniture, you can create pieces that not only fit perfectly in your space but also enhance its functionality and aesthetic appeal. Whether you're looking for bespoke furniture, our furniture pieces are designed to be focal points that elevate the entire room.</p>
<p>Additionally, custom furniture offers superior craftsmanship, which ensures longevity and durability, making your investment worthwhile for years to come. At Uthsavi, we also offer modern furniture designs that can easily adapt to any contemporary or traditional home, allowing you to create a unique living environment that reflects your personality and style.</p>

 

<p>Uthsavi provides the finest premium custom made furniture designed to meet your specific needs. Whether you wish to buy premium solid wood furniture online in Jaipur or order modern furniture that aligns with your vision, we are here to bring your ideas to life.</p>
By choosing Uthsavi, you&rsquo;re not just buying furniture; you&rsquo;re investing in quality craftsmanship, personalized designs and lasting functionality. Contact us today to start your journey towards a more stylish and functional space with custom-made furniture, manufactured in Jaipur that is delivered directly to your location.
<more class="">...Read More</more></div>
<h2>Frequently Asked Questions</h2>
<div class="faq-content">
@include('frontend.includes.faqList')
</div>
</div>
</div>


@endsection					 
