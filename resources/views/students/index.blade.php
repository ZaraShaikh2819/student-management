@extends('layouts.app')
@section('title', 'Students')
@section('heading', 'Student Management')
@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold">
                Student Records
            </h4>
            <p class="text-muted mb-0">
                View and manage registered students.
            </p>
        </div>
        <button class="btn btn-primary">
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Add Student
            </a>
        </button>
    </div>
    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted">
                    Total Students
                </small>
                <h3 class="fw-bold mt-2">
                    {{ $totalStudents }}
                </h3>

            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted">
                    Passed Students
                </small>
                <h3 class="fw-bold text-success mt-2">
                    {{ $passedStudents }}
                </h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted">
                    Failed Students
                </small>
                <h3 class="fw-bold text-danger mt-2">
                    {{ $failedStudents }}
                </h3>
            </div>
        </div>
    </div>
    <!-- Student Table -->
    <div class="content-card">
        <div class="d-flex justify-content-between
                                    align-items-center mb-3">
            <h5 class="fw-bold mb-0">
                All Students
            </h5>
            <span class="badge text-bg-light">
                {{ $totalStudents }} Records
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Marks</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>
                                #{{ $student['id'] }}
                            </td>
                            <td class="fw-semibold">
                                {{ $student['name'] }}
                            </td>
                            <td>
                                {{ $student['email'] }}
                            </td>
                            <td>
                                <span class="badge text-bg-light">
                                    {{ $student['course'] }}
                                </span>
                            </td>
                            <td>
                                {{ $student['marks'] }}/100

                                PHP

                            </td>
                            <td>
                                @if($student['marks'] >= 40)
                                    <span class="badge text-bg-success">
                                        Pass
                                    </span>
                                @else
                                    <span class="badge text-bg-danger">
                                        Fail
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No students found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection