@extends('layouts.nav')
@section('content')
<div id="checkout-cart" class="container">
<div class="cart-container">
<ul class="breadcrumb cart-breadcrumb">
<li><a href="{{route('index')}}"><i class="fa fa-home"></i> / &nbsp; </a>   </li>
<li><a href="#"> Shopping Cart</a></li>
</ul>
<div class="content-section">
<div id="content" class="col-sm-12">
<h1>Submit your query  </h1>
<div class="cartTable">
<form action="#" method="post" enctype="multipart/form-data">
<div class="table-responsive">
    <table class="table table-bordered">
    <thead>
        <tr>
        <td class="text-center">Image</td>
        <td class="text-left">Product Name</td>
        <td class="text-left">Model</td>
        <td class="text-left">Quantity</td>
        <td class="text-right">Unit Price</td>
        <td class="text-right">Total</td>
        </tr>
    </thead>
    <tbody id="cartPage">
    </tbody>
  
    </table>
</div>
</form>
</div>
<br>
<div class="row">
<div class="col-md-4 col-sm-6 col-xs-12 cartTotal-div">
@if(Session::has('coupon'))
@else
<div class="cart__discount" id="couponField">
<h6>Discount codes</h6>
<input type="text" id="coupon_name" placeholder="Coupon code">
<button type="submit" onclick="applyCoupon()">Apply</button>
</div>
@endif
<div class="cartTotal">
<table class="table table-bordered">            
<tbody id="couponCalField">

</tbody>
</table>
</div>
</div>
</div>
<div class="buttons clearfix sendCart-details">
<div class="pull-right"><a href="{{route('checkout')}}" class="btn btn-primary miniSend-btn send-cart">Proceed to Checkout </a></div>
</div></div></div>
</div>
</div>
@endsection