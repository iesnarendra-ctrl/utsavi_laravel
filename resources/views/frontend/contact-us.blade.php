@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->image))?asset("contant_images/$contant->image"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->image))?asset("contant_images/$contant->image"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>Contact</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li class="active">Contact Us</li></ul>
</div>
</div>


<section class="inner contact-wrapper">

<div class="container"> 

<div class="row">

<div class="col-md-10 mx-md-auto">

<div class="contact-section">

<div class="row">

<div class="col-md-6">

<div class="cimg">

@php $__ci = @getimagesize(public_path('images/contact.jpg')); @endphp<img src="{{asset('images/contact.jpg')}}" class="img-fullwidth" alt="Contact Uthsavi" @if($__ci) width="{{ $__ci[0] }}" height="{{ $__ci[1] }}" style="height:auto" @endif />

</div>

</div>

<div class="col-md-6">

<div class="ctxt">

<h1 class="heading1">Contact Uthsavi </h1>

<p>Contact us for any queries or requests.</p>

<div class="form-content"> 

<form method="POST" class="contact_form mb-3" autocomplete="off" id="quickid" action="{{route('contact.send')}}">

<input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">

<div class="row">

<div class="col-sm-6">

<div class="form-group">  

<input type="text" name="name" id="name" class="form-control" placeholder="Name"> 

<span class="text-danger error-text name_error" id="name_error"></span>

</div> 

</div>

<div class="col-sm-6">

<div class="form-group"> 

<input type="text" name="email" id="email" class="form-control" placeholder="Email"> 

<span class="text-danger error-text email_error" id="email_error"></span>

</div> 

</div>  

</div>



<div class="row"> 

<div class="col-sm-6"> 

<div class="form-group">  

<input type="text" name="phone" id="phone" class="form-control" placeholder="Contact">

<span class="text-danger error-text phone_error" id="phone_error"></span>

</div>

</div> 

<div class="col-sm-6"> 

<div class="form-group">  

<input type="text" name="city" id="city" class="form-control" placeholder="City">

<span class="text-danger error-text city_error" id="city_error"></span>

</div>

</div> 

</div>



<div class="row">

<div class="col-sm-12">

<div class="form-group"> 

<textarea name="messages" id="messages" rows="2" placeholder="How Can We Help?"></textarea>

</div>



<div class="form-group"> 

<div class="g-recaptcha" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired" data-sitekey="{{ config('services.recaptcha.key') ?: env('GOOGLE_RECAPTCHA_KEY') }}"></div>

@if ($errors->has('g-recaptcha-response'))

<span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>

@endif

<span class="text-danger error-text g-recaptcha-response_error"> </span>

</div>

</div>

</div>



<div class="row">

<div class="col-sm-12">

<div class="form-group"> 

<input type="hidden" class="form-control" name="page_url" id="page_url" value="{{url()->current()}}">

<button class="btn " id="quickid" type="submit" id="reservationid">Send</button>

</div>

</div>

</div>

</form>

</div> 

<p>{{ strip_tags($general->address) }}</p>

<p>{{ $general->email }}</p>



<p>{{ $general->open_hours }}</p>



<p>{{ $general->phone }}</p>

<p><b>Our Worsshop:</b> Bhankrota Jaipur</p>

</div>

</div>

</div>

</div>

</div>

</div> 





</div>

<div class="cmap">

<!--@if($general->gmap) -->

<!--<iframe src="{{ $general->gmap }}"  width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>-->

<!--@endif-->

</div>

</section> 



@endsection