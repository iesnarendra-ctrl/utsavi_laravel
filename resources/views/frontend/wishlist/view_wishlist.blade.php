@extends('layouts.nav')
@section('content')
<section class="breadcrumb-option">
<div class="container">
<div class="row">
<div class="col-lg-12">
<div class="breadcrumb__text">
<div class="breadcrumb__links">
<a href="{{url('/')}}">Home</a>
<span>My Wishlist</span>
</div>
</div>
</div>
</div>
</div>
</section>
<div class="body-content">
<div class="container">
<div class="my-wishlist-page">
<div class="row">
<div class="col-md-12 my-wishlist">
<div class="table-responsive">
<table class="table">
<thead>
<tr>
<th colspan="4" class="heading-title">My Wishlist</th>
</tr>
</thead>
<tbody id="wishlist">
</tbody>
</table>
</div>
</div>			
</div><!-- /.row -->
</div><!-- /.sigin-in-->
</div>
<br>
</div>
@endsection