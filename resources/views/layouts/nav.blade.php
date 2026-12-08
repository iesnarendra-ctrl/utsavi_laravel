<!DOCTYPE html>
<html class="no-js" lang="en">
<head> 
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="google-site-verification" content="Mc9x1eZokOMqHf0TnGCBO39BtTvNVEHGLYfRNxD7H8Y"> 
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"> 
@include('frontend.includes.metanames')
<link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
<link rel="stylesheet" href="{{asset('styles/bootstrap.min.css')}}"> 
<link rel="stylesheet" href="{{asset('styles/font-awesome.min.css')}}">  
<link rel="stylesheet" href="{{asset('styles/owl.carousel.min.css')}}">
<link rel="stylesheet" href="{{asset('styles/owl.theme.default.min.css')}}"> 
<link rel="stylesheet" href="{{asset('styles/jquery.fancybox.min.css')}}" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="{{asset('styles/jquery.fancybox.min.css')}}"></noscript>  
<link rel="stylesheet" href="{{asset('styles/animate.min.css')}}"> 
<link rel="stylesheet" href="{{asset('styles/slicknav.min.css')}}"> 
<link rel="stylesheet" href="{{asset('styles/normalize.css')}}">
<link rel="stylesheet" href="{{asset('styles/style.css')}}">
<link rel="stylesheet" href="{{asset('styles/responsive.css')}}">
<link rel="stylesheet" href="{{asset('styles/toastr.css')}}" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="{{asset('styles/toastr.css')}}"></noscript> 
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

 
<script async src="https://www.googletagmanager.com/gtag/js?id=G-981CG2NY2R"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-981CG2NY2R');
</script>
<script>
        function myFunction() {
		var dots = document.getElementById("dots");
		var moreText = document.getElementById("more");
		var btnText = document.getElementById("myBtn");
		
		if (dots.style.display === "none") {
		dots.style.display = "inline";
		btnText.innerHTML = "[+]";
		moreText.style.display = "none";
		} else {
		dots.style.display = "none";
		btnText.innerHTML = "[-]";
		moreText.style.display = "inline";
		}
		} 
        </script>
</head>
<body>	
 
	 
@include('frontend.common.header')

@yield('content')

@include('frontend.common.footer')

 
<script src="{{asset('jquery/jquery.min.js')}}"></script>
<script src="{{asset('jquery/toastr.min.js')}}" async></script>
<script>
/* Speed 2026-12-05: reCAPTCHA loads on the visitor's first interaction (scroll, touch, mouse, key, focus) instead of on page load. */
(function(){var done=false;function load(){if(done)return;done=true;var s=document.createElement('script');s.src='https://www.google.com/recaptcha/api.js';s.async=true;s.defer=true;document.head.appendChild(s);['scroll','touchstart','mousemove','keydown','focusin','click'].forEach(function(e){window.removeEventListener(e,load,true);});}['scroll','touchstart','mousemove','keydown','focusin','click'].forEach(function(e){window.addEventListener(e,load,{capture:true,passive:true});});})();
</script>
<script src="{{asset('jquery/quick_enquiry.js')}}?v=20261204"></script>
<script src="{{asset('jquery/jquery-migrate.min.js')}}"></script> 
<script src="{{asset('jquery/popper.min.js')}}"></script>
<script src="{{asset('jquery/01.js')}}"></script>
<script src="{{asset('jquery/banner.js')}}"></script> 
<script src="{{asset('jquery/bootstrap.min.js')}}"></script> 
{{-- removed 2026-12-05 (speed): jquery/jquery.stellar.min.js was not used --}}
{{-- removed 2026-12-05 (speed): jquery/particles.min.js was not used --}}
<script src="{{asset('jquery/facnybox.min.js')}}"></script> 
{{-- removed 2026-12-05 (speed): jquery/jquery.magnific-popup.min.js was not used --}}
{{-- removed 2026-12-05 (speed): jquery/masonry.pkgd.min.js was not used --}}
<script src="{{asset('jquery/circle-progress.min.js')}}"></script> 
<script src="{{asset('jquery/owl.carousel.min.js')}}"></script> 
<script src="{{asset('jquery/waypoints.min.js')}}"></script> 
<script src="{{asset('jquery/slicknav.min.js')}}"></script>  
<script src="{{asset('jquery/easing.min.js')}}"></script> 
<script src="{{asset('jquery/wow.min.js')}}"></script> 
{{-- removed 2026-12-05 (speed): jquery/jquery.scrollUp.min.js was not used --}}
{{-- duplicate wow.min.js removed 2026-12-05 --}}
<script>
wow = new WOW(
{
boxClass:     'wow',      // default
animateClass: 'animated', // default
offset:       0,          // default
mobile:       true,       // default
live:         true        // default
}
)
wow.init();
</script>   
<script src="{{asset('jquery/main.js')}}?v=20261205"></script> 
<script>
$(document).ready(function () {
var element, index;
element = document.getElementsByClassName("content");
for (index = 0; index < element.length; ++index) {
obj = element[index];
if (obj.scrollHeight > obj.clientHeight) {
$(obj).on('click', function (event) {
$(this).toggleClass("ofhide");
if ($(this).find("more").text() == "...Read More") {
$(this).find("more").addClass("less").text("Read Less");
} else { $(this).find("more").removeClass("less").text("...Read More"); }

});
} else { $(obj).find("more").hide(); }
}
});
</script>
<script>
/* reCAPTCHA callbacks (recaptchaCallback / recaptchaExpired) live in jquery/quick_enquiry.js.
   The old 5-second auto-reset was removed: it cleared the tick before visitors could submit. */
</script>
</body>
</html>