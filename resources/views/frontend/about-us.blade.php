@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($info->banner))?asset("cms_images/$info->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($info->banner))?asset("cms_images/$info->banner"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>{{$info->title}}</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->


<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a> / </li> 
<li class="active">{{$info->title}} </li></ul>
</div>
</div>


<section class="inner">

<div class="container">

<div class="our-company">

<p>Our Company</p>

<h1>{{$info->title}}</h1>

<p>{!! $info->description !!}

</p>

</div>





@if($info->slug_url=='about-us')

<div class="missionvisionwrap">

<div class="row">

<div class="col-md-6">

<div class="missiontextwrap wow animate__ animate__fadeInUp misafbfbg" style="visibility: visible; animation-name: fadeInUp;">

<div class="missioninnner mistxtshow">

<h2 class="hdtag2 mscolor">MISSION</h2>

<p class="mistext">{!! $mission->description !!} </p>

</div>

</div>

</div>

<div class="col-md-6">

<div class="visiontextwrap wow animate__ animate__fadeInUp visafbfbg" style="visibility: visible; animation-name: fadeInUp;">

<div class="visioninnner vistxtshow">

<h2 class="hdtag2 vscolor">VISION</h2>

<p class="mistext">{!! $vision->description !!}  </p>

</div>

</div>

</div>

</div>

</div>





<div class="our-company">

<div class="row">

<div class="col-md-6">

<div class="logo-black">

<img src="{{asset('images/logo-black.webp')}}" />

</div>

<p>The Woods</p>

<h2>About Owner</h2>

<p>{!! $owner->description !!} 

</p>

</div>

<div class="col-md-6">

@if(!empty($owner->image))    

<img src="<?= (isset($owner->image))?asset("contant_images/$owner->image"):asset('') ?>" class="img-fullwidth" />

@endif

</div>

</div>





</div>





<div class="why-company">

<h2>Why Choose   Uthsavi for Your Dream Home</h2>



<div class="row">

 {!! $whywood->description !!} 
<?php /*?><div class="col-md-6">
	<ul>
		<li>
			<h3>Unique & Inimitable Furniture</h3>
			<p>Every piece is considered a work of art, handcrafted with meticulous attention to detail, ensuring it reflects your individual style and personality.</p>
		</li>
		<li>
			<h3>Bespoke Designs</h3>
			<p>They create furniture specifically designed to fit your space, style, and story, offering a truly personalized touch.</p>
		</li>
		<li>
			<h3>Luxury & Quality</h3>
			<p>The company is committed to creating spectacular luxury spaces using time-tested methods, real wood, and uncompromised quality materials.</p>
		</li>
		<li>
			<h3>Classic to Contemporary</h3>
			<p>They offer a wide range of styles to suit your taste, from classic to contemporary furniture pieces.</p>
		</li>
	</ul>
</div>

<div class="col-md-6">
	<ul>
		<li>
			<h3>Sustainable & Local</h3>
			<p>They prioritize locally-sourced materials and employ methods honed over generations, promoting a sustainable approach.</p>
		</li>
		<li>
			<h3>Eclectic & Innovative Design</h3>
			<p>Their in-house design team collaborates with regional artists to create a distinct and innovative style that sets them apart.</p>
		</li>
		<li>
			<h3>Personalized Service</h3>
			<p>They take pride in curating personalized luxury interiors that blend your vision with their expertise, challenging conventions and creating unique spaces.</p>
		</li>
		<li>
			<h3>Timeless Expertise</h3>
			<p>Their commitment to quality and craftsmanship ensures each piece is not only beautiful but built to last.</p>
		</li>
	</ul>
</div><?php */?>

</div>





</div>

@endif



</div>

</section> 

 @endsection