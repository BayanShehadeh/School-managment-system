@extends('layouts.master')

@php($editing = $guardian->exists)
@php($pageTitle = $editing ? 'تعديل بيانات ولي الأمر' : 'إضافة ولي أمر')

@section('title')
    {{ $pageTitle }}
@stop

@section('page-header')
    @include('partials.page-header', ['title' => $pageTitle, 'parent' => 'أولياء الأمور'])
@endsection

@section('content')
<form action="{{ $editing ? route('guardians.update', $guardian) : route('guardians.store') }}" method="POST">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title">بيانات الحساب</h5>
                    @include('partials.account-fields', ['user' => $guardian->user])

                    <h5 class="card-title mt-3">البيانات الشخصية</h5>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>رقم الهاتف <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required maxlength="20" dir="ltr"
                                value="{{ old('phone', $guardian->phone) }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label>رقم الهوية</label>
                            <input type="text" name="national_id" class="form-control" maxlength="30" dir="ltr"
                                value="{{ old('national_id', $guardian->national_id) }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label>المهنة</label>
                            <input type="text" name="job" class="form-control" maxlength="100"
                                value="{{ old('job', $guardian->job) }}">
                        </div>
                        <div class="form-group col-md-12 mb-0">
                            <label>العنوان</label>
                            <input type="text" name="address" class="form-control" maxlength="191"
                                value="{{ old('address', $guardian->address) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-30">
        <button type="submit" class="btn btn-success">{{ $editing ? 'حفظ التعديلات' : 'حفظ' }}</button>
        <a href="{{ route('guardians.index') }}" class="btn btn-secondary">إلغاء</a>
    </div>
</form>
@endsection
