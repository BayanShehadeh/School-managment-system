<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function user($role)
    {
        return User::create(['name' => "U {$role}", 'email' => "{$role}@t.test", 'password' => 'x', 'role' => $role]);
    }

    public function test_admin_sees_school_stats_not_template_demo()
    {
        $this->actingAs($this->user(User::ROLE_ADMIN))->get('/dashboard')
            ->assertOk()->assertSee('المعلمون')->assertSee('إجراءات سريعة')
            ->assertDontSee('Followers')->assertDontSee('Revenue');
    }

    public function test_teacher_sees_own_sections()
    {
        $grade = Grade::create(['name' => 'المرحلة الابتدائية']);
        $classroom = $grade->classrooms()->create(['name' => 'الصف الأول']);
        $mine = $classroom->sections()->create(['name' => 'أ', 'grade_id' => $grade->id]);
        $classroom->sections()->create(['name' => 'ب', 'grade_id' => $grade->id]);

        $user = $this->user(User::ROLE_TEACHER);
        $user->teacher()->create(['specialization' => 'العلوم', 'gender' => 'female'])->sections()->attach($mine);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()->assertSee('العلوم')->assertSee('الصف الأول')->assertSee('فصولي')
            ->assertDontSee('Followers');

        $response = $this->get(route('teacher.sections'))->assertOk();
        $this->assertCount(1, $response->viewData('sections'));
    }

    public function test_teacher_without_profile_gets_a_notice()
    {
        $this->actingAs($this->user(User::ROLE_TEACHER))->get('/dashboard')
            ->assertOk()->assertSee('لم يتم إنشاء ملف معلم');
    }

    public function test_other_roles_get_welcome_page()
    {
        foreach ([User::ROLE_ACCOUNTANT, User::ROLE_STUDENT, User::ROLE_PARENT] as $role) {
            $user = $this->user($role);
            $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee($user->role_name);
        }
    }

    public function test_teacher_portal_is_teacher_only()
    {
        $this->actingAs($this->user(User::ROLE_ADMIN))->get(route('teacher.sections'))->assertForbidden();
    }
}
