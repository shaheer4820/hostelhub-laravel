<?php

use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ComplaintController as StudentComplaintController;
use App\Http\Controllers\Student\NoticeController as StudentNoticeController;
use App\Models\Student;

// Test route
Route::get('/test-students', function () {
    $students = Student::take(5)->get();
    return response()->json($students);
});

// Custom login routes (NO Auth::routes())
Route::get('/login', [CustomLoginController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomLoginController::class, 'login']);
Route::post('/logout', [CustomLoginController::class, 'logout'])->name('logout');

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// ========== PROTECTED ADMIN ROUTES ==========
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('students', StudentController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('fees', FeeController::class);
    Route::resource('complaints', ComplaintController::class)->except(['create', 'store', 'show', 'edit']);
    Route::resource('visitors', VisitorController::class)->except(['show']);
    Route::resource('notices', NoticeController::class)->except(['show']);
});

// ========== PROTECTED STUDENT ROUTES ==========
Route::middleware(['auth'])->prefix('student')->name('student.')->group(function () {

    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    Route::get('/complaints', [StudentComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/complaints', [StudentComplaintController::class, 'store'])->name('complaints.store');

    Route::get('/notices', [StudentNoticeController::class, 'index'])->name('notices.index');
});
