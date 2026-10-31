<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\AdminStudentController; 
use App\Http\Controllers\Admin\AdminCandidateController;


Route::get('/', [StudentLoginController::class, 'showLogin'])->name('student.login');
Route::post('/student/login', [StudentLoginController::class, 'login'])->name('student.login.submit');
Route::post('/student/logout', [StudentLoginController::class, 'logout'])->name('student.logout');

Route::middleware('student.auth')->group(function () {
    Route::get('/vote', [VoteController::class, 'index'])->name('vote.index');
    Route::post('/vote/store', [VoteController::class, 'store'])->name('vote.store');
    Route::get('/vote/success', [VoteController::class, 'success'])->name('vote.success');
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Kelola Kandidat
        Route::get('/candidates', [AdminCandidateController::class, 'index'])->name('candidates.index');
        Route::get('/candidates/create', [AdminCandidateController::class, 'create'])->name('candidates.create');
        Route::post('/candidates', [AdminCandidateController::class, 'store'])->name('candidates.store');
        Route::get('/candidates/{id}/edit', [AdminCandidateController::class, 'edit'])->name('candidates.edit');
        Route::put('/candidates/{id}', [AdminCandidateController::class, 'update'])->name('candidates.update');
        Route::delete('/candidates/{id}', [AdminCandidateController::class, 'destroy'])->name('candidates.destroy');

        // Kelola Siswa
        Route::get('/students', [AdminStudentController::class, 'index'])->name('students.index');
        Route::post('/students', [AdminStudentController::class, 'store'])->name('students.store');
        Route::delete('/students/{id}', [AdminStudentController::class, 'destroy'])->name('students.destroy');
        Route::post('/students/import', [AdminStudentController::class, 'import'])->name('students.import');

        // Kelola Guru
        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
        Route::post('/teachers/import', [TeacherController::class, 'import'])->name('teachers.import');
    });
});