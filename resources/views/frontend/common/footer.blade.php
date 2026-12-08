@php

$topcategories = App\Models\ProductCategory::where('status',1)->where('parent_id', 0)->orderBy('sort_order','ASC')->limit(5)->get();

@endphp



<footer class="footer section"> 

<div class="footer-top">

<div class="container">

<div class="row">





<div class="col-lg-3 col-12">

<!-- Useful Links -->

<div class="single-widget useful-links">

<h2>Discover  Uthsavi</h2>

<ul> 
<li><a href="{{ url('page/about-us') }}">About Us</a></li>
<li><a href="{{ url('products') }}">Collection</a></li> 
<li><a href="{{ url('blog') }}">Blog</a></li>  
<li><a href="{{route('testimonials')}}">Testimonial </a></li> 
<li><a href="{{route('the-artisans-process')}}">The Artisan's Process </a></li>
<li><a href="{{route('wholesale-export')}}">Wholesale & Export </a></li>
<li><a href="{{route('our-workshop')}}">Inside the Workshop </a></li>
<li><a href="{{ url('contact-us') }}">Contact Us</a></li>  

</ul>

</div>

<!--/ End Useful Links -->

</div>







<div class="col-lg-3 col-12">

<!-- Useful Links -->

@if(!$topcategories->isEmpty())

<div class="single-widget useful-links">

<h2>Collections</h2>

<ul>

@foreach($topcategories as $topcates)  

<li><a href="{{ url('products/'.$topcates->slug_url) }}"><span class="menu-title">{{$topcates->title}}</span></a></li>

@endforeach
<li><a href="{{ url('products') }}">more</a></li> 

</ul>

</div>

@endif

<!--/ End Useful Links -->

</div> 



<div class="col-lg-3 col-12">

<!-- Useful Links -->

<div class="single-widget useful-links">

<h2>Follow Us</h2> 

@if(!empty(GeneralHelper::Generals()->social_data))   

<ul class="social">

@foreach(json_decode(GeneralHelper::Generals()->social_data) as $instdt)  

<li><a href="{{$instdt->social_url}}"><i class="fab fa-{{$instdt->social_icon}}"></i>{{$instdt->social_title}}</a></li>

@endforeach

</ul>

@endif

</div>

<!--/ End Useful Links -->

</div>





<div class="col-lg-3 col-12">

<!-- Useful Links -->

<div class="single-widget list">

<h2>GET IN TOUCH</h2>

<ul>

<li><a href="tel:{{GeneralHelper::Generals()->phone}}">{{GeneralHelper::Generals()->phone}}</a></li>

<li><a href="mailto:{{GeneralHelper::Generals()->email}}">{{GeneralHelper::Generals()->email}}</a></li>

<li>9:30 AM - 6:00 PM (IST)  </li>

<li>(MON - SAT) </li>

<li> {!! GeneralHelper::Generals()->address !!} </li>

</ul>

</div>

<!--/ End Useful Links -->

</div>


</div>



</div>

</div>

<!--/ End Footer Top -->



<!-- Footer Bottom -->

<div class="footer-bottom">

<div class="container"> 

<div class="bottom-head"> 

<div class="row">

<div class="col-md-12">

<div class="copyright">

<p>© Copyright {{ preg_replace('/\b20\d{2}\b(?!.*\b20\d{2}\b)/', date('Y'), (string) GeneralHelper::Generals()->copyright_text) ?: date('Y') }} <a href="{{route('index')}}">{{ GeneralHelper::Generals()->title }}</a>. All Rights Reserved</p>

</div>

</div>



</div> 



</div> 

</div>

</div>

<!--/ End Footer Bottom -->


<script>
    (function (w, d, s, u) {
    w.gbwawc = {
    url: u,
    options: {
            waId: "+91 9910971463",
            siteName: "Uthsavi",
            siteTag: "Available",
            siteLogo: "{{ asset('images/logo.jpg') }}",
            widgetPosition: "LEFT",
            triggerMessage: "",
            welcomeMessage: "Welcome to Uthsavi",
            brandColor: "#25D366",
            messageText: "I am interested to know more about ",
            replyOptions: ['Chat with Sales person'],
        },
    };
    var h = d.getElementsByTagName(s)[0],
    j = d.createElement(s);
    j.async = true;
    j.src = u + "/whatsapp-widget.min.js?_=" + Math.random();
    h.parentNode.insertBefore(j, h);
    })(window, document, "script", "https://waw.gallabox.com");
</script>


</footer>
        

