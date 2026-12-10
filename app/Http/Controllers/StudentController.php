<?php
namespace App\Http\Controllers;
class StudentController extends Controller
{
    public function index()
    {
        $students = [
            [
                'id' => 1,
                'name' => 'Rahul Sharma',
                'email' => 'rahul@gmail.com',
                'course' => 'PHP',
                'marks' => 85
            ],
            [
                'id' => 2,
                'name' => 'Priya Shah',
                'email' => 'priya@gmail.com',

                'course' => 'Laravel',
                'marks' => 92
            ],
            [
                'id' => 3,
                'name' => 'Aman Khan',
                'email' => 'aman@gmail.com',
                'course' => 'Python',
                'marks' => 35
            ],
            [
                'id' => 4,
                'name' => 'Sneha Patil',
                'email' => 'sneha@gmail.com',
                'course' => 'ReactJS',
                'marks' => 78
            ]
        ];
        $totalStudents = count($students);
        $passedStudents = count(array_filter(
            $students,
            fn($student) => $student['marks'] >= 40
        ));
        $failedStudents = $totalStudents - $passedStudents;
        return view('students.index', compact(
            'students',
            'totalStudents',
            'passedStudents',
            'failedStudents'
        ));
    }
}