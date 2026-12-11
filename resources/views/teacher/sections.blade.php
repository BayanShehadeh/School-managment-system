@extends('layouts.master')

@section('title')
    فصولي
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'فصولي'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                @include('teacher.partials.sections-table', ['sections' => $sections, 'showColleagues' => true])
            </div>
        </div>
    </div>
</div>
@endsection
