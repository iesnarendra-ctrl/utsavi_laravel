@extends('layouts.nav')
@php $error = true; @endphp
@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-option">
<div class="container">
<div class="row">
<div class="col-lg-12">
<div class="breadcrumb__hidden">
<div class="breadcrumb__links">
<a href="{{url('/')}}">Home</a>
<span>404 Error</span>
</div>
</div>
</div>
</div>
</div>
</section>

<div class="x-page inner-bottom-sm mb-5">
<div class="row">
<div class="col-md-12 x-text text-center">
<h1>404</h1>
<p>We are sorry, the page you've requested is not available. </p>

<a href="{{route('index')}}"><i class="fa fa-home"></i> Go To Homepage</a>
</div>
</div><!-- /.row -->
</div>

@endsection