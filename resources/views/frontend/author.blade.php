@extends('layouts.nav')

@section('content')
@include('frontend.includes.author-css')

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li><a href="{{route('blog')}}">Blog</a></li> /
<li class="active"> {{ $info->name }}</li>
</ul>
</div>
</div>

<section class="inner">
<div class="container">
<div class="page-title">
<div class="row">
<div class="col-md-10 mx-md-auto">
<div class="uth-author-head">
@if($info->photoUrl())
<img src="{{ $info->photoUrl() }}" alt="{{ $info->name }}" width="120" height="120" loading="lazy">
@endif
<div>
<h1 style="margin-bottom:4px;">{{ $info->name }}</h1>
@if(!empty($info->designation))<p class="uth-author-role">{{ $info->designation }}</p>@endif
</div>
</div>
<div class="our-company text-left">
@if(!empty($info->full_bio))
{!! nl2br(e($info->full_bio)) !!}
@elseif(!empty($info->short_bio))
{!! nl2br(e($info->short_bio)) !!}
@endif
</div>
@if(!empty($info->expertise))<p class="text-left" style="margin-top:12px;"><strong>Expertise:</strong> {{ $info->expertise }}</p>@endif
@if(!empty($info->languages))<p class="text-left"><strong>Languages:</strong> {{ $info->languages }}</p>@endif
@if(count($info->socialList()))
<p class="text-left">@foreach($info->socialList() as $__s)<a href="{{ $__s }}" target="_blank" rel="noopener noreferrer me">{{ preg_replace('~^https?://(www\.)?~i', '', rtrim($__s, '/')) }}</a>@if(!$loop->last) · @endif @endforeach</p>
@endif
</div>
</div>
</div>

<h2 style="margin:10px 0 20px;">Articles by {{ $info->name }}</h2>
@if($blogscates->isEmpty())
<p>No published articles yet.</p>
@else
@include('frontend.pages.blog_by_cates')
@endif
</div>
</section>

@endsection
