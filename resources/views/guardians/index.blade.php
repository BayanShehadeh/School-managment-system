@extends('layouts.master')

@section('title')
    أولياء الأمور
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'أولياء الأمور', 'parent' => 'الإدارة'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <a href="{{ route('guardians.create') }}" class="btn btn-success mb-3"><i class="fa fa-plus"></i> إضافة ولي أمر</a>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الهاتف</th>
                                <th>رقم الهوية</th>
                                <th>المهنة</th>
                                <th>عدد الأبناء</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($guardians as $guardian)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href="{{ route('guardians.show', $guardian) }}">{{ $guardian->user->name }}</a></td>
                                    <td>{{ $guardian->user->email }}</td>
                                    <td dir="ltr" class="text-right">{{ $guardian->phone }}</td>
                                    <td>{{ $guardian->national_id }}</td>
                                    <td>{{ $guardian->job }}</td>
                                    <td>{{ $guardian->students_count }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('guardians.show', $guardian) }}" class="btn btn-primary btn-sm" title="عرض"><i class="fa fa-eye"></i></a>
                                        <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-info btn-sm" title="تعديل"><i class="fa fa-edit"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteGuardian{{ $guardian->id }}" title="حذف"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach ($guardians as $guardian)
    @include('partials.delete-modal', [
        'id' => 'deleteGuardian' . $guardian->id,
        'action' => route('guardians.destroy', $guardian),
        'message' => 'هل أنت متأكد من حذف ولي الأمر: ' . $guardian->user->name . '؟ سيتم حذف حساب الدخول الخاص به أيضاً.',
    ])
@endforeach
@endsection
