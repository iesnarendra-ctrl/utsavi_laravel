@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>Video Gallery</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li class="active">Video Gallery</li></ul>
</div>
</div>
 

<section class="inner">

<div class="container">

<div class="page-title">

<div class="row">

<div class="col-md-6 mx-md-auto">

<h2>Video Gallery</h2>

<p>@if(!empty($contant->description))     

{!! strip_tags($contant->description) !!} 

@endif</p> 

</div>

</div>

</div>



@if(!$videos->isEmpty())

<div class="events">  

<div class="row">

@foreach($videos as $gallery)    

<div class="col-md-4"> 

<div class="single-event">

<div class="embed-responsive embed-responsive-16by9">

<img loading="lazy" src="{{ asset('video_images/'.$gallery->image) }}" alt="{{ $gallery->alt_tag ?: ($gallery->title ?? '') }}">

<a href="https://www.youtube.com/embed/{{$gallery->video_url}}" data-fancybox="photo" rel="media-gallery" class="btn"><i class="fa fa-play"></i></a>

</div> 

</div> 

</div>

@endforeach

</div>



</div>

@endif

</div>

</section>

@endsection