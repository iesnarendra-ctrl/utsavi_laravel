{{-- Enquiry filters + count cards (added 2026-12-04). Needs $counts, optional $showCity. All times IST. --}}
@php
$__f = request()->only(['range', 'from', 'to', 'q', 'city']);
$__range = $__f['range'] ?? 'all';
@endphp
@if(!empty($counts) && $counts['ok'])
<div class="row mb-3">
@foreach(['today' => 'Today', 'yesterday' => 'Yesterday', '7days' => 'Last 7 days', 'this_month' => 'This month', 'total' => 'Total'] as $__k => $__l)
<div class="col-6 col-md">
<a href="{{ $__k === 'total' ? url()->current() : url()->current() . '?range=' . $__k }}" style="text-decoration:none;color:inherit;">
<div style="border:1px solid #dee2e6;border-radius:6px;padding:10px 12px;background:{{ $__range === $__k || ($__k === 'total' && $__range === 'all') ? '#e8f4fd' : '#fff' }};margin-bottom:8px;">
<div style="font-size:12px;color:#6c757d;">{{ $__l }}</div>
<div style="font-size:22px;font-weight:600;">{{ number_format($counts[$__k]) }}</div>
</div>
</a>
</div>
@endforeach
</div>
@endif
<form method="GET" action="{{ url()->current() }}" class="mb-3" id="enquiry-filter-form">
<div class="form-row align-items-end">
<div class="col-md-2 mb-2">
<label class="mb-1" style="font-size:12px;">Date</label>
<select name="range" class="form-control form-control-sm" onchange="document.getElementById('enq-custom').style.display=this.value==='custom'?'flex':'none';">
@foreach(\App\Support\EnquiryFilter::presets() as $__k => $__l)
<option value="{{ $__k }}" {{ $__range === $__k ? 'selected' : '' }}>{{ $__l }}</option>
@endforeach
</select>
</div>
<div class="col-md-3 mb-2" id="enq-custom" style="display:{{ $__range === 'custom' ? 'flex' : 'none' }};gap:6px;">
<div style="flex:1"><label class="mb-1" style="font-size:12px;">From</label><input type="date" name="from" value="{{ $__f['from'] ?? '' }}" class="form-control form-control-sm"></div>
<div style="flex:1"><label class="mb-1" style="font-size:12px;">To</label><input type="date" name="to" value="{{ $__f['to'] ?? '' }}" class="form-control form-control-sm"></div>
</div>
@if(!empty($showCity))
<div class="col-md-2 mb-2">
<label class="mb-1" style="font-size:12px;">City</label>
<input type="text" name="city" value="{{ $__f['city'] ?? '' }}" class="form-control form-control-sm" placeholder="e.g. Jaipur">
</div>
@endif
<div class="col-md-3 mb-2">
<label class="mb-1" style="font-size:12px;">Search</label>
<input type="text" name="q" value="{{ $__f['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Name, email, phone, message...">
</div>
<div class="col-md-auto mb-2">
<button type="submit" class="btn btn-primary btn-sm">Filter</button>
<a href="{{ url()->current() }}" class="btn btn-light btn-sm">Reset</a>
<a href="{{ url()->current() . '?' . http_build_query(array_merge($__f, ['export' => 'csv'])) }}" class="btn btn-success btn-sm">Export CSV</a>
</div>
</div>
<small class="text-muted">Showing {{ number_format($datas->total()) }} result(s). Times are IST.@if(!empty($showCity)) Country is not collected by the forms, so filter by city.@endif</small>
</form>
