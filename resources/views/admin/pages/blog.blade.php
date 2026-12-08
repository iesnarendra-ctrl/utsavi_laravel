@extends('admin.layouts.app')

@section('content')

<div class="card">
<div class="card-body">
<div class="row">
<div class="col-sm-12 col-md-11">
<div class="card-header">
<h3 class="card-title">{{$head}}</h3>
</div>
</div>
<div class="col-sm-12 col-md-1">
<button type="button" onclick="window.location='{{ route('admin.blog.create')}}'" class="btn btn-success float-right mb-2" title="Add"><i class="typcn typcn-plus"></i> </button>
</div>
</div>

@if(\App\Models\Blog::hasPublishColumns() && isset($counts))
@php $__ps = $ps ?? 'all'; @endphp
<div class="mb-3">
<a href="{{ route('admin.blog') }}" class="btn btn-sm {{ $__ps === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">All ({{ $counts['all'] }})</a>
<a href="{{ route('admin.blog', ['ps' => 'published']) }}" class="btn btn-sm {{ $__ps === 'published' ? 'btn-success' : 'btn-outline-success' }}">Published ({{ $counts['published'] }})</a>
<a href="{{ route('admin.blog', ['ps' => 'scheduled']) }}" class="btn btn-sm {{ $__ps === 'scheduled' ? 'btn-info' : 'btn-outline-info' }}">Scheduled ({{ $counts['scheduled'] }})</a>
<a href="{{ route('admin.blog', ['ps' => 'draft']) }}" class="btn btn-sm {{ $__ps === 'draft' ? 'btn-secondary' : 'btn-outline-secondary' }}">Draft ({{ $counts['draft'] }})</a>
<small class="text-muted ml-2">"Active" switch must also be on for a blog to show on the website.</small>
</div>
@endif

<div class="row">
<div class="col-sm-12">
<table class="table table-striped table-bordered dataTable" id="editable-datatable" style="cursor: pointer;" role="grid" aria-describedby="editable-datatable_info">
<thead>
<tr>
<th>SN</th>
<th>Title</th>
@if(\App\Models\Blog::hasPublishColumns())
<th>Publish Status</th>
<th>Author</th>
@endif
<th>Active</th>
<th>Image</th>
<th>Action</th>
</tr>
</thead>
<tbody>
@if(!$blogpage->isEmpty())
@foreach($blogpage as $record)
<tr id="dels{{ $record->id }}">
<th scope="row">{{ ($blogpage->currentPage() - 1) * $blogpage->perPage() + $loop->iteration }}</th>
<td>{{ $record->title }}<br><a href="{{ url('blog/'.$record->slug_url) }}" target="_blank" rel="noopener" style="font-size:12px">View{{ $record->publishLabel() !== 'Published' ? ' (admin preview)' : '' }}</a></td>
@if(\App\Models\Blog::hasPublishColumns())
@php $__lbl = $record->publishLabel(); @endphp
<td>
<span class="badge {{ $__lbl === 'Published' ? 'badge-success' : ($__lbl === 'Scheduled' ? 'badge-info' : 'badge-secondary') }}">{{ $__lbl }}</span>
@if(!empty($record->published_at))<br><small>{{ \Carbon\Carbon::parse($record->published_at, 'UTC')->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</small>@endif
</td>
<td>{{ optional($record->author)->name }}</td>
@endif
<td><input data-id="{{$record->id}}" data-url="blog/changeStatus" data-table="blogs" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="InActive" <?php echo $record->status ? 'checked' : '';?> ></td>
<td> @if(!empty($record->image))
<img width="50" src="<?php echo asset("blog_images/$record->image")?>">
@else
<img width="80" src="<?php echo asset("images/no-image-available.jpg")?>">
@endif</td>
<td>
<a class="btn btn-success btn-sm" title="Add Blog FAQ" href="{{ route('admin.blog.getblogfaq', $record->id) }}"> <i class="typcn typcn-plus"></i></a>
<a class="btn btn-info btn-sm" title="Edit" href="{{ route('admin.blog.edit', ['id' => $record->id]) }}"> <i class="typcn typcn-edit"></i></a>
<a class="btn btn-danger btn-sm" id="delete_single" title="Delete" data-url="blog/delete" data-id="{{ $record->id }}" data-token="{{ csrf_token() }}"> <i class="typcn typcn-delete"></i></a></td>
</tr>
@endforeach
@else
<tr>
<td colspan="7">No record found</td>
</tr>
@endif
</tbody>
</table>
</div>
{{$blogpage->links('pagination::bootstrap-4')}}
</div>
</div>
</div>

@endsection
