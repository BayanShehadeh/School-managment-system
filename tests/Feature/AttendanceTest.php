<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $teacherUser;
    private $mySection;
    private $otherSection;
    private $students;
    private $guardian;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->user('admin', User::ROLE_ADMIN);
        $grade = Grade::create(['name' => 'G']);
        $classroom = $grade->classrooms()->create(['name' => 'الصف الأول']);
        $this->mySection = $classroom->sections()->create(['name' => 'أ', 'grade_id' => $grade->id]);
        $this->otherSection = $classroom->sections()->create(['name' => 'ب', 'grade_id' => $grade->id]);

        $this->teacherUser = $this->user('teacher', User::ROLE_TEACHER);
        $this->teacherUser->teacher()->create(['specialization' => 'S', 'gender' => 'male'])->sections()->attach($this->mySection);

        $this->guardian = $this->user('parent', User::ROLE_PARENT)->guardian()->create(['phone' => '1']);
        $this->students = collect(['سارة', 'علي'])->map(function ($name, $i) {
            return $this->user("s{$i}", User::ROLE_STUDENT, $name)->student()->create([
                'guardian_id' => $this->guardian->id, 'grade_id' => $this->mySection->grade_id,
                'classroom_id' => $this->mySection->classroom_id, 'section_id' => $this->mySection->id,
                'gender' => 'female', 'birth_date' => '2018-01-01',
            ]);
        });
    }

    private function user($key, $role, $name = null)
    {
        return User::create(['name' => $name ?: $key, 'email' => "{$key}@t.test", 'password' => 'x', 'role' => $role]);
    }

    private function sheet($date, array $statuses, $section = null)
    {
        $entries = [];
        foreach ($this->students as $i => $student) {
            $entries[$student->id] = ['status' => $statuses[$i], 'note' => $statuses[$i] === 'excused' ? 'مريض' : null];
        }

        return ['section_id' => ($section ?: $this->mySection)->id, 'date' => $date, 'attendance' => $entries];
    }

    public function test_teacher_takes_and_updates_attendance()
    {
        $date = today()->toDateString();

        $this->actingAs($this->teacherUser)
            ->get(route('attendance.index', ['section_id' => $this->mySection->id, 'date' => $date]))
            ->assertOk()->assertSee('سارة')->assertSee('علي');

        $this->post(route('attendance.store'), $this->sheet($date, ['present', 'absent']))->assertSessionHas('success');
        $this->assertSame(2, Attendance::count());

        // saving again updates instead of duplicating
        $this->post(route('attendance.store'), $this->sheet($date, ['late', 'excused']))->assertSessionHas('success');
        $this->assertSame(2, Attendance::count());
        $this->assertSame('late', Attendance::firstWhere('student_id', $this->students[0]->id)->status);
        $this->assertSame('مريض', Attendance::firstWhere('student_id', $this->students[1]->id)->note);
        $this->assertSame($this->teacherUser->id, Attendance::first()->recorded_by);

        $this->get(route('attendance.index', ['section_id' => $this->mySection->id, 'date' => $date]))
            ->assertSee('تم تسجيل الحضور لهذا اليوم مسبقاً');
    }

    public function test_teacher_cannot_touch_other_sections()
    {
        $this->actingAs($this->teacherUser)
            ->get(route('attendance.index', ['section_id' => $this->otherSection->id]))->assertForbidden();
        $this->post(route('attendance.store'), $this->sheet(today()->toDateString(), ['present', 'present'], $this->otherSection))
            ->assertForbidden();
        $this->get(route('attendance.report', ['section_id' => $this->otherSection->id]))->assertForbidden();
        $this->assertSame(0, Attendance::count());
    }

    public function test_admin_can_use_any_section_and_students_from_other_sections_are_ignored()
    {
        $outsider = $this->user('x', User::ROLE_STUDENT)->student()->create([
            'guardian_id' => $this->guardian->id, 'grade_id' => $this->otherSection->grade_id,
            'classroom_id' => $this->otherSection->classroom_id, 'section_id' => $this->otherSection->id,
            'gender' => 'male', 'birth_date' => '2018-01-01',
        ]);

        $payload = $this->sheet(today()->toDateString(), ['present', 'present']);
        $payload['attendance'][$outsider->id] = ['status' => 'absent'];

        $this->actingAs($this->admin)->post(route('attendance.store'), $payload)->assertSessionHas('success');
        $this->assertSame(2, Attendance::count());
        $this->assertNull(Attendance::firstWhere('student_id', $outsider->id));

        $this->get(route('attendance.index'))->assertOk()->assertSee('فصل ب');
    }

    public function test_future_dates_and_bad_statuses_are_rejected()
    {
        $this->actingAs($this->teacherUser)
            ->post(route('attendance.store'), $this->sheet(today()->addDay()->toDateString(), ['present', 'present']))
            ->assertSessionHasErrors('date');
        $this->post(route('attendance.store'), $this->sheet(today()->toDateString(), ['present', 'sleeping']))
            ->assertSessionHasErrors();
        $this->assertSame(0, Attendance::count());
    }

    public function test_monthly_report_counts_and_rate()
    {
        $this->actingAs($this->teacherUser);
        $this->post(route('attendance.store'), $this->sheet(today()->startOfMonth()->toDateString(), ['present', 'absent']));
        if (today()->day > 1) {
            $this->post(route('attendance.store'), $this->sheet(today()->toDateString(), ['late', 'absent']));
        }

        $response = $this->get(route('attendance.report', ['section_id' => $this->mySection->id, 'month' => today()->format('Y-m')]))
            ->assertOk();

        $rows = $response->viewData('rows')->keyBy(function ($row) { return $row['student']->user->name; });
        $this->assertSame(100, $rows['سارة']['summary']['rate']);
        $this->assertSame(0, $rows['علي']['summary']['rate']);
        $this->assertSame(today()->day > 1 ? 2 : 1, $rows['علي']['summary']['absent']);
    }

    public function test_parent_and_student_see_attendance_summary()
    {
        $this->actingAs($this->teacherUser)
            ->post(route('attendance.store'), $this->sheet(today()->toDateString(), ['absent', 'present']));

        $this->actingAs($this->guardian->user)->get('/dashboard')->assertOk()->assertSee('الحضور هذا الشهر')->assertSee('غائب: 1');
        $this->actingAs($this->students[0]->user)->get('/dashboard')->assertOk()->assertSee('غائب: 1');
        $this->actingAs($this->admin)->get(route('students.show', $this->students[0]))->assertOk()->assertSee('غائب: 1');
    }

    public function test_other_roles_have_no_access()
    {
        $this->actingAs($this->guardian->user)->get(route('attendance.index'))->assertForbidden();
        $this->actingAs($this->user('acc', User::ROLE_ACCOUNTANT))->get(route('attendance.report'))->assertForbidden();
    }
}
