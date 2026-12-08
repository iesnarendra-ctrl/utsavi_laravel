@extends('layouts.nav')
@section('content')
<section class="breadcrumb-option">
<div class="container">
<div class="row">
<div class="col-lg-12">
<div class="breadcrumb__text">
<div class="breadcrumb__links">
<a href="{{url('/')}}">Home</a>
User Account
</div>
</div>
</div>
</div>
</div>
</section>
<div class="body-content">
<div class="container">
<div class="row">
@include('frontend.common.user_sidebar')
<div class="col-md-2">
</div> <!-- //end cal  -->
<div class="col-md-6">
<div class="card">
    <h3 class="text-center"><span class="text-danger">Hi...</span><strong>{{Auth::user()->name}}</strong>  Albelee</h3>
</div>
</div> <!-- //end cal  -->
</div> <!-- //end row -->
</div>
</div>
@endsection