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

echo Form::model($get_record,array('id'=>'update','class' => 'product','url' => 'utpanel/product/update','autocomplete'=>false,'files'=>true,'method'=>'patch'));

echo Form::hidden('id');

} else { 

echo Form::open(array('id'=>'create','class' => 'product','url' => 'utpanel/product/store','autocomplete'=>false,'files'=>true)); 

}

?>

 

<div class="card-body">

<div class="row">

<div class="col-sm-6">

<div class="form-group">

<label>Title</label>

<?php echo Form::text('title', null,['id'=>'title','class'=>'form-control']); ?>

<span class="text-danger text-small error-text title_error"> </span>

</div>

</div>



<div class="col-sm-6">

<div class="form-group">

<label>Slug Url</label>

<?php echo Form::text('slug_url', null,['class'=>'slug_url form-control']); ?>

<span class="text-danger text-small error-text slug_url_error"> </span>

</div>

</div>



 

</div>



<div class="row">





<div class="col-sm-4">

<div class="form-group">

<label>Color</label>

<?php echo Form::text('color', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text color_error"> </span>

</div>

</div>



<div class="col-sm-4">

<div class="form-group">

<label>Finish</label>

<?php echo Form::text('finish', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text finish_error"> </span>

</div>

</div>

</div>



<div class="row">





<div class="col-sm-4">

<div class="form-group">

<label>Finishing Effects	</label>

<?php echo Form::text('finishing_effects', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text finishing_effects_error"> </span>

</div>

</div>



<div class="col-sm-4">

<div class="form-group">

<label>Primary Material</label>

<?php echo Form::text('material', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text material_error"> </span>

</div>

</div>

  

<div class="col-sm-4">

<div class="form-group">

<label>Production Time Line	</label>

<?php echo Form::text('production_time_line_effects', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text production_time_line_error"> </span>

</div>

</div>

</div>



<div class="row">

<div class="col-sm-4">

<div class="form-group">

<label>Seating</label>

<?php echo Form::text('seating', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text seating_error"> </span>

</div>

</div>



<div class="col-sm-4">

<div class="form-group">

<label>Style</label>

<?php echo Form::text('style', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text style_error"> </span>

</div>

</div>



<div class="col-sm-4">

<div class="form-group">

<label>Usage	</label>

<?php echo Form::text('usages', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text usage_error"> </span>

</div>

</div>

</div>





<div class="row">



<div class="col-sm-6">

<div class="form-group">

<label>Product Code</label>

<?php echo Form::text('product_code', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text product_code_error"> </span>

</div>

</div>



<div class="col-sm-6">

  <div class="form-group">

  <label>Price</label>

  <?php echo Form::text('price', null,['class'=>'form-control']); ?>

  <span class="text-danger text-small error-text price_error"> </span>

  </div>

  </div>

 

</div>




<div class="row">

  <div class="col-sm-6">

    <div class="form-group">

    <label>Related Product</label>

    <?php echo Form::text('rel_product', null,['class'=>'form-control']); ?>

    <div id="prod-related" class="well well-sm" style="height: 150px; overflow: auto;"> 

    @if(isset($get_record))

    @php 

    $col = explode(',',@$get_record->rel_product) 

    @endphp

    @foreach($get_record->rel_prod($col) as $rprod) 

    <div id="prod-related{{$rprod->id}}"><i class="typcn typcn-delete"></i>

    {{$rprod->title}}

    <input type="hidden" name="rel_product[]" value="{{$rprod->id}}" />

    </div>

    @endforeach 

    @endif

    </div>

    

    </div> 

       

    </div>



    

<div class="col-sm-6">

  <div class="form-group">

    <label>Discount%</label>

    <?php echo Form::text('discount', null,['class'=>'form-control']); ?>

    <span class="text-danger text-small error-text discount_error"> </span>

    </div>



<div class="form-group">

<label>Quantity</label>

<?php echo Form::text('quantity', null,['class'=>'form-control']); ?>

<span class="text-danger text-small error-text quantity_error"> </span>

</div>





</div>



 

 

</div>

 

<div class="row">

<div class="col-sm-6">



<label>Select Categories <span class="text-danger text-small error-text cat_id_error"> </span>

</label>

<div id="product-filter" class="scrollbox"> 

@if($categories)

@foreach($categories as $category) 

<?php $dash=''; 

$cats = explode(',',@$get_record->cat_id); ?>

@if(in_array($category->id, $cats))

@php $chk = "checked=checked"; @endphp

@else

@php $chk = ""; @endphp

@endif

<p style='padding:0px; margin:0px;'>

<input type="checkbox" name="cat_id[]" <?php echo $chk; ?> value="{{$category->id}}">

<?php $dash=''; ?>

@if(count($category->subchilds))

@include('admin/pages/subCategoryList-checkbox',['subchildcategories' => $category->subchilds])

@endif

<strong>{{$category->title}}</strong>  

</p>

@endforeach

@endif

</div>  

<div class="form-group">

<label>Searchkeyword</label>

<?php echo Form::textarea('searchkeyword', null,['class'=>'form-control','rows' => 7, 'cols' => 0]); ?>

<span class="text-danger text-small error-text searchkeyword_error"> </span>

</div>

  

</div>

<div class="col-sm-6">

<div class="form-group">

<label>Short Description</label>

<?php echo Form::textarea('short_desc', null,['class'=>'ckeditor']); ?>

</div>

</div>

</div>



 



<div class="row">

<div class="col-sm-6">

<div class="form-group">

<label>Title Tag</label>

<?php echo Form::textarea('title_tag', null,['class'=>'title_tag form-control','rows' => 0, 'cols' => 0]); ?>

<span class="text-danger"></span>

</div>



</div>

 



<div class="col-sm-6">

<div class="form-group">

<label>Canonical Tag</label>

<?php echo Form::textarea('canonical_tag', null,['class'=>'canonical_tag form-control','rows' => 0, 'cols' => 0]); ?>

<span class="text-danger"> </span>

</div>



</div>

 </div>



<div class="row">

<div class="col-sm-6">

<div class="form-group">

<label>Meta Keywords</label>

<?php echo Form::textarea('meta_keyword', null,['class'=>'meta_keyword form-control','rows' => 0, 'cols' => 0]); ?>

<span class="text-danger"> </span>

</div>

</div>



<div class="col-sm-6">

<div class="form-group">

<label>Meta Description</label>

<?php echo Form::textarea('meta_description', null,['class'=>'meta_description form-control','rows' => 0, 'cols' => 0]); ?>

<span class="text-danger"> </span>

</div>

</div>

</div>



<div class="row">

<div class="col-sm-6">

<div class="form-group">

<label class="ltitle">Image Upload</label>

<div class="input-group">

<div class="custom-file">

<?php echo Form::file('image',array('class' => 'custom-file-input')); ?>

<label class="custom-file-label">Choose file</label>

</div>

</div>

<?php if(isset($get_record)) { 

if(!empty($get_record->image)){ ?>

<img width="90" src="<?php echo asset("product_images/".$get_record->image."")?>">

<?php } } ?>

<span class="text-danger error-text image_error"> </span>

</div>

</div>





<div class="col-sm-6">

<div class="form-group">

<label class="ltitle">Banner Upload</label>

<div class="input-group">

<div class="custom-file">

<?php echo Form::file('banner',array('class' => 'custom-file-input')); ?>

<label class="custom-file-label">Choose file</label>

</div>

</div>

<?php if(isset($get_record)) { 

if(!empty($get_record->banner)){ ?>

<img width="90" src="<?php echo asset("product_images/".$get_record->banner."")?>">

<?php } } ?>

<span class="text-danger error-text banner_error"> </span>

</div>

</div>

</div>



<div class="row">

 

<div class="col-sm-6">

<div class="form-group">

<label>Image Alt [SEO]</label>

<?php echo Form::textarea('alt_tag', null,['class'=>'alt_tag form-control','rows' => 0, 'cols' => 0]); ?>

<span class="text-danger"> </span>

</div> 

</div>



<div class="col-sm-12">

<div class="form-group">

<label>Description</label>

<?php echo Form::textarea('description', null,['class'=>'ckeditor','id'=>'editor1','rows' => 0, 'cols' => 0]); ?>

<span class="text-danger">  </span>

<script type="text/javascript">

CKEDITOR.replace('editor1', {

filebrowserUploadUrl: "{{route('admin.ckeditor.upload', ['_token' => csrf_token() ])}}",

filebrowserUploadMethod: 'form'

});

</script>

</div>

</div>

</div>

<div class="row">
<div class="col-sm-6">

<div class="form-group">

<label>Materials Craftsmanship</label>

<?php echo Form::textarea('materials', null,['class'=>'ckeditor','rows' => 7, 'cols' => 0]); ?>

<span class="text-danger"></span>

</div>



</div>

<div class="col-sm-6">

<div class="form-group">

<label>Dimensions Specifications</label>

<?php echo Form::textarea('dimensions', null,['class'=>'ckeditor','rows' => 7, 'cols' => 0]); ?>

<span class="text-danger text-small error-text dimensions_error"> </span>

</div>

</div>


 
<div class="col-sm-6">

<div class="form-group">

<label>Additional Information</label>

<?php echo Form::textarea('care_longority', null,['class'=>'ckeditor','rows' => 7, 'cols' => 0]); ?>

<span class="text-danger"></span>

</div>
 
</div>

</div>

 

<div class="row">



<div class="col-sm-6">

<div class="form-group">

<label>Sort Order</label>

<select name="sort_order" id="sort_order" class="form-control">

<?php echo GeneralHelper::sortOrder(@$get_record->id,"products","id","title");  ?>

</select>

</div>

</div>



<div class="col-sm-6">

<div class="form-group">

<label class="ltitle">Status</label>

<?php echo Form::select('status', array(1 => 'Yes', 0 => 'No'), null, array('class' => 'form-control')); ?>

</div>

</div>

 

</div>

 

<div class="form-group">

<div class="form-check form-check-flat form-check-primary">

<label class="form-check-label">

<?php echo Form::checkbox('featured_product[]', '1'); ?>

Featured product  

<i class="input-helper"></i></label>

</div>

</div>



<div class="form-group">

<div class="form-check form-check-flat form-check-primary">

<label class="form-check-label">

<?php echo Form::checkbox('arrival_product[]', '1'); ?>

Arrival product

<i class="input-helper"></i></label>

</div>

</div>

 

<div class="row">

<div class="col-sm-12">

<?php echo Form::submit('Submit',['class' => 'btn btn-success float-right mt-2']); ?>

</div>

</div>

</div>



<?php echo Form::close(); ?>

</div>

<script>

$(document).ready(function() {

$('#title').keyup(function(e) {

var txtVal = $(this).val();

$('.title_tag').val(txtVal);

$('.slug_url').val(txtVal);

$('.canonical_tag').val(txtVal);

$('.meta_keyword').val(txtVal);

$('.meta_description').val(txtVal);

$('.alt_tag').val(txtVal);

});

});



</script> 

<script src="{{ asset('js/autocomplete.js')}}"></script>

<script>

$('input[name=\'rel_product\']').autocomplete({ 

'source': function(request, response) {  

$.ajax({

  url: "{{ route('admin.searchrelprods') }}",

  type: 'GET',

  dataType: 'json',

    data: {

    filter_name: encodeURIComponent(request),

    },

  success: function(json) {

	  response($.map(json, function(item) {

		  return {

			  label: item['title'],

			  value: item['id']

		  }

	  }));

  }

});

},

'select': function(item) {

$('input[name=\'rel_product\']').val('');

$('#prod-related' + item['value']).remove();

$('#prod-related').append('<div id="prod-related' + item['value'] + '"><i class="typcn typcn-delete"></i> ' + item['label'] + '<input type="hidden" name="rel_product[]" value="' + item['value'] + '" /></div>');

}

});

$('#prod-related').delegate('.typcn-delete', 'click', function() {

$(this).parent().remove();

});



</script>

@endsection