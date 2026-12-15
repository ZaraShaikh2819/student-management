<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class StudentController extends Controller
{
    // Display student listing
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
    // Display registration form
    public function create()
    {
        return view('students.create');
    }
    // Process registration form
    public function store(Request $request)
    {
        // Validate submitted data
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'course' => 'required|string',

            'marks' => 'required|integer|between:0,100',
        ]);
        // Only validated data is processed
        $data = $request->only([
            'name',
            'email',
            'phone',
            'course',
            'marks'
        ]);
        // Return confirmation page
        return view('students.success', compact('data'));
    }
}