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

    // Library: everyone signed in; what they see is limited to their sections in the controller.
    Route::get('library', 'LibraryController@index')->name('library.index')->middleware('role:admin,teacher,student,parent');
    Route::get('library/{file}/download', 'LibraryController@download')->name('library.download')->middleware('role:admin,teacher,student,parent');
    Route::get('timetable', 'TimetableController@mine')->name('timetable.mine')->middleware('role:teacher,student,parent');

    // Admin: academic structure, students, teachers, users
    Route::middleware('role:admin')->group(function () {

        // Academic structure: grades (المراحل) > classrooms (الصفوف) > sections (الفصول)
        Route::namespace('Academic')->group(function () {
            Route::resource('grades', 'GradeController')->only(['index', 'store', 'update', 'destroy']);
            Route::get('grades/{grade}/classrooms', 'ClassroomController@byGrade')->name('grades.classrooms');
            Route::resource('classrooms', 'ClassroomController')->only(['index', 'store', 'update', 'destroy']);
            Route::resource('sections', 'SectionController')->only(['index', 'store', 'update', 'destroy']);
        });

        Route::get('timetable/manage', 'TimetableController@edit')->name('timetable.edit');
        Route::put('timetable/{section}', 'TimetableController@update')->name('timetable.update');

        Route::namespace('Admin')->group(function () {
            Route::resource('teachers', 'TeacherController')->except(['show']);
            Route::resource('guardians', 'GuardianController');
            Route::resource('students', 'StudentController');
        });
    });

    // Admin + Accountant: fees & payments
    Route::middleware('role:admin,accountant')->prefix('finance')->name('finance.')->namespace('Finance')->group(function () {
        Route::resource('fees', 'FeeController')->except(['show']);
        Route::post('fees/{fee}/apply', 'FeeController@apply')->name('fees.apply');
        Route::get('accounts', 'AccountController@index')->name('accounts.index');
        Route::get('accounts/{student}', 'AccountController@show')->name('accounts.show');
        Route::post('accounts/{student}/payments', 'PaymentController@store')->name('payments.store');
        Route::get('payments', 'PaymentController@index')->name('payments.index');
        Route::get('payments/{payment}', 'PaymentController@show')->name('payments.show');
        Route::delete('payments/{payment}', 'PaymentController@destroy')->name('payments.destroy');
    });

    // Admin + Teacher: attendance, library uploads
    Route::middleware('role:admin,teacher')->group(function () {
        // Teachers are further limited to their own sections inside the controller.
        Route::get('attendance', 'AttendanceController@index')->name('attendance.index');
        Route::post('attendance', 'AttendanceController@store')->name('attendance.store');
        Route::get('attendance/report', 'AttendanceController@report')->name('attendance.report');

        Route::post('library', 'LibraryController@store')->name('library.store');
        Route::delete('library/{file}', 'LibraryController@destroy')->name('library.destroy');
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
