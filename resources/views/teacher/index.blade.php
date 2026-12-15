@extends('layouts.app')
@section('title', 'Teacher')
@section('heading', 'Teacher Management')
@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold">
                Teachers Records
            </h4>
            <p class="text-muted mb-0">
                View and manage Teachers.
            </p>
        </div>
        <button class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            <a href="{{ route('teacher.create') }}" class="btn btn-primary">
                Manage Teacher
            </a>
        </button>
    </div>
    <!Doctype html>
    <html>

    <head>
        <title>Teachers</title>
    </head>

    <body>
        <div class="content-card">
            <div class="d-flex justify-content-between table-responsive">
                <table class="table table-hover" border="1" cellpadding="10">
                    <tr>
                        <th>Teacher ID</th>
                        <th>Name</th>
                        <th>Course</th>
                    </tr>
                    @foreach($teacher as $teachers)
                        <tr>
                            <td>{{ $teachers['id'] }}</td>
                            <td>{{ $teachers['name'] }}</td>
                            <td>{{ $teachers['course'] }}</td>
                        </tr>

                    @endforeach
                </table>
            </div>
        </div>
    </body>

    </html>
    <!-- Statistics --><br><br>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted">
                    Total Teachers
                </small>
                <h3 class="fw-bold mt-2">
                    {{ $totalteacher }}
                </h3>

            </div>
        </div>

    </div>
    </div>
    </div>
@endsection