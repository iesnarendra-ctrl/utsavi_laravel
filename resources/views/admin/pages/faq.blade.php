@extends('admin.layouts.app')
@section('content')
<div class="card">
<div class="card-body">
<form action="{{ route('admin.faq') }}" method="GET">
<div class="row">
<div class="col-md-3 pull-left">    
<select type="text" name="cat_id" class="form-control p-2">
@if(GeneralHelper::getfaqsection())
@foreach(GeneralHelper::getfaqsection() as $key  => $value) 
<?php $dash=''; ?>
<option {{GeneralHelper::match($key,@Request::get('cat_id'))}} value="{{$key}}">{{$value}}</option>
@endforeach
@endif
</select>
</div>
<div class="col-md-2 pull-left">
<input type="submit" class="btn btn-danger" value="Filter">
</div>

<div class="col-sm-7">
<button type="button" onclick="window.location='{{ route('admin.faq.create')}}'" class="btn btn-success float-right mb-2"><i class="typcn typcn-plus"></i> </button>
</div>

<div class="col-sm-12">
<div class="card-header">
<h3 class="card-title">{{$head}}</h3>
</div>
</div>
</div>
</form>

<div class="row">
<div class="col-sm-12">
<table class="table table-striped table-bordered dataTable" id="editable-datatable" style="cursor: pointer;" role="grid" aria-describedby="editable-datatable_info">
<thead>
<tr>
<th>SN</th>
<th>Title</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
@if(!$datas->isEmpty())
@foreach($datas as $record)
<tr id="dels{{ $record->id }}">
<th scope="row">{{$loop->iteration}}</th>
<td>{{ $record->title }}</td>
<td><input data-id="{{$record->id}}" data-url="faq/changeStatus" data-table="faqs" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="InActive"   <?php echo $record->status ? 'checked' : '';?> ></td>
<td>
<a class="btn btn-info btn-sm" title="Edit" href="{{ route('admin.faq.edit', ['id' => $record->id]) }}"> <i class="typcn typcn-edit"></i></a> 
<a class="btn btn-danger btn-sm" title="Delete" id="delete_single"  data-url="faq/delete" data-id="{{ $record->id }}" data-token="{{ csrf_token() }}"> <i class="typcn typcn-delete"></i></a></td>
</tr>
@endforeach
@else
<tr>
<td  colspan="4">No record found</td>
</tr>
@endif
</tbody>
</table>
</div>
</div>
</div>
</div>
<!-- Modal -->

@endsection
