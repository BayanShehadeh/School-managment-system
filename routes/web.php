<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Public registration is disabled: accounts are created by the admin.
*/

Auth::routes(['register' => false, 'reset' => false, 'confirm' => false, 'verify' => false]);

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', 'DashboardController')->name('dashboard');

    // Admin: academic structure, students, teachers, users
    Route::middleware('role:admin')->group(function () {

        // Academic structure: grades (المراحل) > classrooms (الصفوف) > sections (الفصول)
        Route::namespace('Academic')->group(function () {
            Route::resource('grades', 'GradeController')->only(['index', 'store', 'update', 'destroy']);
            Route::get('grades/{grade}/classrooms', 'ClassroomController@byGrade')->name('grades.classrooms');
            Route::resource('classrooms', 'ClassroomController')->only(['index', 'store', 'update', 'destroy']);
            Route::resource('sections', 'SectionController')->only(['index', 'store', 'update', 'destroy']);
        });

        Route::namespace('Admin')->group(function () {
            Route::resource('teachers', 'TeacherController')->except(['show']);
            Route::resource('guardians', 'GuardianController');
            Route::resource('students', 'StudentController');
        });
    });

    // Admin + Accountant: fees & payments
    Route::middleware('role:admin,accountant')->group(function () {
        //
    });

    // Teacher: library uploads, timetable
    Route::middleware('role:admin,teacher')->group(function () {
        // Teachers are further limited to their own sections inside the controller.
        Route::get('attendance', 'AttendanceController@index')->name('attendance.index');
        Route::post('attendance', 'AttendanceController@store')->name('attendance.store');
        Route::get('attendance/report', 'AttendanceController@report')->name('attendance.report');
    });

    // Teacher portal
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->namespace('Teacher')->group(function () {
        Route::get('sections', 'SectionController@index')->name('sections');
    });

    // Parent portal
    Route::middleware('role:parent')->prefix('parent')->name('parent.')->group(function () {
        //
    });

    // Student portal
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        //
    });
});
