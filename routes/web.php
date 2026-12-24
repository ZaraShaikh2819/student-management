<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

Route::get('/about', [PageController::class, 'about'])
    ->name('about');

Route::get('/contact', [PageController::class, 'contact'])
    ->name('contact');

Route::get('/teacher', [TeacherController::class, 'index'])
    ->name('teacher.index');

// Display registration form
Route::get(
    '/students/create',
    [StudentController::class, 'create']
)->name('students.create');
// Process registration form
Route::post(
    '/students',
    [StudentController::class, 'store']
)->name('students.store');

Route::resource('students', StudentController::class);

// Display registration form
Route::get(
    '/teacher/create',
    [TeacherController::class, 'create']
)->name('teacher.create');
// Process registration form
Route::post(
    '/teacher',
    [TeacherController::class, 'store']
)->name('teacher.store');

Route::resource('teacher', TeacherController::class);