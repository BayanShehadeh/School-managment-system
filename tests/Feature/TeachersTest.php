<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TeachersTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $sections;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@t.test', 'password' => 'x', 'role' => User::ROLE_ADMIN]);
        $grade = Grade::create(['name' => 'G']);
        $classroom = $grade->classrooms()->create(['name' => 'C']);
        $this->sections = collect(['أ', 'ب'])->map(function ($name) use ($grade, $classroom) {
            return $classroom->sections()->create(['name' => $name, 'grade_id' => $grade->id]);
        });
    }

    private function payload(array $overrides = [])
    {
        return array_merge([
            'name' => 'أحمد علي',
            'email' => 'ahmad@t.test',
            'password' => 'secret123',
            'specialization' => 'الرياضيات',
            'gender' => 'male',
            'phone' => '0790000000',
            'joining_date' => '2025-09-01',
            'sections' => [$this->sections[0]->id],
        ], $overrides);
    }

    public function test_pages_render()
    {
        $this->actingAs($this->admin)->post(route('teachers.store'), $this->payload());
        $teacher = Teacher::first();

        $this->get(route('teachers.index'))->assertOk()->assertSee('أحمد علي')->assertSee('C - أ');
        $this->get(route('teachers.create'))->assertOk();
        $this->get(route('teachers.edit', $teacher))->assertOk()->assertSee('ahmad@t.test');
        $this->get(route('sections.index'))->assertOk()->assertSee('أحمد علي');
    }

    public function test_create_makes_teacher_account_that_can_log_in()
    {
        $this->actingAs($this->admin)->post(route('teachers.store'), $this->payload())
            ->assertRedirect(route('teachers.index'));

        $user = User::firstWhere('email', 'ahmad@t.test');
        $this->assertSame(User::ROLE_TEACHER, $user->role);
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertEquals([$this->sections[0]->id], $user->teacher->sections->pluck('id')->all());

        auth()->logout();
        $this->post('/login', ['email' => 'ahmad@t.test', 'password' => 'secret123']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_update_keeps_password_when_blank_and_resyncs_sections()
    {
        $this->actingAs($this->admin)->post(route('teachers.store'), $this->payload());
        $teacher = Teacher::first();
        $oldHash = $teacher->user->password;

        $this->put(route('teachers.update', $teacher), $this->payload([
            'name' => 'أحمد محمد', 'password' => '', 'sections' => [$this->sections[1]->id],
        ]))->assertSessionHas('success');

        $teacher->refresh();
        $this->assertSame('أحمد محمد', $teacher->user->name);
        $this->assertSame($oldHash, $teacher->user->password);
        $this->assertEquals([$this->sections[1]->id], $teacher->sections->pluck('id')->all());

        // no sections ticked => all unassigned
        $this->put(route('teachers.update', $teacher), $this->payload(['password' => '', 'sections' => null]));
        $this->assertCount(0, $teacher->fresh()->sections);
    }

    public function test_validation()
    {
        $this->actingAs($this->admin)->post(route('teachers.store'), $this->payload(['email' => 'admin@t.test']))
            ->assertSessionHasErrors('email');
        $this->post(route('teachers.store'), $this->payload(['password' => '']))->assertSessionHasErrors('password');
        $this->post(route('teachers.store'), $this->payload(['gender' => 'x']))->assertSessionHasErrors('gender');
        $this->post(route('teachers.store'), $this->payload(['sections' => [999]]))->assertSessionHasErrors('sections.0');
        $this->assertSame(0, Teacher::count());
    }

    public function test_delete_removes_account_and_assignments()
    {
        $this->actingAs($this->admin)->post(route('teachers.store'), $this->payload());
        $teacher = Teacher::first();

        $this->delete(route('teachers.destroy', $teacher))->assertSessionHas('success');

        $this->assertNull(User::firstWhere('email', 'ahmad@t.test'));
        $this->assertSame(0, Teacher::count());
        $this->assertDatabaseCount('section_teacher', 0);
    }

    public function test_only_admin_can_manage_teachers()
    {
        $accountant = User::create(['name' => 'A', 'email' => 'acc@t.test', 'password' => 'x', 'role' => User::ROLE_ACCOUNTANT]);

        $this->actingAs($accountant)->get(route('teachers.index'))->assertForbidden();
        $this->post(route('teachers.store'), $this->payload())->assertForbidden();
    }
}
