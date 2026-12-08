<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeachertController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return "Welcome to Laravel";
})->name('home');

Route::get('/about', function () {
    return "About Laravel Project";
})->name('about');

Route::get('/student/{id}', function ($id) {
    return "Student ID : " . $id;
})->name('student');

Route::get('/students/{id}/{name}', function ($id, $name) {
    return "Student ID : " . $id . "<br>Name : " . $name;
})->name('students');

Route::get('/staff/{staff_id}/{staff_name}/{role}/{salary}', function ($staff_id, $staff_name, $role, $salary) {
    return "Student ID : " . $staff_id . "<br>Name : " . $staff_name . "<br>Role : " . $role . "<br>Salary : " . $salary;
})->name('staff');

Route::get('/student', [StudentController::class, 'students']);

Route::get('/students', [TeachertController::class, 'students']);