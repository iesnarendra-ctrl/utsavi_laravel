<div class="blog-right"> 
<!--<div class="searchwidget">-->
<!--<form>-->
<!--<div class="field">-->
<!--<div class="control is-expanded">-->
<!--<input class="input" type="text" placeholder="Search...">-->
<!--<button type="submit" class="button">-->
<!--<span class="icon">-->
<!--  <i class="fa fa-search"></i>-->
<!--</span>-->
<!--</button>-->
<!--</div>-->
<!--</div>-->
<!--</form>-->
<!--</div>-->
@if(!$blogcats->isEmpty())
<div class="widgetlink">
<h3 class="widget-title ">Categories</h3>
<ul>
@foreach($blogcats as $blgcats)
<li><a href="{{ url('blogs/'.$blgcats->slug_url) }}">{{ $blgcats->title }} <span class="float-end"></span></a></li>
@endforeach
</ul>
</div>
@endif
</div>