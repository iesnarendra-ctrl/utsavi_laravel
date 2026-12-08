<div class="row">
@if(!$blogs->isEmpty())
@foreach($blogs as $blog)
<div class="col-md-4">
<div class="blogbox">
<div> 
<a href="<?= (isset($blog->image))?asset("blog_images/$blog->image"):asset('images/no-image-available.jpg') ?>"   data-fancybox="gallery" data-caption="">
<figure class="gallery__thumb">
<img loading="lazy" src="<?= (isset($blog->image))?asset("blog_images/$blog->image"):asset('images/no-image-available.jpg') ?>" alt="{{ $blog->alt_tag ?: ($blog->title ?? '') }}" class="img-fullwidth">
</figure>
</a>
</div>
<div class="content-box">
<ul class="blog_meta">
<li><a href="{{ url('blog/'.$blog->slug_url) }}"><i class="ti-calendar"></i>{{ date_format(date_create($blog->blog_date),'d M Y') }}</a></li>
</ul>
<h2><a href="{{ url('blog/'.$blog->slug_url) }}">{{$blog->title}}</a></h2>
<p>{!! Str::words(strip_tags($blog->description),10)!!}</p>
<p><a href="{{ url('blog/'.$blog->slug_url) }}">Read More <i class="fa fa-arrow-right"></i></a></p> 
</div> 
</div>
</div>
@endforeach
@endif
</div>

