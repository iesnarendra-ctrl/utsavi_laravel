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
<li class="active">The Artisan's Process</li></ul>
</div>
</div>


<section class="inner">

<div class="container">

<div class="our-company">

 

<h1>The Artisan's Process</h1>
@if(!empty($contant->description))
<p>{!! $contant->description !!}
@endif
</p>

</div>



 
 @include('frontend.includes.commonform')


</div>

</section> 

 @endsection