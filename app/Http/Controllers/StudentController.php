<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.student', [
            'name' => 'Erwin',
            'course' => 'Laravel',
            'marks' => 85
        ]);
    }
    public function students()
    {
        $students = [
            ['name' => 'John', 'course' => 'PHP', 'marks' => 80],
            ['name' => 'Alex', 'course' => 'Laravel', 'marks' => 90],
            ['name' => 'Sara', 'course' => 'Python', 'marks' => 70]
        ];
        return view('students.student', compact('students'));
    }
}
