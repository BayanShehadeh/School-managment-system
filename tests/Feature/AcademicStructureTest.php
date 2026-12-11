<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicStructureTest extends TestCase
{
    use RefreshDatabase;

    private function admin()
    {
        return User::create(['name' => 'Admin', 'email' => 'a@t.test', 'password' => 'x', 'role' => User::ROLE_ADMIN]);
    }

    public function test_pages_render_for_admin()
    {
        $this->seed(\Database\Seeders\AcademicStructureSeeder::class);
        $admin = $this->admin();

        foreach (['grades.index', 'classrooms.index', 'sections.index'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk()->assertSee('المرحلة الابتدائية');
        }
    }

    public function test_non_admin_is_forbidden()
    {
        $teacher = User::create(['name' => 'T', 'email' => 't@t.test', 'password' => 'x', 'role' => User::ROLE_TEACHER]);

        $this->actingAs($teacher)->get(route('grades.index'))->assertForbidden();
        $this->actingAs($teacher)->post(route('grades.store'), ['name' => 'X'])->assertForbidden();
    }

    public function test_full_crud_flow()
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('grades.store'), ['name' => 'ابتدائي'])->assertSessionHas('success');
        $grade = Grade::firstWhere('name', 'ابتدائي');

        // duplicate grade name rejected
        $this->post(route('grades.store'), ['name' => 'ابتدائي'])->assertSessionHasErrors('name');

        $this->post(route('classrooms.store'), ['grade_id' => $grade->id, 'name' => 'الأول'])->assertSessionHas('success');
        $classroom = Classroom::firstWhere('name', 'الأول');

        // classrooms JSON for dependent dropdown
        $this->getJson(route('grades.classrooms', $grade))->assertExactJson([['id' => $classroom->id, 'name' => 'الأول']]);

        $this->post(route('sections.store'), [
            'grade_id' => $grade->id, 'classroom_id' => $classroom->id, 'name' => 'أ', 'status' => '1',
        ])->assertSessionHas('success');
        $section = Section::firstWhere('name', 'أ');
        $this->assertTrue($section->status);

        // unchecked status => inactive
        $this->put(route('sections.update', $section), [
            'grade_id' => $grade->id, 'classroom_id' => $classroom->id, 'name' => 'أ',
        ])->assertSessionHas('success');
        $this->assertFalse($section->fresh()->status);

        // can't delete parents that still have children
        $this->delete(route('grades.destroy', $grade))->assertSessionHas('error');
        $this->delete(route('classrooms.destroy', $classroom))->assertSessionHas('error');

        $this->delete(route('sections.destroy', $section))->assertSessionHas('success');
        $this->delete(route('classrooms.destroy', $classroom))->assertSessionHas('success');
        $this->delete(route('grades.destroy', $grade))->assertSessionHas('success');
        $this->assertSame(0, Grade::count());
    }

    public function test_section_classroom_must_belong_to_grade()
    {
        $admin = $this->admin();
        $g1 = Grade::create(['name' => 'G1']);
        $g2 = Grade::create(['name' => 'G2']);
        $c2 = $g2->classrooms()->create(['name' => 'C2']);

        $this->actingAs($admin)->post(route('sections.store'), [
            'grade_id' => $g1->id, 'classroom_id' => $c2->id, 'name' => 'أ',
        ])->assertSessionHasErrors('classroom_id');
    }

    public function test_same_classroom_name_allowed_in_different_grades()
    {
        $admin = $this->admin();
        $g1 = Grade::create(['name' => 'G1']);
        $g2 = Grade::create(['name' => 'G2']);
        $g1->classrooms()->create(['name' => 'الأول']);

        $this->actingAs($admin)->post(route('classrooms.store'), ['grade_id' => $g2->id, 'name' => 'الأول'])
            ->assertSessionHas('success');
        $this->post(route('classrooms.store'), ['grade_id' => $g1->id, 'name' => 'الأول'])
            ->assertSessionHasErrors('name');
    }
}
