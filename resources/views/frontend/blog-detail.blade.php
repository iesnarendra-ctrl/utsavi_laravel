@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($info->banner))?asset("tour_images/$info->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($info->banner))?asset("tour_images/$info->banner"):asset('images/inner_banner.jpg') ?>">-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>@if(!empty($info)) {{$info->title}}  @endif  </h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->


<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li><a href="{{route('blog')}}">Blog</a></li>
@if(!empty($info)) /
<li class="active">  {{$info->title}}</li>  
@endif 
</ul>
</div>
</div>	


<section class="inner">

<div class="container">

<div class="page-title">

<div class="row">

<div class="col-md-12 mx-md-auto">

<h1>{{$info->title}} </h1>
@include('frontend.includes.author-css')
@php
$__au = null; $__pubAt = null; $__updAt = null;
try { $__au = (\App\Models\Blog::hasPublishColumns() && !empty($info->author_id)) ? $info->author : null; } catch (\Throwable $e) { $__au = null; }
if ($__au && (int) $__au->status !== 1) { $__au = null; }
try {
    if (!empty($info->published_at)) { $__pubAt = \Carbon\Carbon::parse($info->published_at, 'UTC')->setTimezone('Asia/Kolkata'); }
    elseif (!empty($info->blog_date)) { $__pubAt = \Carbon\Carbon::parse($info->blog_date, 'Asia/Kolkata'); }
    if (!empty($info->last_updated_at)) { $__updAt = \Carbon\Carbon::parse($info->last_updated_at, 'UTC')->setTimezone('Asia/Kolkata'); }
    if ($__updAt && $__pubAt && $__updAt->format('Y-m-d') <= $__pubAt->format('Y-m-d')) { $__updAt = null; }
} catch (\Throwable $e) { $__pubAt = null; $__updAt = null; }
$__authorName = $__au ? $__au->name : trim((string) ($info->author_name ?? ''));
@endphp
@if(!empty($preview))
<div class="uth-preview">Preview only: this blog is <strong>{{ $info->publishLabel() }}</strong> and is not visible to the public.</div>
@endif
@if($__authorName !== '' || $__pubAt)
<p class="uth-byline">@if($__authorName !== '')By @if($__au)<a href="{{ url('author/'.$__au->slug) }}">{{ $__authorName }}</a>@else{{ $__authorName }}@endif @endif @if($__pubAt)@if($__authorName !== '') · @endif Published <time datetime="{{ $__pubAt->toIso8601String() }}">{{ $__pubAt->format('j M Y') }}</time>@endif @if($__updAt) · Last updated <time datetime="{{ $__updAt->toIso8601String() }}">{{ $__updAt->format('j M Y') }}</time>@endif</p>
@endif 

<?php /*?>@if(!empty($info))
<img src="<?php echo asset("blog_images/".$info->image."")?>" alt="{{$info->alt_tag}}" class="img-fullwidth mb-3">
@endif
<?php */?>
<div class="our-company">
<p class="text-left">{!! preg_replace(['~<table\b~i', '~</table>~i'], ['<div class="uth-table-scroll"><table', '</table></div>'], (string) $info->description) !!} </p>
</div>
@if($__au)
<div class="uth-author-box">
@if($__au->photoUrl())<img src="{{ $__au->photoUrl() }}" alt="{{ $__au->name }}" width="80" height="80" loading="lazy">@endif
<div>
<p class="uth-author-label">About the author</p>
<p class="uth-author-name"><a href="{{ url('author/'.$__au->slug) }}">{{ $__au->name }}</a></p>
@if(!empty($__au->designation))<p class="uth-author-role">{{ $__au->designation }}</p>@endif
@if(!empty($__au->short_bio))<p class="text-left" style="margin-bottom:6px;">{{ $__au->short_bio }}</p>@endif
<a href="{{ url('author/'.$__au->slug) }}">More articles by {{ $__au->name }} <i class="fa fa-arrow-right"></i></a>
</div>
</div>
@endif
</div>

</div>

</div>

 @if(isset($info))    
@if(sizeOf($info->page_faqs))
@php
$__faqLd = ['@' . 'context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($info->page_faqs)->map(function ($f) { return ['@type' => 'Question', 'name' => trim(html_entity_decode(strip_tags((string) $f->title), ENT_QUOTES, 'UTF-8')), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $f->description), ENT_QUOTES, 'UTF-8')))]]; })->values()->all()];
@endphp
<script type="application/ld+json">{!! json_encode($__faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PARTIAL_OUTPUT_ON_ERROR) !!}</script>
<section class="mainfaq section"> 
<h2>Faq's</h2>
<div class="faq-content">
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true"> 
@php($key=1) @foreach($info->page_faqs as $faqlist)
<div class="panel panel-default {{$key==1?'active':''}}">
<!-- Single Faq -->
<div class="faq-heading" id="FaqTitle{{$key}}">
<div class="faq-title">
<a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#faq{{$key}}" aria-expanded="false">Q: {{$faqlist->title}}
</a>
</div>
</div>
<div id="faq{{$key}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="FaqTitle{{$key}}" style="">
<div class="faq-body">
<p>{!! $faqlist->description !!} </p>
</div>
</div>
<!--/ End Single Faq -->
</div>
@php($key++) @endforeach
</div>
</div> 
</section>
@endif 
@endif   


@include('frontend.includes.commonform')
</div>

</section>

 

@endsection