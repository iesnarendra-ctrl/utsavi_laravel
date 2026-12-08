@php
$faqs  = App\Models\Faq::where('status', 1)->where('section',2)->orderBy('sort_order','ASC')->get();
@endphp

@if(!$faqs->isEmpty())
@php
$__faqLd = ['@' . 'context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faqs)->map(function ($f) { return ['@type' => 'Question', 'name' => trim(html_entity_decode(strip_tags((string) $f->title), ENT_QUOTES, 'UTF-8')), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $f->description), ENT_QUOTES, 'UTF-8')))]]; })->values()->all()];
@endphp
<script type="application/ld+json">{!! json_encode($__faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PARTIAL_OUTPUT_ON_ERROR) !!}</script>
<div class="faq-accordion faq-accordion-39">
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
<div class="row">
@php($key=1) @foreach($faqs as $faqlist)    
<div class="col-md-6">
<div class="panel panel-default {{$key==1?'active':''}}">
<div class="faq-heading" role="tab" id="heading{{$key}}">
<h4 class="faq-title">
<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse{{$key}}" aria-expanded="false" aria-controls="collapseOne" class="link-collapse collapsed">
<i class="fa fa-plus"></i> {{$faqlist->title}}
</a>
</h4>
</div>
<div id="collapse{{$key}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{$key}}" aria-expanded="false" style="">
<div class="faq-body">
{!! $faqlist->description !!}
</div>
</div>
</div>
</div>
@php($key++) @endforeach 

</div>



</div>
</div>
@endif