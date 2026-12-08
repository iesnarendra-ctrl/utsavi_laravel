@extends('layouts.nav')

@section('content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!--@if(!isset($info)) -->

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>">-->

<!--@else-->

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($info->banner))?asset("tour_images/$info->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($info->banner))?asset("tour_images/$info->banner"):asset('images/inner_banner.jpg') ?>">-->

<!--@endif-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>@if(!empty($info)) {{$info->title}} @else Categories @endif  </h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->


<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li><a href="{{route('blog')}}">Blog</a></li>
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

<div class="col-md-6 mx-md-auto">

@if(!isset($info))

<h1>Uthsavi Blog</h1> 

@if(!empty($contant->description))

<p>{!! $contant->description !!}</p> 

@endif 

@else

<h2>{{$info->title}}</h2> 

@if(!empty($info->description))

<p>{!! $info->description !!}</p> 

@endif 

@endif

</div>

</div>

</div>

 
@if(!isset($info))

@include('frontend.pages.all_blogs')

@else

@include('frontend.pages.blog_by_cates')

@endif





@if(!isset($info))
<div class="faqs">
<div class="faq-content">
@include('frontend.includes.faqblogList')
</div>
</div>
@endif
</div>

</section> 

<div class="container">
@include('frontend.includes.commonform')
</div>

@endsection