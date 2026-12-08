@extends('layouts.nav')

@section('content')

<script src="{{asset('jquery/jquery.min.js')}}"></script>

<script src="{{asset('jquery/xzoom.min.js')}}"></script>

<link rel="stylesheet"  href="{{asset('styles/xzoom.css')}}" media="all">	

@php

$rprods = explode(',',@$info->rel_product)

@endphp

<?php /*?><div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($info->banner))?asset("tour_images/$info->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($info->banner))?asset("tour_images/$info->banner"):asset('images/inner_banner.jpg') ?>"><?php */?>

<?php /*?> <div class="container">

<div class="row">
<div class="col-md-12 text-left caption">
<h5>The Woods </h5>
<h1>@if(!empty($info)) {{$info->title}} @else Categories @endif  </h1>
</div>
</div>
</div> 
</div>	<?php */?>

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li><a href="{{route('products')}}">Collection</a></li>
@if(!empty($info)) /
<li class="active">  {{$info->title}}</li>  
@endif 
</ul>
</div>
</div>	 

<section class="inner">

<div class="container">


<div class="procat">

<div class="pro-catbg"> 

<div class="row"> 

<div class="col-md-6">
	<div class="product__details__text">
		<h1>{{ $info->title }}<br><small>{{ $info->product_code }}</small></h1>
		<h2>
        @if($info->discount != NULL)
        <i class="fa fa-rupee"></i> {{$info->ProductDiscount($info->price,$info->discount)}} <span>{{$info->price}}</span> 
        @else
        <i class="fa fa-rupee"></i> {{$info->price}}  (INR)<span></span> 
        @endif    
        
        <small>*Shipping & Taxes Extra</small></h2>
		
			<button type="button" class="btn btn-dark btn-lg mt-4 mb-2 img-fullwidth" data-toggle="modal" data-target="#exampleModal"> Enquire for Bespoke Options </button>
            
		<?php /*?>	<a href="#" class="btn btn-dark mt-2">Enquire the Bespoke Options</a>
			<?php */?>
            @if($info->short_desc) <div class="product__details__last__option"> {!!$info->short_desc!!} </div> @endif
				
				<div class="accordion" id="accordionExample">
					<div class="card">
						<div class="card-header" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"> <span class="title">Materials Craftsmanship </span> <span class="accicon"><i class="fa  fa-angle-down rotate-icon"></i></span> </div>
						<div id="collapseOne" class="collapse" data-parent="#accordionExample">
							<div class="card-body"> {!!$info->materials!!} </div>
						</div>
					</div>
					<div class="card">
						<div class="card-header collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"> <span class="title">Dimensions   Specifications</span> <span class="accicon"><i class="fa  fa-angle-down rotate-icon"></i></span> </div>
						<div id="collapseTwo" class="collapse" data-parent="#accordionExample">
							<div class="card-body"> {!!$info->dimensions!!} </div>
						</div>
					</div>
					<div class="card">
						<div class="card-header collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false"> <span class="title">Additional Information</span> <span class="accicon"><i class="fa  fa-angle-down rotate-icon"></i></span> </div>
						<div id="collapseThree" class="collapse" data-parent="#accordionExample">
							<div class="card-body"> {!!$info->care_longority!!} </div>
						</div>
					</div>
                    
				</div>
	</div>
</div> 


<div class="col-md-6"> 

<div class="xzoom-container"> 

<img class="xzoom" id="xzoom-default" src="<?= (isset($info->image))?asset("product_images/$info->image"):asset('images/nocat_img.jpg') ?>" xoriginal="<?= (isset($info->image))?asset("product_images/$info->image"):asset('images/nocat_img.jpg') ?>" /> 

<div class="xzoom-thumbs"> 

@if(!empty($info->product_images))

@foreach($info->product_images as $key => $imgs)

<a href="<?= (isset($imgs->image))?asset("product_more_images/$imgs->image"):asset('images/nocat_img.jpg') ?>"><img class="xzoom-gallery" width="80" src="<?= (isset($imgs->image))?asset("product_more_images/$imgs->image"):asset('images/nocat_img.jpg') ?>" xpreview="<?= (isset($imgs->image))?asset("product_more_images/$imgs->image"):asset('images/nocat_img.jpg') ?>"></a> 

@endforeach

@endif

</div> 

</div> 

</div> 
</div> 

</div>

@if($info->description)
<div class="productDesc"> 
{!!$info->description!!}    
</div>
@endif

<?php /*?><div class="additional-information">
	<div class="row">
		<div class="col-md-3">
			<h2>Additional Informations</h2> </div>
		<div class="col-md-9">
			<div class="addtxt">
				<div class="table-responsive">
					<table class="table table-bordered" width="100%" border="0"> @if($info->dimensions)
						<tr>
							<td width="20%">Dimensions</td>
							<td width="80%">{{$info->dimensions}}</td>
						</tr> @endif @if($info->color)
						<tr>
							<td>Color</td>
							<td>{{$info->color}}</td>
						</tr> @endif @if($info->finish)
						<tr>
							<td>Finish</td>
							<td>{{$info->finish}}</td>
						</tr> @endif @if($info->finishing_effects)
						<tr>
							<td>Finishing Effects</td>
							<td>{{$info->finishing_effects}}</td>
						</tr> @endif @if($info->material)
						<tr>
							<td>Primary Material</td>
							<td>{{$info->material}}</td>
						</tr> @endif @if($info->production_time_line_effects)
						<tr>
							<td>Production Time Line</td>
							<td>{{$info->production_time_line_effects}}</td>
						</tr> @endif @if($info->seating)
						<tr>
							<td>Seating</td>
							<td>{{$info->seating}}</td>
						</tr> @endif @if($info->style)
						<tr>
							<td>Style</td>
							<td>{{$info->style}}</td>
						</tr> @endif @if($info->usages)
						<tr>
							<td>Usage</td>
							<td>{{$info->usages}}</td>
						</tr> @endif </table>
				</div>
			</div>
		</div>
	</div>
</div><?php */?>



<!--<div class="creviews">
	<div class="row">
		<div class="col-sm-10">
			<h3>Customer Reviews</h3>
			<div class="rating">
				<input type="radio" name="rating" value="5" id="5">
				<label for="5">☆</label>
				<input type="radio" name="rating" value="4" id="4">
				<label for="4">☆</label>
				<input type="radio" name="rating" value="3" id="3">
				<label for="3">☆</label>
				<input type="radio" name="rating" value="2" id="2">
				<label for="2">☆</label>
				<input type="radio" name="rating" value="1" id="1">
				<label for="1">☆</label>
			</div> No reviews yet </div>
		<div class="col-sm-2"> <a href="" class="btn btn-outline-dark">Write a Review</a> </div>
	</div>
	<form id="contact" class="form mt-3" method="post">
		<div class="row">
			<div class="col-sm-12">
				<div class="form-group">
					<input name="cname" id="cname" type="text" placeholder="Full Name">
					<div id="cname_error" class="red"></div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<div class="form-group">
					<input name="cemail" id="cemail" type="email" placeholder="Email Address">
					<div id="cemail_error" class="red"></div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<div class="form-group">
					<input name="csubject" id="csubject" type="text" placeholder="Give Your review a title"> </div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<div class="form-group">
					<textarea name="cmessage" id="cmessages" placeholder="Write Your Comments here"></textarea>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<div class="form-group">
					<div class="button">
						<button type="button" id="contactid" class="btn">Send Message</button>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>-->  

@include('frontend.includes.cta')

@if(!empty($info->rel_prod($rprods)))

<div class="related-product">
	<h2>Related Products</h2>
	<div class="related-slider"> @foreach($info->rel_prod($rprods) as $product)
		<div class="productBox">
			<a href="{{ url('product/'.$product->slug_url) }}">
				<div class="row">
					<div class="col-8">
						<h3>{{$product->title}}</h3> {{--
						<p>Desk Organiser</p> --}} </div>
					<div class="col-4">
						<p><i class="fa fa-rupee"></i>{{$product->price}} (INR)</p>
					</div>
				</div>
				<div class="pimg"> <img loading="lazy" src="<?= (isset($product->image))?asset("product_images/$product->image"):asset('images/nocat_img.jpg') ?>" alt="{{ $product->alt_tag ?: ($product->title ?? '') }}" /> </div>
			</a>
		</div> @endforeach </div>
</div>    

@endif

</div>

@if(sizeOf($info->page_faqs))
<div class="faqs">
<h2>Related Faq's</h2>    
<div class="faq-content">
@php
$__faqLd = ['@' . 'context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($info->page_faqs)->map(function ($f) { return ['@type' => 'Question', 'name' => trim(html_entity_decode(strip_tags((string) $f->title), ENT_QUOTES, 'UTF-8')), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $f->description), ENT_QUOTES, 'UTF-8')))]]; })->values()->all()];
@endphp
<script type="application/ld+json">{!! json_encode($__faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PARTIAL_OUTPUT_ON_ERROR) !!}</script>
<div class="faq-accordion faq-accordion-39">
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
<div class="row">
@php($key=1) @foreach($info->page_faqs as $faqlist)    
<div class="col-md-6">
<div class="panel panel-default {{$key==1?'active':''}}">
<div class="faq-heading"   id="heading{{$key}}">
<h3 class="faq-title">
<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse{{$key}}"   aria-controls="collapseOne" class="link-collapse collapsed">
<i class="fa fa-plus"></i> {{$faqlist->title}}
</a>
</h3>
</div>
<div id="collapse{{$key}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{$key}}"  style="">
<div class="faq-body">
{!! $faqlist->description !!}
</div>
</div>
</div>
</div>
@php($key++) @endforeach 

</div>



</div>
</div>

</div>
</div>
@endif
</div>

</section>

<script src="{{asset('jquery/setup.js')}}"></script> 

@endsection