@extends('admin.layouts.app')
@section('content')
<div class="card">
<div class="card-body">
<h3 class="card-title mb-3">Dashboard</h3>
<p class="text-muted" style="margin-top:-8px;">All counts use India time (IST). Today = since 12:00 AM IST.</p>

@if(!empty($enquiries))
<h5 class="mt-3 mb-2">Enquiries</h5>
<div class="table-responsive">
<table class="table table-bordered table-sm" style="background:#fff;">
<thead><tr><th>Type</th><th class="text-right">Today</th><th class="text-right">Yesterday</th><th class="text-right">Last 7 days</th><th class="text-right">This month</th><th class="text-right">Total</th></tr></thead>
<tbody>
@foreach($enquiries as $__e)
@if($__e['counts']['ok'])
<tr>
<td>@if($__e['url'])<a href="{{ $__e['url'] }}">{{ $__e['label'] }}</a>@else{{ $__e['label'] }}@endif</td>
@foreach(['today', 'yesterday', '7days', 'this_month', 'total'] as $__k)
<td class="text-right">@if($__e['url'] && $__k !== 'total')<a href="{{ $__e['url'] }}?range={{ $__k }}">{{ number_format($__e['counts'][$__k]) }}</a>@else{{ number_format($__e['counts'][$__k]) }}@endif</td>
@endforeach
</tr>
@endif
@endforeach
</tbody>
</table>
</div>
@endif

@if(!empty($blogCounts))
<h5 class="mt-4 mb-2">Blogs</h5>
<div class="row">
@foreach(['published' => ['Published', '#28a745'], 'scheduled' => ['Scheduled', '#17a2b8'], 'draft' => ['Draft', '#6c757d'], 'all' => ['All blogs', '#343a40']] as $__k => $__v)
<div class="col-6 col-md-3 mb-2">
<a href="{{ route('admin.blog', $__k === 'all' ? [] : ['ps' => $__k]) }}" style="text-decoration:none;color:inherit;">
<div style="border:1px solid #dee2e6;border-left:4px solid {{ $__v[1] }};border-radius:6px;padding:12px;background:#fff;">
<div style="font-size:13px;color:#6c757d;">{{ $__v[0] }}</div>
<div style="font-size:24px;font-weight:600;">{{ number_format($blogCounts[$__k]) }}</div>
</div>
</a>
</div>
@endforeach
</div>
@endif
</div>
</div>
@endsection
