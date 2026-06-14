<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserStudentController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\StudentDashboardController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| SMS Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Students CRUD
    Route::resource('students', StudentController::class);

    // Create Student + User
    Route::get('/student-user/create', [UserStudentController::class, 'create'])
        ->name('student-user.create');

    Route::post('/student-user/store', [UserStudentController::class, 'store'])
        ->name('student-user.store');

    // Import Excel
    Route::get('/students/import', [ImportController::class, 'showImportForm'])
        ->name('students.import.form');

    Route::post('/students/import', [ImportController::class, 'import'])
        ->name('students.import');

    // Export Excel
    Route::get('/students/export', [ImportController::class, 'export'])
        ->name('students.export');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

        Route::resource('courses',     CourseController::class);
Route::resource('enrollments', EnrollmentController::class);
Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
Route::get('/attendance/bulk', [AttendanceController::class, 'bulkCreate'])
    ->name('attendance.bulk');

Route::post('/attendance/bulk', [AttendanceController::class, 'bulkStore'])
    ->name('attendance.bulk.store');
Route::resource('results',     ResultController::class);
Route::get('/results-analytics', [ResultController::class, 'analytics'])
    ->name('results.analytics');
});

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index']);
    });

Route::middleware(['auth','role:teacher'])
    ->prefix('teacher')
    ->group(function () {

        Route::get('/dashboard', [TeacherDashboardController::class, 'index']);
    });

Route::middleware(['auth','role:student'])
    ->prefix('student')
    ->group(function () {

        Route::get('/dashboard', [StudentDashboardController::class, 'index']);
    });

require __DIR__.'/auth.php';