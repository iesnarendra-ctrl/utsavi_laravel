@extends('admin.dashboard')
@section('content')
<div class="card-body card card-primary">
<div class="card-header">
<h3 class="card-title">{{$head}}</h3>
</div>

<form method="POST" enctype="multipart/form-data" id="upload_cfq" action="javascript:void(0)" >
<div class="card-body">
<div class="form-group">
<label>Title</label>
<?php echo Form::text('title', null,['class'=>'form-control']); ?>
<span class="text-danger small error-text title_error"> </span>
</div>  

<div class="form-group">
<label>Description</label>
<?php echo Form::textarea('description', null,['class'=>'ckeditor']); ?>
<span class="text-danger"> </span>
</div> 



<div class="form-group">
<label>Sort Order</label>
<select name="sort_order" id="sort_order" class="form-control">
<?php echo GeneralHelper::sortfqOrderwhrids($data['sort_order'] ?? '',"cat_faqs","cat_id",@$data->id,"title","product");  ?>
</select>
</div>

<div class="modal-footer">
<input type="hidden" value="product" name="sec_id"> 
<input type="hidden" data-service="{{$data->id}}" value="{{$data->id}}" name="cat_id">    
<button type="submit" class="btn btn-success" id="formSubmit">Submit</button>
<a href="{{route('admin.product')}}" class="btn btn-danger" data-dismiss="modal">Back to Tour</a>
</div>
</div>
</form>
 
 <div class="col-md-12">
<table class="table table-striped">
<thead>
<tr>
<th scope="col">Sr no</th>
<th scope="col">Title</th>
<th scope="col">Description</th>
<th scope="col">Action</th>      
</tr>
</thead>
<tbody id="ids">
@if(!$catfaq->isEmpty())
@foreach($catfaq as $records)
<tr id="dels{{ $records->id }}">
<th scope="row">{{$loop->iteration}}</th>
<td>{{ $records->title }}</td>
<td>{!! Str::words(strip_tags($records->description),5)!!}...</td>
<td>
<a title="Edit" href="{{ route('admin.cat.editfaq', ['id' => $records->id]) }}"> <i class="btn btn-info typcn typcn-edit"></i></a> 
<a id="delete_single" data-url="cat/faqdelete" data-id="{{ $records->id }}" data-token="{{ csrf_token() }}"> <i class="btn btn-danger typcn typcn-delete"></i></a></td>
</tr>
@endforeach
@else
<tr id="trhide">
<td colspan="4">No record found</td>
</tr>
@endif
</tbody>
</table>
</div>
</div>
@endsection