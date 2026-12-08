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
<span>Change Password</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- @php
$user = DB::table('users')->where('id',Auth::user()->id)->first();
@endphp -->
<div class="body-content">
<div class="container">
<div class="row">
@include('frontend.common.user_sidebar')
<div class="col-md-1"></div> <!-- //end cal  -->

<div class="col-md-6">
<div class="card">
<div class="card-header">
<h3 class="card-title">Change Password</h3>
</div>

<div class="card-body">
<form method="post" action="{{route('user.password.update')}}" enctype="multipart/form-data">
@csrf

<div class="form-group">
<label class="info-title" for="exampleInputName">Current Password <span></span></label>
<input type="password" name="oldpassword" id="current_password" class="form-control">
</div>

<div class="form-group">
<label class="info-title" for="exampleInputEmail">New Password <span></span></label>
<input type="password" name="password" id="password" class="form-control">
</div>

<div class="form-group">
<label class="info-title" for="exampleInputPhone">Confirm Password <span></span></label>
<input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
</div>


<div class="form-group">
<button type="submit" class="btn btn-danger">Update</button>
</div>
</form>
</div>   
</div>
</div> <!-- //end cal  -->
</div> <!-- //end row -->
</div>
</div>
@endsection