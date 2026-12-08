@if(!$categories->isEmpty())
@php($i=1)
@foreach($categories as $cates)   
<div class="catbox">
<div class="row {{$i%2==0?'flex-row-reverse':''}}">
<div class="col-md-6">
<a href="{{ url('products/'.$cates->slug_url) }}">    
<img src="<?= (isset($cates->image))?asset("category_images/$cates->image"):asset('images/nocat_img.jpg') ?>" alt="{{ $cates->alt_tag ?: ($cates->title ?? '') }}" class="img-fullwidth"></a>
</div>
<div class="col-md-6">
<div class="cattext">
<div>
<h2><a href="{{ url('products/'.$cates->slug_url) }}">  {{$cates->title}} </a></h2> 
<p>{!! Str::words($cates->description, 125) !!}   </p>
<div class="button ">
<a class="btn" href="{{ url('products/'.$cates->slug_url) }}">Discover More <i class="fa fa-angle-double-right"></i></a>
</div>
</div>
</div>
</div>
</div>
</div>
@php($i++)
@endforeach
@endif
 