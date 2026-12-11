<div class="{{ $col ?? 'col-xl-3 col-lg-6 col-md-6' }} mb-30">
    <div class="card card-statistics h-100">
        <div class="card-body">
            <div class="clearfix">
                <div class="float-left">
                    <span class="text-{{ $color }}"><i class="fa {{ $icon }} highlight-icon" aria-hidden="true"></i></span>
                </div>
                <div class="float-right text-right">
                    <p class="card-text text-dark">{{ $label }}</p>
                    <h4>{{ $value }}</h4>
                </div>
            </div>
            @isset($route)
                <p class="text-muted pt-3 mb-0 mt-2 border-top">
                    <a href="{{ route($route) }}" class="text-muted"><i class="fa fa-arrow-left mr-1"></i> عرض التفاصيل</a>
                </p>
            @endisset
        </div>
    </div>
</div>
