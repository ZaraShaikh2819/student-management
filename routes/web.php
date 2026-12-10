<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;

Route::get('/', [PageController::class, 'home'])
->name('home');

Route::get('/students', [StudentController::class, 'index'])
->name('students.index');

Route::get('/about', [PageController::class, 'about'])
->name('about');

Route::get('/contact', [PageController::class, 'contact'])
->name('contact');