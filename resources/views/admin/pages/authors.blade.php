@extends('admin.layouts.app')
@section('content')
<div class="card">
<div class="card-body">
<div class="row">
<div class="col-sm-12 col-md-11"><div class="card-header"><h3 class="card-title">{{ $head }}</h3></div></div>
<div class="col-sm-12 col-md-1">
<button type="button" onclick="window.location='{{ route('admin.authors.create') }}'" class="btn btn-success float-right mb-2" title="Add Author"><i class="typcn typcn-plus"></i></button>
</div>
</div>
@if(session('author_msg'))<div class="alert alert-success">{{ session('author_msg') }}</div>@endif
@if(session('author_err'))<div class="alert alert-danger">{{ session('author_err') }}</div>@endif
<table class="table table-striped table-bordered">
<thead><tr><th>SN</th><th>Photo</th><th>Name</th><th>Designation</th><th>Blogs</th><th>Default</th><th>Status</th><th>Public page</th><th>Action</th></tr></thead>
<tbody>
@forelse($authors as $a)
<tr>
<td>{{ $loop->iteration }}</td>
<td>@if($a->photoUrl())<img src="{{ $a->photoUrl() }}" width="50" height="50" style="border-radius:50%;object-fit:cover" alt="">@endif</td>
<td>{{ $a->name }}</td>
<td>{{ $a->designation }}</td>
<td>{{ $a->blogs_count }}</td>
<td>{!! $a->is_default ? '<span class="badge badge-success">Default</span>' : '' !!}</td>
<td>{!! $a->status ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' !!}</td>
<td><a href="{{ url('author/'.$a->slug) }}" target="_blank" rel="noopener">/author/{{ $a->slug }}</a></td>
<td style="white-space:nowrap">
<a class="btn btn-info btn-sm" href="{{ route('admin.authors.edit', $a->id) }}" title="Edit"><i class="typcn typcn-edit"></i></a>
@if(!$a->is_default)
<form method="POST" action="{{ route('admin.authors.delete', $a->id) }}" style="display:inline" onsubmit="return confirm('Delete this author? Their blogs will move to the default author.');">@csrf<button class="btn btn-danger btn-sm" title="Delete"><i class="typcn typcn-delete"></i></button></form>
@endif
</td>
</tr>
@empty
<tr><td colspan="9">No authors yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
@endsection
