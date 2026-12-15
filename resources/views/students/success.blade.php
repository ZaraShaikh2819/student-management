@extends('layouts.app')
@section('title', 'Registration Successful')
@section('heading', 'Registration Confirmation')
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="content-card text-center">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size:65px">
                    </i>
                </div>
                <h3 class="fw-bold text-success">
                    Registration Successful!

                </h3>
                <p class="text-muted">
                    The submitted student information has passed
                    validation successfully.
                </p>
                <hr>
                <h5 class="fw-bold mb-3">
                    Submitted Student Information
                </h5>
                <div class="text-start">
                    <p>
                        <strong>Name:</strong>
                        {{ $data['name'] }}
                    </p>
                    <p>
                        <strong>Email:</strong>
                        {{ $data['email'] }}
                    </p>
                    <p>
                        <strong>Phone:</strong>
                        {{ $data['phone'] }}
                    </p>
                    <p>
                        <strong>Course:</strong>
                        {{ $data['course'] }}
                    </p>
                    <p>
                        <strong>Marks:</strong>
                        {{ $data['marks'] }}
                    </p>
                </div>
                <div class="alert alert-info text-start">
                    <i class="bi bi-info-circle me-2"></i>
                    This is a demonstration confirmation.
                    Student information has not yet been permanently
                    saved in the database.
                </div>
                <a href="{{ route('students.index') }}" class="btn btn-primary">
                    Back to Students
                </a>
            </div>
        </div>
    </div>
@endsection