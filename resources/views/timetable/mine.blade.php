@extends('layouts.master')

@section('title')
    الجدول الدراسي
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'الجدول الدراسي'])
@endsection

@section('content')
@forelse ($tables as $table)
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title">{{ $table['title'] }}</h5>
                <div class="table-responsive">
                    <table class="table table-bordered text-center mb-0">
                        <thead>
                            <tr>
                                <th>اليوم</th>
                                @foreach (\App\Models\TimetableEntry::periods() as $period)
                                    <th>الحصة {{ $period }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (\App\Models\TimetableEntry::DAYS as $day => $dayName)
                                <tr>
                                    <th>{{ $dayName }}</th>
                                    @foreach (\App\Models\TimetableEntry::periods() as $period)
                                        @php($entry = $table['grid']->get("$day-$period"))
                                        <td>
                                            @if ($entry)
                                                <strong>{{ $entry->subject }}</strong><br>
                                                <small class="text-muted">
                                                    {{ $table['showSection'] ? $entry->section->classroom->name . ' — ' . $entry->section->name : optional(optional($entry->teacher)->user)->name }}
                                                </small>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="card card-statistics"><div class="card-body text-muted">لا يوجد جدول دراسي لعرضه.</div></div>
@endforelse
@endsection
