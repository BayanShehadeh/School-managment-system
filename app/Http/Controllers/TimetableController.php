<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TimetableController extends Controller
{
    /**
     * Admin: edit one section's weekly grid.
     */
    public function edit(Request $request)
    {
        $sections = Section::with('grade', 'classroom')->orderBy('grade_id')->orderBy('classroom_id')->orderBy('name')->get();
        $section = $request->filled('section_id') ? $sections->firstWhere('id', $request->query('section_id')) : null;
        $grid = $section ? TimetableEntry::grid($section->timetable()->get()) : collect();
        $teachers = $section ? $section->teachers()->with('user')->get()->sortBy('user.name') : collect();

        return view('timetable.edit', compact('sections', 'section', 'grid', 'teachers'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'slots' => ['nullable', 'array'],
            'slots.*.*.subject' => ['nullable', 'string', 'max:100'],
            'slots.*.*.teacher_id' => ['nullable', 'integer'],
        ]);

        $sectionTeachers = $section->teachers()->pluck('teachers.id')->all();
        $rows = [];
        foreach ($request->input('slots', []) as $day => $periods) {
            foreach ((array) $periods as $period => $slot) {
                $subject = trim($slot['subject'] ?? '');
                if ($subject === '' || !isset(TimetableEntry::DAYS[$day]) || !in_array((int) $period, TimetableEntry::periods(), true)) {
                    continue;
                }
                $teacherId = !empty($slot['teacher_id']) ? (int) $slot['teacher_id'] : null;
                if ($teacherId && !in_array($teacherId, $sectionTeachers, true)) {
                    $teacherId = null; // only teachers assigned to this section
                }
                $rows[] = ['day' => (int) $day, 'period' => (int) $period, 'subject' => $subject, 'teacher_id' => $teacherId];
            }
        }

        // teacher double-booking in another section
        foreach ($rows as $row) {
            if (!$row['teacher_id']) {
                continue;
            }
            $clash = TimetableEntry::with('section.classroom', 'teacher.user')
                ->where('teacher_id', $row['teacher_id'])->where('day', $row['day'])->where('period', $row['period'])
                ->where('section_id', '!=', $section->id)->first();
            if ($clash) {
                throw ValidationException::withMessages([
                    'slots' => sprintf('المعلم %s لديه حصة في %s — فصل %s يوم %s الحصة %d.',
                        $clash->teacher->user->name, $clash->section->classroom->name, $clash->section->name,
                        TimetableEntry::DAYS[$row['day']], $row['period']),
                ]);
            }
        }

        DB::transaction(function () use ($section, $rows) {
            $section->timetable()->delete();
            foreach ($rows as $row) {
                $section->timetable()->create($row);
            }
        });

        return redirect()->route('timetable.edit', ['section_id' => $section->id])->with('success', 'تم حفظ الجدول الدراسي');
    }

    /**
     * Read-only grid: teacher -> own lessons; student -> own section; parent -> each child's section.
     */
    public function mine(Request $request)
    {
        $user = $request->user();
        $tables = [];

        if ($user->teacher) {
            $entries = $user->teacher->timetable()->with('section.classroom')->get();
            $tables[] = ['title' => 'جدولي الأسبوعي', 'grid' => TimetableEntry::grid($entries), 'showSection' => true];
        } elseif ($user->student) {
            $section = $user->student->section;
            $tables[] = ['title' => $section->classroom->name . ' — فصل ' . $section->name, 'grid' => TimetableEntry::grid($section->timetable()->with('teacher.user')->get()), 'showSection' => false];
        } elseif ($user->guardian) {
            foreach ($user->guardian->students()->with('user', 'section.classroom')->get() as $child) {
                $tables[] = [
                    'title' => $child->user->name . ' (' . $child->section->classroom->name . ' — فصل ' . $child->section->name . ')',
                    'grid' => TimetableEntry::grid($child->section->timetable()->with('teacher.user')->get()),
                    'showSection' => false,
                ];
            }
        }

        return view('timetable.mine', compact('tables'));
    }
}
