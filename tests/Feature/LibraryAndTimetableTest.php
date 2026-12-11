<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\LibraryFile;
use App\Models\TimetableEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LibraryAndTimetableTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $teacher;
    private $mine;
    private $other;
    private $student;
    private $parent;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->admin = $this->user('admin', User::ROLE_ADMIN);
        $grade = Grade::create(['name' => 'G']);
        $classroom = $grade->classrooms()->create(['name' => 'الصف الأول']);
        $this->mine = $classroom->sections()->create(['name' => 'أ', 'grade_id' => $grade->id]);
        $this->other = $classroom->sections()->create(['name' => 'ب', 'grade_id' => $grade->id]);

        $this->teacher = $this->user('teacher', User::ROLE_TEACHER);
        $this->teacher->teacher()->create(['specialization' => 'S', 'gender' => 'male'])->sections()->attach([$this->mine->id, $this->other->id]);
        // not assigned to "other" for uploads: detach after timetable setup where needed

        $this->parent = $this->user('parent', User::ROLE_PARENT);
        $guardian = $this->parent->guardian()->create(['phone' => '1']);
        $this->student = $this->user('student', User::ROLE_STUDENT);
        $this->student->student()->create([
            'guardian_id' => $guardian->id, 'grade_id' => $grade->id, 'classroom_id' => $classroom->id,
            'section_id' => $this->mine->id, 'gender' => 'male', 'birth_date' => '2018-01-01',
        ]);
    }

    private function user($key, $role)
    {
        return User::create(['name' => $key, 'email' => "{$key}@t.test", 'password' => 'x', 'role' => $role]);
    }

    private function upload($user, $section, $name = 'درس.pdf')
    {
        return $this->actingAs($user)->post(route('library.store'), [
            'section_id' => $section->id, 'title' => 'الدرس الأول',
            'file' => UploadedFile::fake()->create($name, 100, 'application/pdf'),
        ]);
    }

    public function test_teacher_uploads_and_section_members_download()
    {
        $this->upload($this->teacher, $this->mine)->assertSessionHas('success');
        $file = LibraryFile::first();
        Storage::disk('local')->assertExists($file->path);

        $this->actingAs($this->student)->get(route('library.index'))->assertOk()->assertSee('الدرس الأول');
        $this->get(route('library.download', $file))->assertOk();
        $this->actingAs($this->parent)->get(route('library.download', $file))->assertOk();
        $this->actingAs($this->admin)->get(route('library.download', $file))->assertOk();

        // a student of another section can't
        $file->update(['section_id' => $this->other->id]);
        $this->actingAs($this->student)->get(route('library.download', $file))->assertForbidden();
        $this->get(route('library.index'))->assertDontSee('الدرس الأول');
    }

    public function test_upload_rules_and_delete()
    {
        $this->teacher->teacher->sections()->detach($this->other->id);
        $this->upload($this->teacher, $this->other)->assertForbidden();
        $this->upload($this->teacher, $this->mine, 'virus.exe')->assertSessionHasErrors('file');
        $this->actingAs($this->student)->post(route('library.store'), [])->assertForbidden();

        $this->upload($this->teacher, $this->mine);
        $file = LibraryFile::first();

        $other = $this->user('t2', User::ROLE_TEACHER);
        $other->teacher()->create(['specialization' => 'S', 'gender' => 'male'])->sections()->attach($this->mine);
        $this->actingAs($other)->delete(route('library.destroy', $file))->assertForbidden();

        $this->actingAs($this->teacher)->delete(route('library.destroy', $file))->assertSessionHas('success');
        Storage::disk('local')->assertMissing($file->path);
        $this->assertSame(0, LibraryFile::count());

        $this->actingAs($this->user('acc', User::ROLE_ACCOUNTANT))->get(route('library.index'))->assertForbidden();
    }

    public function test_admin_builds_timetable_and_everyone_sees_it()
    {
        $teacherId = $this->teacher->teacher->id;

        $this->actingAs($this->admin)->get(route('timetable.edit', ['section_id' => $this->mine->id]))->assertOk();
        $this->put(route('timetable.update', $this->mine), ['slots' => [
            0 => [1 => ['subject' => 'رياضيات', 'teacher_id' => $teacherId], 2 => ['subject' => '', 'teacher_id' => '']],
            1 => [1 => ['subject' => 'علوم', 'teacher_id' => '']],
            9 => [1 => ['subject' => 'invalid day']],
        ]])->assertSessionHas('success');
        $this->assertSame(2, TimetableEntry::count());

        // double-booking the same teacher in another section is refused
        $this->put(route('timetable.update', $this->other), ['slots' => [
            0 => [1 => ['subject' => 'رياضيات', 'teacher_id' => $teacherId]],
        ]])->assertSessionHasErrors('slots');
        $this->assertSame(0, $this->other->timetable()->count());

        // re-saving replaces the grid
        $this->put(route('timetable.update', $this->mine), ['slots' => [0 => [1 => ['subject' => 'لغة عربية']]]]);
        $this->assertSame(1, TimetableEntry::count());
        $this->put(route('timetable.update', $this->mine), ['slots' => [0 => [1 => ['subject' => 'رياضيات', 'teacher_id' => $teacherId]]]]);

        $this->actingAs($this->teacher)->get(route('timetable.mine'))->assertOk()->assertSee('رياضيات')->assertSee('الصف الأول');
        $this->actingAs($this->student)->get(route('timetable.mine'))->assertOk()->assertSee('رياضيات')->assertSee('teacher');
        $this->actingAs($this->parent)->get(route('timetable.mine'))->assertOk()->assertSee('رياضيات');

        $this->actingAs($this->teacher)->get(route('timetable.edit'))->assertForbidden();
    }
}
