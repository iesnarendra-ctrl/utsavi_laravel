@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>Photo Gallery</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li><a class="active">Photos</a></li>
 </ul>
</div>
</div>	
 

<section class="inner">

<div class="container">

<div class="page-title">

<div class="row">

<div class="col-md-6 mx-md-auto">

<h2>Gallery</h2>

<p>@if(!empty($contant->description))     

{!! strip_tags($contant->description) !!} 

@endif</p> 

</div>

</div>

</div>



<div class="ourwork-tab-wrap"> 

<ul id="tabs" class="nav nav-tabs" role="tablist">

<li class="nav-item">

<a id="tab-1" href="#pane-1" class="nav-link active" data-toggle="tab" role="tab">All</a>

</li>

@php($i=2)

@foreach($gcats as $gcat)

<li class="nav-item">

<a id="tab-{{$i}}" href="#pane-{{$i}}" class="nav-link" data-toggle="tab" role="tab">{{$gcat->title}}</a>

</li>

@php($i++)

@endforeach

</ul>



<div id="content" class="tab-content" role="tablist">

<div id="pane-1" class="card tab-pane fade show active" role="tabpanel" aria-labelledby="tab-1">

<div class="card-header" role="tab" id="heading-1">

<h5 class="mb-0">

<!-- Note: `data-parent` removed from here -->

<a data-toggle="collapse" href="#collapse-1" aria-expanded="true" aria-controls="collapse-1">

All

<i class="fa fa-angle-down"></i>

</a>

</h5>

</div>

    

<!-- Note: New place of `data-parent` -->

<div id="collapse-1" class="collapse show" data-parent="#content" role="tabpanel" aria-labelledby="heading-1">

<div class="card-body new-card-body">

<div class="events">  

<div class="row">  

@foreach($galleries as $gallery)

<div class="col-md-4"> 

<div class="single-event">

<div class="head">

<img loading="lazy" src="{{ asset('gallery_images/'.$gallery->image) }}" alt="{{ $gallery->alt_tag ?: ($gallery->title ?? '') }}">

<a href="{{ asset('gallery_images/'.$gallery->image) }}" data-fancybox="photo" class="btn"><i class="fa fa-search"></i></a>   

</div> 

</div>

</div>

@endforeach

</div>

</div>

</div>

</div>

</div> 





@php($it=2)

@foreach($gcats as $gcat)

<div id="pane-{{$it}}" class="card tab-pane fade" role="tabpanel" aria-labelledby="tab-{{$it}}">

<div class="card-header" role="tab" id="heading-{{$it}}">

<h5 class="mb-0">

<!-- Note: `data-parent` removed from here -->

<a data-toggle="collapse" href="#collapse-{{$it}}" aria-expanded="true" aria-controls="collapse-{{$it}}">

{{$gcat->title}}

<i class="fa fa-angle-down"></i>

</a>

</h5>

</div>



<!-- Note: New place of `data-parent` -->

<div id="collapse-{{$it}}" class="collapse show" data-parent="#content" role="tabpanel" aria-labelledby="heading-{{$it}}">

<div class="card-body new-card-body">

<div class="events">  

<div class="row">  

@foreach($gcat->galleriesbycates as $gall)

<div class="col-md-4"> 

<div class="single-event">

<div class="head">

<img loading="lazy" src="{{ asset('gallery_images/'.$gall->image) }}" alt="{{ $gall->alt_tag ?: ($gall->title ?? '') }}">

<a href="{{ asset('gallery_images/'.$gall->image) }}" data-fancybox="photo" class="btn"><i class="fa fa-search"></i></a>   

</div> 

</div>

</div>

@endforeach

</div>

</div>

</div>

</div>

</div> 

@php($it++)

@endforeach

</div>

</div>

</div>

</section>

@endsection