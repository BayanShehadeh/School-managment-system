{{-- School logo, or the school name as text until public/{{ config('app.logo') }} exists. $mini: icon-only variant. --}}
@php($logoPath = config('app.logo'))
@if ($logoPath && file_exists(public_path($logoPath)))
    <img src="{{ asset($logoPath) }}" alt="{{ config('app.name') }}" style="{{ ($height ?? null) ? 'height:' . $height : '' }}">
@elseif (!empty($mini))
    <i class="fa fa-graduation-cap text-success"></i>
@else
    <span class="text-success font-weight-bold text-nowrap" style="font-size:1.4rem"><i class="fa fa-graduation-cap"></i> {{ config('app.name') }}</span>
@endif
