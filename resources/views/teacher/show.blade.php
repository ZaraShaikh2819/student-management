@extends('layouts.app')
@section('title', 'Teacher Details')
@section('heading', 'Teacher Details')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">
                    Teacher Profile
                </h4>
                <p class="text-muted mb-0">
                    View registered teacher information.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('teacher.edit', $teacher) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Teacher

                </a>
                <a href="{{ route('teacher.index') }}" class="btn btn-outline-secondary">
                    Back
                </a>
            </div>
        </div>
        <div class="content-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:65px;height:65px;background:#F0E8F8;color:#692386;">
                    <i class="bi bi-person-fill fs-2"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-1">
                        {{ $teacher->name }}
                    </h4>
                    <span class="text-muted">
                        Teacher ID: #{{ $teacher->id }}
                    </span>
                </div>
            </div>
            <hr>
            <div class="row g-4">
                <div class="col-md-6">

                    <label class="text-muted small">
                        Email Address
                    </label>
                    <p class="fw-semibold">
                        {{ $teacher->email }}
                    </p>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small">
                        Phone Number
                    </label>
                    <p class="fw-semibold">
                        {{ $teacher->phone }}
                    </p>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small">
                        Date of Birth
                    </label>
                    <p class="fw-semibold">
                        {{ $teacher->date_of_birth
        ? \Illuminate\Support\Carbon::parse($teacher->date_of_birth)->format('d M Y')
        : 'Not provided' }}
                    </p>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small">
                        Course
                    </label>
                    <p class="fw-semibold">
                        {{ $teacher->course }}
                    </p>

                </div>
                <div class="col-md-6">
                    <label class="text-muted small">
                        Experience
                    </label>
                    <p class="fw-semibold">
                        {{ $teacher->experience }}
                    </p>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small">
                        Registration Date
                    </label>
                    <p class="fw-semibold">
                        {{ $teacher->created_at->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection