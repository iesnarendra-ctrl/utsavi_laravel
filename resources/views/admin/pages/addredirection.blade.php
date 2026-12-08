@extends('admin.layouts.app')
@section('content')
<div class="card-body card card-primary">
<div class="card-header">
<h3 class="card-title">{{$head}}</h3>
</div>
<!-- /.card-header -->
<!-- form start -->
<?php  
if(isset($get_record)){
echo Form::model($get_record,array('id'=>'update','class' => 'redirection','url' => 'utpanel/redirection/update','autocomplete'=>false,'files'=>true,'method'=>'patch'));
echo Form::hidden('id');
} else {
echo Form::open(array('id'=>'create','class' => 'redirection','url' => 'utpanel/redirection/store','autocomplete'=>false,'files'=>true));
}
?>
<div class="card-body">
<div class="form-group">
<label>Old Url</label>
<?php echo Form::text('old_url', null,['class'=>'form-control','placeholder'=>'Old path, e.g. product/old-product-name']); ?>
<span class="text-danger small error-text old_url_error"> </span>
</div>
 
<div class="form-group">
<label>New Url</label>
<?php echo Form::text('new_url', null,['class'=>'form-control','placeholder'=>'New path or full URL, e.g. products/wooden-shoe-rack']); ?>
<span class="text-danger small error-text new_url_error"> </span>
</div>


<div class="form-group">
<label class="ltitle">Status</label>
<?php echo Form::select('status', array(1 => 'Yes', 0 => 'No'), null, array('class' => 'form-control')); ?>
</div>
<div class="form-group">
<?php echo Form::submit('Submit',['class' => 'btn btn-large btn-primary openbutton']); ?>
</div>
<?php echo Form::close(); ?>
</div>
</div>
@endsection