@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>Testimonials</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li class="active">Testimonials</li></ul>
</div>
</div>

<section class="inner">

<div class="container">

<div class="our-company"> 

<h1>Testimonials</h1>

<p>{!! $contant->description !!}

</p>





<div class="row">

@foreach($testimonials as $reviews)

<div class="col-md-6">

<div class="testimonial">

<p class="description">

{!! strip_tags($reviews->description) !!}

</p>

<div class="testimonial-content">

<div class="pic">

<img src="<?= (isset($reviews->image))?asset("testimonial_images/$reviews->image"):asset('images/testimonial1.jpg') ?>">

</div>

<h3 class="title">{{ $reviews->title }} {{ $reviews->designation }}</h3>

</div>

</div>

</div>

@endforeach

</div> 

</div>



 



</div>

</section> 

 @endsection