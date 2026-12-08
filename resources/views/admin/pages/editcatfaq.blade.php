@extends('admin.dashboard')
@section('content')
<div class="card-body card card-primary">
<div class="card-header">
<h3 class="card-title">{{$head}}</h3>
</div>

<?php  
if(isset($get_record)){
echo Form::model($get_record,array('id'=>'itiupdate','class' => 'blog','url' => 'utpanel/cat/updatefaq','autocomplete'=>false,'files'=>true,'method'=>'patch'));
echo Form::hidden('id');
}
?>
<div class="form-group">
<label>Title</label>
<?php echo Form::text('title', null,['class'=>'form-control']); ?>
<span class="text-danger small error-text title_error"> </span>
</div>  

<div class="form-group">
<label>Description</label>
<?php echo Form::textarea('description', null,['class'=>'ckeditor','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"> </span>
</div> 
 
 
<div class="form-group">
<label>Sort Order</label>
<select name="sort_order" id="sort_order" class="form-control">
<?php echo GeneralHelper::sortfqOrderwhrids($get_record->id ?? '',"cat_faqs","cat_id",@$get_record->cat_id,"title","$get_record->sec_id",$get_record->sort_order);  ?>
</select>
</div>

<div class="modal-footer">
@if($get_record->sec_id === 'product')    
<input type="hidden" id="calback_url" value="{{ route('admin.product.getproductfaq', $get_record->cat_id) }}">
@elseif($get_record->sec_id === 'blog') 
<input type="hidden" id="calback_url" value="{{ route('admin.blog.getblogfaq', $get_record->cat_id) }}">
@endif
<input type="hidden" data-service="{{$get_record->cat_id}}" value="{{$get_record->cat_id}}" name="cat_id">    
<?php echo Form::submit('Submit',['class' => 'btn btn-success']); ?>

@if($get_record->sec_id === 'product')    
<a href="{{ route('admin.product.getproductfaq', $get_record->cat_id) }}" class="btn btn-danger ml-2" data-dismiss="modal">Add Product Faq</a>
@elseif($get_record->sec_id === 'blog') 
<a href="{{ route('admin.blog.getblogfaq', $get_record->cat_id) }}" class="btn btn-danger ml-2" data-dismiss="modal">Add Blog Faq</a>
@endif
</div>
<?php echo Form::close(); ?>
</div>
@endsection