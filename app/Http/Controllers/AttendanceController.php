<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Daily attendance sheets and monthly reports, for admins (any section)
 * and teachers (only the sections assigned to them).
 */
class AttendanceController extends Controller
{
    /**
     * Section/date picker, and the sheet for the chosen section and day.
     */
    public function index(Request $request)
    {
        $sections = $this->allowedSections($request);
        $date = $this->parseDate($request->query('date')) ?: today();
        $section = $request->filled('section_id') ? $sections->firstWhere('id', $request->query('section_id')) : null;

        abort_if($request->filled('section_id') && !$section, 403);

        $students = collect();
        $records = collect();
        if ($section) {
            $students = $section->students()->with('user')->get()->sortBy('user.name')->values();
            $records = Attendance::where('date', $date->toDateString())
                ->whereIn('student_id', $students->pluck('id'))
                ->get()->keyBy('student_id');
        }

        return view('attendance.index', compact('sections', 'section', 'date', 'students', 'records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'section_id' => ['required', 'integer'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'attendance' => ['required', 'array'],
            'attendance.*.status' => ['required', Rule::in(array_keys(Attendance::STATUSES))],
            'attendance.*.note' => ['nullable', 'string', 'max:191'],
        ]);

        $section = $this->allowedSections($request)->firstWhere('id', $data['section_id']);
        abort_unless($section, 403);

        // only students currently in this section can be marked
        $studentIds = $section->students()->pluck('id')->all();
        $date = Carbon::parse($data['date'])->toDateString();

        DB::transaction(function () use ($data, $studentIds, $section, $date, $request) {
            foreach ($data['attendance'] as $studentId => $entry) {
                if (!in_array((int) $studentId, $studentIds, true)) {
                    continue;
                }

                Attendance::updateOrCreate(
                    ['student_id' => $studentId, 'date' => $date],
                    [
                        'section_id' => $section->id,
                        'status' => $entry['status'],
                        'note' => $entry['note'] ?? null,
                        'recorded_by' => $request->user()->id,
                    ]
                );
            }
        });

        return redirect()->route('attendance.index', ['section_id' => $section->id, 'date' => $date])
            ->with('success', 'تم حفظ الحضور بنجاح');
    }

    /**
     * Monthly per-student summary for one section.
     */
    public function report(Request $request)
    {
        $sections = $this->allowedSections($request);
        $month = $this->parseMonth($request->query('month')) ?: today()->startOfMonth();
        $section = $request->filled('section_id') ? $sections->firstWhere('id', $request->query('section_id')) : null;

        abort_if($request->filled('section_id') && !$section, 403);

        $rows = collect();
        $days = collect();
        if ($section) {
            $records = Attendance::where('section_id', $section->id)
                ->whereBetween('date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
                ->get();

            $days = $records->pluck('date')->map->toDateString()->unique()->sort()->values();
            $byStudent = $records->groupBy('student_id');

            $rows = $section->students()->with('user')->get()->sortBy('user.name')->values()
                ->map(function ($student) use ($byStudent) {
                    return [
                        'student' => $student,
                        'summary' => Attendance::summarize($byStudent->get($student->id, collect())),
                    ];
                });
        }

        return view('attendance.report', compact('sections', 'section', 'month', 'rows', 'days'));
    }

    /**
     * Admins see every section; teachers only their own.
     */
    private function allowedSections(Request $request)
    {
        $user = $request->user();

        $query = $user->isAdmin()
            ? Section::query()
            : optional($user->teacher)->sections() ?? Section::whereRaw('1 = 0');

        return $query->with('grade', 'classroom')
            ->orderBy('sections.grade_id')->orderBy('sections.classroom_id')->orderBy('sections.name')
            ->get();
    }

    private function parseDate($value)
    {
        try {
            $date = $value ? Carbon::createFromFormat('Y-m-d', $value)->startOfDay() : null;
        } catch (\Exception $e) {
            return null;
        }

        return $date && $date->lte(today()) ? $date : null;
    }

    private function parseMonth($value)
    {
        try {
            return $value ? Carbon::createFromFormat('Y-m-d', $value . '-01')->startOfMonth() : null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
