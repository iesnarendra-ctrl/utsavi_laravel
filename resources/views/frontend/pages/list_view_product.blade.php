@if(!$products->isEmpty())
<div class="row"> 
@foreach($products as $product)
<div class="col-md-4">
<div class="productBox">
<a href="{{ url('product/'.$product->slug_url) }}">
<div class="row">
<div class="col-8">
<h3>{{$product->title}}</h3>
{{-- <p>Desk Organiser</p> --}}
</div>
<div class="col-4"><p><i class="fa fa-rupee"></i>{{$product->price}} (INR)</p></div>
</div>
<div class="pimg">
<img loading="lazy" src="<?= (isset($product->image))?asset("product_images/$product->image"):asset('images/nocat_img.jpg') ?>" alt="{{ $product->alt_tag ?: ($product->title ?? '') }}" />
</div>
</a>
</div>
</div>
@endforeach  
</div>
@endif