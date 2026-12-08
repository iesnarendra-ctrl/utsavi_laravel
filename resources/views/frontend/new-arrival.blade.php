@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>New Arrival</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li class="active">New Arrival</li></ul>
</div>
</div>


<section class="inner">

<div class="container">

<div class="our-company">

 

<h1>New Arrival</h1>

<p>{!! $contant->description !!}

</p>

</div>



 

@if(!$arrivals->isEmpty())

<div class="row"> 

@foreach($arrivals as $product)

<div class="col-md-4">

<div class="productBox">

<a href="{{ url('product/'.$product->slug_url) }}">

<div class="row">

<div class="col-9">

<h3>{{$product->title}}</h3>

{{-- <p>Desk Organiser</p> --}}

</div>

<div class="col-3"><p><i class="fa fa-rupee"></i>{{$product->price}}</p></div>

</div>

<div class="pimg">

<img loading="lazy" src="<?= (isset($product->image))?asset("product_images/$product->image"):asset('images/nocat_img.jpg') ?>" alt="{{ $product->alt_tag ?: ($product->title ?? '') }}" />

</div>

</a>

</div>

</div>

@endforeach  

</div>

@endif
@include('frontend.includes.commonform')

</div>

</section> 

 @endsection