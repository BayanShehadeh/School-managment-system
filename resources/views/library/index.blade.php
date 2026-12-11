@extends('layouts.master')

@section('title')
    المكتبة
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'المكتبة'])
@endsection

@section('content')
@if ($canUpload)
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title">رفع ملف</h5>
                @if ($sections->isEmpty())
                    <p class="text-muted mb-0">لا توجد فصول متاحة لك للرفع.</p>
                @else
                    <form method="POST" action="{{ route('library.store') }}" enctype="multipart/form-data" class="form-row align-items-end">
                        @csrf
                        <div class="form-group col-md-3">
                            <label>الفصل <span class="text-danger">*</span></label>
                            @include('attendance.partials.section-select', ['section' => $sections->firstWhere('id', old('section_id', request('section_id')))])
                        </div>
                        <div class="form-group col-md-3">
                            <label>العنوان <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required maxlength="191" value="{{ old('title') }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label>وصف</label>
                            <input type="text" name="description" class="form-control" maxlength="191" value="{{ old('description') }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label>الملف <span class="text-danger">*</span> <small class="text-muted">(حتى 20 MB)</small></label>
                            <input type="file" name="file" class="form-control-file" required
                                accept="{{ collect(explode(',', \App\Models\LibraryFile::MIMES))->map(function ($e) { return '.' . $e; })->implode(',') }}">
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success"><i class="fa fa-upload"></i> رفع</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title">الملفات</h5>
                @if ($files->isEmpty())
                    <p class="text-muted mb-0">لا توجد ملفات بعد.</p>
                @else
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>العنوان</th>
                                    <th>الفصل</th>
                                    <th>الملف</th>
                                    <th>رفعه</th>
                                    <th>التاريخ</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($files as $file)
                                    <tr>
                                        <td>{{ $file->title }}@if ($file->description)<br><small class="text-muted">{{ $file->description }}</small>@endif</td>
                                        <td>{{ $file->section->classroom->name }} — {{ $file->section->name }}</td>
                                        <td><span class="badge badge-light text-uppercase">{{ $file->extension }}</span> {{ $file->size_label }}</td>
                                        <td>{{ optional($file->uploader)->name }}</td>
                                        <td>{{ $file->created_at->format('Y-m-d') }}</td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('library.download', $file) }}" class="btn btn-sm btn-primary" title="تحميل"><i class="fa fa-download"></i></a>
                                            @if (auth()->user()->isAdmin() || $file->uploaded_by === auth()->id())
                                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteFile{{ $file->id }}" title="حذف"><i class="fa fa-trash"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@foreach ($files as $file)
    @if (auth()->user()->isAdmin() || $file->uploaded_by === auth()->id())
        @include('partials.delete-modal', [
            'id' => 'deleteFile' . $file->id,
            'action' => route('library.destroy', $file),
            'message' => 'هل أنت متأكد من حذف الملف: ' . $file->title . '؟',
        ])
    @endif
@endforeach
@endsection
