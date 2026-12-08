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
<span>User Profile</span>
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
 <div class="col-md-1">
 </div> <!-- //end cal  -->

<div class="col-md-6">

<div class="card-header">
<h3 class="card-title">Update Your Profile</h3>
</div>
<div class="card">
  <div class="card-body">
  <form method="post" action="{{route('user.profile.store')}}" enctype="multipart/form-data">
   @csrf

<div class="form-group">
<label class="info-title" for="exampleInputName">Name <span></span></label>
<input type="text" name="name" class="form-control" value="{{$user->name}}">
</div>


<div class="form-group">
<label class="info-title" for="exampleInputEmail">Email <span></span></label>
<input type="email" name="email" class="form-control" value="{{$user->email}}">
</div>

<div class="form-group">
<label class="info-title" for="exampleInputPhone">Phone <span></span></label>
<input type="text" name="phone" class="form-control" value="{{$user->phone}}">
</div>

<div class="form-group">
<label class="info-title" for="exampleInputPhoto">User Image <span></span></label>
<input type="file" name="profile_photo_path" class="form-control">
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