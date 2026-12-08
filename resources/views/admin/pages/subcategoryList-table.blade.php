<?php $dash.='--> '; ?>
@foreach($subchildcategories as $subcategory)
   @if(count($subcategory->subchilds))
        @include('admin/pages/subcategoryList-table',['subchildcategories' => $subcategory->subchilds])
    @endif
     {{$subcategory->title}}{{$dash}}
@endforeach