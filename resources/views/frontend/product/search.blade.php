@extends('layouts.nav')
@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-option">
<div class="container">
<div class="row">
<div class="col-lg-12">
<div class="breadcrumb__text">
<div class="breadcrumb__links">
<a href="{{url('/')}}">Home</a>
<a href="">New search</a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Breadcrumb Section End -->
@if(!$products->isEmpty())
<div class="colorgridDiv">
<div class="products-wrap">
<div class="wrapper">
<div class="section-title">
<h2>Search Results</h2>    
@if(!empty($contants->description))    
<p>{!! $contants->description !!}</p>
@endif
</div>
<div class="row"> 
@foreach($products as $product)
<div class="col-md-4 col-sm-6 col-6" data-aos="fade-in" data-aos-duration="1000">
    <div class="product-col">
    <div class="img-col">
    <a href="{{ url('product/'.$product->slug_url) }}" class="">  
    <img loading="lazy" src="<?= (isset($product->image))?asset("product_images/$product->image"):asset('images/nocat_img.jpg') ?>" alt="{{ $product->alt_tag ?: ($product->title ?? '') }}">
    </a>
    </div>
    <a href="{{ url('product/'.$product->slug_url) }}" class=""><h3>{{$product->title}}</h3></a> 
    <p>
    @if($product->discount == NULL) 
    <i class="fa fa-{{$product->curIcons()}}"></i> {{$product->price}}  
    @else
    {{$product->ProductDiscount($product->price,$product->discount)}} 
    <span><i class="fa fa-{{$product->curIcons()}}"></i> {{$product->price}}</span>
    @endif    
    </p>
    <a class="read-more" id="{{$product->id}}" onclick="productView(this.id)">Add to Cart</a>
    </div>
    </div>
@endforeach
</div>
</div>
</div>
</div>
@endif
@endsection