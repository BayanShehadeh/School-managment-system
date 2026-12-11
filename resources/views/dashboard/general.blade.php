@extends('layouts.master')

@section('title')
    لوحة التحكم
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'لوحة التحكم'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h4 class="mb-1">مرحباً، {{ auth()->user()->name }}</h4>
                <p class="text-muted mb-0">نوع الحساب: {{ auth()->user()->role_name }}</p>
                <p class="mb-0 mt-3">ستظهر هنا الخدمات الخاصة بحسابك عند إضافتها للنظام.</p>
            </div>
        </div>
    </div>
</div>
@endsection
