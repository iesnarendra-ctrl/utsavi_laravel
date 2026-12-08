@extends('admin.layouts.app')
@section('content')
<div class="card">
<div class="card-body">
<div class="row">
<div class="col-sm-12">
<div class="card-header"><h3 class="card-title">{{ $head }}</h3></div>
</div>
</div>
@include('admin.pages.enquiry-filters')
<div class="row">
<div class="col-sm-12">
<table class="table table-striped table-bordered">
<thead>
<tr><th>SN</th><th>Received (IST)</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr>
</thead>
<tbody>
@forelse($datas as $record)
<tr id="dels{{ $record->id }}">
<th scope="row">{{ ($datas->currentPage()-1)*$datas->perPage() + $loop->iteration }}</th>
<td>{{ \App\Support\EnquiryFilter::ist($record->created_at) }}</td>
<td>{{ $record->name }}</td>
<td>{{ $record->email }}</td>
<td>{{ $record->phone }}</td>
<td><a class="btn btn-danger btn-sm" id="delete_single" data-url="cms/commondelete" data-id="{{ $record->id }}" data-token="{{ csrf_token() }}"> <i class="typcn typcn-delete"></i></a></td>
</tr>
@empty
<tr><td colspan="6">No record found</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
{!! $datas->links('pagination::bootstrap-4') !!}
</div>
</div>
@endsection
