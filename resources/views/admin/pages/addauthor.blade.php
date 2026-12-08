@extends('admin.layouts.app')
@section('content')
@php $r = $get_record ?? null; @endphp
<div class="card-body card card-primary">
<div class="card-header"><h3 class="card-title">{{ $head }}</h3></div>
<form id="author-form" method="POST" enctype="multipart/form-data" action="{{ $r ? route('admin.authors.update', $r->id) : route('admin.authors.store') }}" autocomplete="off">
@csrf
<div class="card-body">
@if($errors->any())<div class="alert alert-danger"><ul style="margin:0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="form-group"><label>Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $r->name ?? '') }}" required></div>
<div class="form-group"><label>Slug (URL)</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $r->slug ?? '') }}" placeholder="auto from name">
<small class="text-muted">Public page: {{ url('author') }}/&lt;slug&gt;. Changing the slug of an existing author changes the URL.</small></div>
<div class="form-group"><label>Designation</label><input type="text" name="designation" class="form-control" value="{{ old('designation', $r->designation ?? '') }}" placeholder="e.g. Founder, Uthsavi"></div>
<div class="form-group"><label>Photo</label><input type="file" name="photo_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
@if($r && $r->photoUrl())<img src="{{ $r->photoUrl() }}" width="80" height="80" style="border-radius:50%;object-fit:cover;margin-top:8px" alt="">@endif
<small class="text-muted">Square image, JPG/PNG/WebP, max 2 MB.</small></div>
<div class="form-group"><label>Short Bio (shown below each blog)</label><textarea name="short_bio" class="form-control" rows="3">{{ old('short_bio', $r->short_bio ?? '') }}</textarea></div>
<div class="form-group"><label>Full Bio (author page)</label><textarea name="full_bio" class="form-control" rows="6">{{ old('full_bio', $r->full_bio ?? '') }}</textarea></div>
<div class="form-group"><label>Expertise (comma separated)</label><input type="text" name="expertise" class="form-control" value="{{ old('expertise', $r->expertise ?? '') }}"></div>
<div class="form-group"><label>Languages (comma separated)</label><input type="text" name="languages" class="form-control" value="{{ old('languages', $r->languages ?? '') }}"></div>
<div class="form-group"><label>Social / Profile Links (one per line, full https:// URL)</label><textarea name="social_links" class="form-control" rows="3" placeholder="https://www.linkedin.com/in/...">{{ old('social_links', $r->social_links ?? '') }}</textarea></div>
<div class="form-group"><label><input type="checkbox" name="is_default" value="1" {{ old('is_default', $r->is_default ?? 0) ? 'checked' : '' }}> Default author (used for new blogs)</label></div>
<div class="form-group"><label>Status</label>
<select name="status" class="form-control"><option value="1" {{ (string) old('status', $r->status ?? 1) === '1' ? 'selected' : '' }}>Active</option><option value="0" {{ (string) old('status', $r->status ?? 1) === '0' ? 'selected' : '' }}>Inactive</option></select></div>
<div class="form-group"><button type="submit" class="btn btn-large btn-primary">Save</button> <a href="{{ route('admin.authors') }}" class="btn btn-light">Cancel</a></div>
</div>
</form>
</div>
@endsection
