<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuardiansAndStudentsTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $grade;
    private $classroom;
    private $section;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@t.test', 'password' => 'x', 'role' => User::ROLE_ADMIN]);
        $this->grade = Grade::create(['name' => 'المرحلة الابتدائية']);
        $this->classroom = $this->grade->classrooms()->create(['name' => 'الصف الأول']);
        $this->section = $this->classroom->sections()->create(['name' => 'أ', 'grade_id' => $this->grade->id]);
    }

    private function makeGuardian()
    {
        $this->actingAs($this->admin)->post(route('guardians.store'), [
            'name' => 'خالد أحمد', 'email' => 'khaled@t.test', 'password' => 'secret123', 'phone' => '0791234567',
        ])->assertRedirect(route('guardians.index'));

        return Guardian::first();
    }

    private function studentPayload(Guardian $guardian, array $overrides = [])
    {
        return array_merge([
            'name' => 'سارة خالد', 'email' => 'sara@t.test', 'password' => 'secret123',
            'guardian_id' => $guardian->id, 'grade_id' => $this->grade->id,
            'classroom_id' => $this->classroom->id, 'section_id' => $this->section->id,
            'gender' => 'female', 'birth_date' => '2018-05-01', 'admission_date' => '2025-09-01',
        ], $overrides);
    }

    public function test_guardian_crud_creates_parent_account()
    {
        $guardian = $this->makeGuardian();
        $this->assertSame(User::ROLE_PARENT, $guardian->user->role);

        $this->get(route('guardians.index'))->assertOk()->assertSee('خالد أحمد');
        $this->get(route('guardians.show', $guardian))->assertOk();
        $this->get(route('guardians.edit', $guardian))->assertOk();

        $this->put(route('guardians.update', $guardian), [
            'name' => 'خالد محمود', 'email' => 'khaled@t.test', 'password' => '', 'phone' => '0790000000',
        ])->assertSessionHas('success');
        $this->assertSame('خالد محمود', $guardian->fresh()->user->name);

        $this->delete(route('guardians.destroy', $guardian))->assertSessionHas('success');
        $this->assertSame(0, User::where('role', User::ROLE_PARENT)->count());
    }

    public function test_student_crud_and_pages()
    {
        $guardian = $this->makeGuardian();

        $this->get(route('students.create', ['guardian_id' => $guardian->id]))->assertOk();
        $this->post(route('students.store'), $this->studentPayload($guardian))->assertRedirect(route('students.index'));

        $student = Student::first();
        $this->assertSame(User::ROLE_STUDENT, $student->user->role);

        $this->get(route('students.index'))->assertOk()->assertSee('سارة خالد');
        $this->get(route('students.index', ['section_id' => $this->section->id]))->assertOk()->assertSee('سارة خالد');
        $this->get(route('students.show', $student))->assertOk()->assertSee('خالد أحمد');
        $this->get(route('students.edit', $student))->assertOk();
        $this->get(route('guardians.show', $guardian))->assertOk()->assertSee('سارة خالد');
        $this->get(route('sections.index'))->assertOk();

        $this->put(route('students.update', $student), $this->studentPayload($guardian, ['name' => 'سارة', 'password' => '']))
            ->assertSessionHas('success');
        $this->assertSame('سارة', $student->fresh()->user->name);

        $this->delete(route('students.destroy', $student))->assertSessionHas('success');
        $this->assertSame(0, Student::count());
        $this->assertNull(User::firstWhere('email', 'sara@t.test'));
    }

    public function test_student_placement_must_be_consistent()
    {
        $guardian = $this->makeGuardian();
        $otherGrade = Grade::create(['name' => 'المتوسطة']);
        $otherClassroom = $otherGrade->classrooms()->create(['name' => 'X']);
        $otherSection = $otherClassroom->sections()->create(['name' => 'ب', 'grade_id' => $otherGrade->id]);

        $this->post(route('students.store'), $this->studentPayload($guardian, ['section_id' => $otherSection->id]))
            ->assertSessionHasErrors('section_id');
        $this->post(route('students.store'), $this->studentPayload($guardian, ['classroom_id' => $otherClassroom->id]))
            ->assertSessionHasErrors('classroom_id');
        $this->post(route('students.store'), $this->studentPayload($guardian, ['birth_date' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors('birth_date');
        $this->assertSame(0, Student::count());
    }

    public function test_cannot_delete_guardian_or_section_with_students()
    {
        $guardian = $this->makeGuardian();
        $this->post(route('students.store'), $this->studentPayload($guardian));

        $this->delete(route('guardians.destroy', $guardian))->assertSessionHas('error');
        $this->delete(route('sections.destroy', $this->section))->assertSessionHas('error');

        $otherClassroom = $this->grade->classrooms()->create(['name' => 'الصف الثاني']);
        $this->put(route('sections.update', $this->section), [
            'grade_id' => $this->grade->id, 'classroom_id' => $otherClassroom->id, 'name' => 'أ', 'status' => 1,
        ])->assertSessionHas('error');

        $this->assertSame(1, Guardian::count());
        $this->assertSame($this->classroom->id, $this->section->fresh()->classroom_id);
    }

    public function test_parent_and_student_dashboards()
    {
        $guardian = $this->makeGuardian();
        $this->post(route('students.store'), $this->studentPayload($guardian));

        $this->actingAs($guardian->user)->get('/dashboard')->assertOk()->assertSee('سارة خالد')->assertSee('الصف الأول');
        $this->actingAs(Student::first()->user)->get('/dashboard')->assertOk()->assertSee('خالد أحمد');

        // parents and students can't reach admin pages
        $this->actingAs($guardian->user)->get(route('students.index'))->assertForbidden();
    }
}
