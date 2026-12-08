@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>Photo Gallery</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->

<div class="bread">
<div class="container">
<ul>
<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /
<li><a class="active">FAQ's</a></li>
 </ul>
</div>
</div>	
 

<div class="inner"> @if(!$faqs->isEmpty())
<div class="container">
<div class="mainfaq">
<h2>Faqs</h2> @if(!empty($contant->description)) {!! $contant->description !!} @endif</div>
<div class="faq">
<div class="faq-content">
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true"> @php($key=1) @foreach($faqs as $faqlist)
<div class="panel panel-default {{$key==1?'active':''}}">
<!-- Single Faq -->
<div class="faq-heading" id="FaqTitle1">
<h4 class="faq-title">

<a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#faq{{$key}}" aria-expanded="false">Q: {{$faqlist->title}}</a>

</h4> </div>
<div id="faq{{$key}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="FaqTitle{{$key}}">
<div class="faq-body">
<p>{!! $faqlist->description !!}</p>
</div>
</div>
<!--/ End Single Faq -->
</div> @php($key++) @endforeach </div>
</div>
</div>

</div> 
@endif 
</div>

@endsection