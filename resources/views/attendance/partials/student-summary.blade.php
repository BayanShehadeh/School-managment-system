{{-- $student with attendances loaded (current month) --}}
@php($summary = \App\Models\Attendance::summarize($student->attendances))
<h6 class="mt-3 mb-2">الحضور هذا الشهر
    @if ($summary['rate'] !== null)<span class="badge badge-light">{{ $summary['rate'] }}%</span>@endif
</h6>
@if ($summary['total'] === 0)
    <p class="text-muted mb-0">لا توجد سجلات حضور لهذا الشهر.</p>
@else
    <div class="mb-2">
        @foreach (\App\Models\Attendance::STATUSES as $value => $label)
            <span class="badge badge-{{ \App\Models\Attendance::COLORS[$value] }} ml-1">{{ $label }}: {{ $summary[$value] }}</span>
        @endforeach
    </div>
    @php($notPresent = $student->attendances->where('status', '!=', 'present')->sortByDesc('date')->take(5))
    @if ($notPresent->isNotEmpty())
        <table class="table table-sm mb-0">
            @foreach ($notPresent as $record)
                <tr>
                    <td>{{ $record->date->format('Y-m-d') }}</td>
                    <td><span class="text-{{ $record->color }}">{{ $record->status_name }}</span></td>
                    <td class="text-muted">{{ $record->note }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endif
