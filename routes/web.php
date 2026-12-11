<?php

use App\Http\Controllers\Academic\ClassroomController;
use App\Http\Controllers\Academic\GradeController;
use App\Http\Controllers\Academic\SectionController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Finance\AccountController;
use App\Http\Controllers\Finance\FeeController;
use App\Http\Controllers\Finance\PaymentController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\Teacher\SectionController as TeacherSectionController;
use App\Http\Controllers\TimetableController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| There is no public registration: accounts are created by the admin.
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});
Route::post('logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Library and timetables: what each user sees is limited to their sections in the controllers.
    Route::middleware('role:admin,teacher,student,parent')->group(function () {
        Route::get('library', [LibraryController::class, 'index'])->name('library.index');
        Route::get('library/{file}/download', [LibraryController::class, 'download'])->name('library.download');
    });
    Route::get('timetable', [TimetableController::class, 'mine'])->name('timetable.mine')->middleware('role:teacher,student,parent');

    // Admin: academic structure, timetable, teachers, guardians, students
    Route::middleware('role:admin')->group(function () {
        // grades (المراحل) > classrooms (الصفوف) > sections (الفصول)
        Route::resource('grades', GradeController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('grades/{grade}/classrooms', [ClassroomController::class, 'byGrade'])->name('grades.classrooms');
        Route::resource('classrooms', ClassroomController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('sections', SectionController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('timetable/manage', [TimetableController::class, 'edit'])->name('timetable.edit');
        Route::put('timetable/{section}', [TimetableController::class, 'update'])->name('timetable.update');

        Route::resource('teachers', TeacherController::class)->except(['show']);
        Route::resource('guardians', GuardianController::class);
        Route::resource('students', StudentController::class);
    });

    // Admin + Accountant: fees & payments
    Route::middleware('role:admin,accountant')->prefix('finance')->name('finance.')->group(function () {
        Route::resource('fees', FeeController::class)->except(['show']);
        Route::post('fees/{fee}/apply', [FeeController::class, 'apply'])->name('fees.apply');
        Route::get('accounts', [AccountController::class, 'index'])->name('accounts.index');
        Route::get('accounts/{student}', [AccountController::class, 'show'])->name('accounts.show');
        Route::post('accounts/{student}/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });

    // Admin + Teacher: attendance, library uploads (teachers limited to their own sections)
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

        Route::post('library', [LibraryController::class, 'store'])->name('library.store');
        Route::delete('library/{file}', [LibraryController::class, 'destroy'])->name('library.destroy');
    });

    // Teacher portal
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('sections', [TeacherSectionController::class, 'index'])->name('sections');
    });
});
