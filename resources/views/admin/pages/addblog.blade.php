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
echo Form::model($get_record,array('id'=>'update','class' => 'blog','url' => 'utpanel/blog/update','autocomplete'=>false,'files'=>true,'method'=>'patch'));
echo Form::hidden('id');
} else {
echo Form::open(array('id'=>'create','class' => 'blog','url' => 'utpanel/blog/store','autocomplete'=>false,'files'=>true));
}
?>
<div class="card-body">
<div id="product-filter" class="scrollbox"> 
@if($blogcates)
<?php $cats=''; 
$cats = explode(',',@$get_record->blogcat_id);?>
@foreach($blogcates as $category) 
@if(in_array($category->id, $cats))
@php $chk = "checked=checked"; @endphp
@else
@php $chk = ""; @endphp
@endif
<p style='padding:0px; margin:0px;'>
<input type="checkbox" name="blogcat_id[]" <?php echo @$chk; ?> value="{{$category->id}}">
<strong>{{$category->title}}</strong>  
</p> 
@endforeach
@endif
</div>    
<div class="form-group">
<label>Title</label>
<?php echo Form::text('title', null,['class'=>'form-control']); ?>
<span class="text-danger error-text title_error"> </span>
</div>
<div class="form-group">
<label>Date</label>
<?php echo Form::date('blog_date', (isset($get_record) && !empty($get_record->blog_date)) ? substr((string) $get_record->blog_date, 0, 10) : null,['class'=>'form-control']); ?>
<span class="text-danger error-text blog_date_error"></span>
</div>
<div class="form-group">
<label>Slug Url</label>
<?php echo Form::text('slug_url', null,['class'=>'form-control']); ?>
<span class="text-danger error-text slug_url_error"> </span>
</div>
<div class="form-group">
<label>Description</label>
<?php echo Form::textarea('description', null,['class'=>'ckeditor','id' => 'editor1','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"> </span>
<script type="text/javascript">
CKEDITOR.replace('editor1', {
filebrowserUploadUrl: "{{route('admin.ckeditor.upload', ['_token' => csrf_token() ])}}",
filebrowserUploadMethod: 'form'
});
</script>
</div> 
@if(\App\Models\Blog::hasPublishColumns() && isset($authors) && count($authors))
@php
$__curAuthor = isset($get_record) ? $get_record->author_id : null;
if (empty($__curAuthor)) { $__defA = \App\Models\Author::defaultAuthor(); $__curAuthor = $__defA ? $__defA->id : null; }
@endphp
<div class="form-group">
<label>Author</label>
<select name="author_id" class="form-control">
@foreach($authors as $__a)
<option value="{{ $__a->id }}" {{ (int)$__curAuthor === (int)$__a->id ? 'selected' : '' }}>{{ $__a->name }}{{ $__a->designation ? ' - '.$__a->designation : '' }}{{ $__a->is_default ? ' (default)' : '' }}</option>
@endforeach
</select>
<small class="text-muted">Add or edit authors from the Authors menu.</small>
</div>
@else
<div class="form-group">
<label>Author Name</label>
<?php echo Form::text('author_name', null,['class'=>'form-control','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"> </span>
</div>
@endif
<div class="form-group">
<label>Title Tag</label>
<?php echo Form::textarea('title_tag', null,['class'=>'form-control','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"> </span>
</div>
<div class="form-group">
<label>Canonical Tag</label>
<?php echo Form::textarea('canonical_tag', null,['class'=>'form-control','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"></span>
</div>
<div class="form-group">
<label>Meta Keywords</label>
<?php echo Form::textarea('meta_keyword', null,['class'=>'form-control','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"> </span>
</div>
<div class="form-group">
<label>Meta Description</label>
<?php echo Form::textarea('meta_description', null,['class'=>'form-control','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"> </span>
</div>
<div class="form-group">
<label class="ltitle">Image Upload</label>
<div class="input-group">
<div class="custom-file">
<?php echo Form::file('image',array('class' => 'custom-file-input')); ?>
<label class="custom-file-label">Choose file</label>
</div>
</div>
<?php  if(isset($get_record)){ 
if(!empty($get_record->image)){ ?>
<img width="100" src="<?php echo asset("blog_images/".$get_record->image."")?>">
<?php }} ?>
<span class="text-danger error-text image_error"> <?php echo $errors->has('image')?$errors->first('image'):''; ?></span>
</div>

<div class="form-group">
<label class="ltitle">Banner Upload</label>
<div class="input-group">
<div class="custom-file">
<?php echo Form::file('banner',array('class' => 'custom-file-input')); ?>
<label class="custom-file-label">Choose file</label>
</div>
</div>
<?php  if(isset($get_record)){ 
if(!empty($get_record->banner)){ ?>
<img width="100" src="<?php echo asset("blog_images/".$get_record->banner."")?>">
<?php }} ?>
<span class="text-danger">  </span>
</div>

<div class="form-group">
<label>Image Alt [SEO]</label>
<?php echo Form::textarea('alt_tag', null,['class'=>'form-control','rows' => 0, 'cols' => 0]); ?>
<span class="text-danger"> <?php echo $errors->has('alt_tag')?$errors->first('alt_tag'):''; ?></span>
</div>
 
<div class="form-group">
<label>Sort Order</label>
<select name="sort_order" id="sort_order" class="form-control">
<?php echo GeneralHelper::sortOrder(@$get_record->id,"blogs","id","title");  ?>
</select>
</div>
 <div class="form-group">
<label class="ltitle">Active (Yes / No)</label>
<?php echo Form::select('status', array(1 => 'Yes', 0 => 'No'), null, array('class' => 'form-control')); ?>
</div>
@if(\App\Models\Blog::hasPublishColumns())
@php
$__ps = 'draft'; $__pa = ''; $__lu = ''; $__label = 'Draft';
if (isset($get_record)) {
    $__ps = $get_record->publish_status ?: 'published';
    $__label = $get_record->publishLabel();
    if ($__ps === 'scheduled' && $__label === 'Published') { $__ps = 'published'; }
    if (!empty($get_record->published_at)) { $__pa = \Carbon\Carbon::parse($get_record->published_at, 'UTC')->setTimezone('Asia/Kolkata')->format('Y-m-d\TH:i'); }
    if (!empty($get_record->last_updated_at)) { $__lu = \Carbon\Carbon::parse($get_record->last_updated_at, 'UTC')->setTimezone('Asia/Kolkata')->format('Y-m-d\TH:i'); }
}
@endphp
<div class="card card-outline card-info" style="padding:12px 16px;margin:10px 0 18px;border:1px solid #17a2b8;border-radius:6px;">
<h5 style="margin:0 0 10px;font-weight:600;">Publishing</h5>
@if(isset($get_record))<p style="margin:0 0 10px;">Current status: <strong>{{ $__label }}</strong></p>@endif
<div class="form-group">
<label>Publish Status</label>
<select name="publish_status" class="form-control">
<option value="draft" {{ $__ps === 'draft' ? 'selected' : '' }}>Draft (not visible on website)</option>
<option value="scheduled" {{ $__ps === 'scheduled' ? 'selected' : '' }}>Scheduled (goes live at the date-time below)</option>
<option value="published" {{ $__ps === 'published' ? 'selected' : '' }}>Published (visible now)</option>
</select>
<span class="text-danger error-text publish_status_error"></span>
</div>
<div class="form-group">
<label>Publish Date &amp; Time (IST)</label>
<input type="datetime-local" name="_publish_at_ist" value="{{ $__pa }}" class="form-control">
<small class="text-muted">Required for Scheduled. For Published, leave empty to use the current time.</small>
<span class="text-danger error-text _publish_at_ist_error"></span>
</div>
@if(isset($get_record))
<div class="form-group">
<label>Last Updated (IST)</label>
<input type="datetime-local" name="_last_updated_ist" value="{{ $__lu }}" class="form-control">
<small class="text-muted">Saving this blog sets Last Updated to now, unless you change the value here.</small>
</div>
@endif
</div>
@endif
<div class="form-group">
<?php echo Form::submit('Submit',['class' => 'btn btn-large btn-primary openbutton']); ?>
</div>
<?php echo Form::close(); ?>
</div>
</div>
@endsection