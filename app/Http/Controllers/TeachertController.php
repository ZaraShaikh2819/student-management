<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class TeachertController extends Controller
{
    // Display student listing
    public function index()
    {
        $teacher = [
            [
                'id' => 1,
                'name' => 'Aashima Syal',
                'email' => 'aashima.syal@gmail.com',
                'course' => 'PHP'
            ],
            [
                'id' => 2,
                'name' => 'Sanjana Khemke',

                'email' => 'sanjana.khemke@gmail.com',
                'course' => 'Laravel'
            ],
            [
                'id' => 3,
                'name' => 'Manoj Singh',
                'email' => 'manoj.singh@gmail.com',
                'course' => 'Python'
            ],
            [
                'id' => 4,
                'name' => 'Sanjay Mishra',
                'email' => 'sanjay.mishra@gmail.com',
                'course' => 'ReactJS'
            ]
        ];
        $totalteacher = count($teacher);
        return view('teacher.index', compact(
            'teacher',
            'totalteacher'
        ));
    }
    // Display registration form
    public function create()
    {
        return view('teacher.create');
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
        ]);
        // Only validated data is processed
        $data = $request->only([
            'name',
            'email',
            'phone',
            'course'
        ]);
        // Return confirmation page
        return view('teacher.success', compact('data'));
    }
}
