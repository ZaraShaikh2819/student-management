<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeachertController;

Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

Route::get('/about', [PageController::class, 'about'])
    ->name('about');

Route::get('/contact', [PageController::class, 'contact'])
    ->name('contact');

Route::get('/teacher', [TeachertController::class, 'index'])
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

// Display registration form
Route::get(
    '/teacher/create',
    [TeachertController::class, 'create']
)->name('teacher.create');
// Process registration form
Route::post(
    '/teacher',
    [TeachertController::class, 'store']
)->name('teacher.store');