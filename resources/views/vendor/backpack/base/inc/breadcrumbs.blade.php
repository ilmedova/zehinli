@if (config('backpack.base.breadcrumbs') && isset($breadcrumbs) && is_array($breadcrumbs) && count($breadcrumbs))
<style>
    .navbar-brand{
        opacity: 1!important;
        margin-top: 6px;
    }
    @media(max-width:600px){
        .navbar-brand{
            display: none!important;
        }
    }
</style>
	<nav aria-label="breadcrumb" class="d-none d-lg-block">
	  <ol class="breadcrumb">
	  	@foreach ($breadcrumbs as $label => $link)
	  		@if ($link)
			    <li class="breadcrumb-item text-capitalize"><a href="{{ $link }}">{{ $label }}</a></li>
	  		@else
			    <li class="breadcrumb-item text-capitalize active" aria-current="page">{{ $label }}</li>
	  		@endif
	  	@endforeach
          <li class="breadcrumb-menu d-md-down-none">
            <div class="btn-group" role="group" aria-label="Button group">
                <a class="btn" href="/admin"><i class="la la-area-chart"></i> &nbsp;Dashboard</a>
            </div>
          </li>
	  </ol>
	</nav>
@endif
