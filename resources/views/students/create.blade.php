@extends('layouts.app')
@section('title', 'Add Student')
@section('heading', 'Student Registration')
@section('content')
    <div class="mb-4">
        <a href="{{ route('students.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Students
        </a>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="content-card">
                <!-- Form Heading -->
                <div class="mb-4">
                    <h4 class="fw-bold">
                        Register New Student
                    </h4>
                    <p class="text-muted">
                        Enter the student's information below.
                    </p>
                </div>
                <!-- Validation Errors -->
                @if($errors->any())
                    <div class="alert alert-danger">

                        <strong>
                            Please correct the following errors:
                        </strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <!-- Registration Form -->
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf
                    <h6 class="fw-bold mb-3">
                        Personal Information
                    </h6>
                    <div class="row g-3">
                        <!-- Student Name -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Student Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Enter full name">
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="example@gmail.com">
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <!-- Phone -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}" placeholder="10-digit mobile number">
                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">
                        Academic Information
                    </h6>
                    <div class="row g-3">
                        <!-- Course -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Select Course <span class="text-danger">*</span>
                            </label>
                            <select name="course" class="form-select @error('course') is-invalid @enderror">
                                <option value="">
                                    Select Course
                                </option>
                                @foreach(['PHP', 'Laravel', 'Python', 'ReactJS'] as $course)
                                    <option value="{{ $course }}" {{ old('course') == $course ? 'selected' : '' }}>
                                        {{ $course }}

                                    </option>
                                @endforeach
                            </select>
                            @error('course')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <!-- Marks -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Marks <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="marks" min="0" max="100"
                                class="form-control @error('marks') is-invalid @enderror" value="{{ old('marks') }}"
                                placeholder="Enter marks out of 100">
                            @error('marks')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <hr class="my-4">
                    <!-- Form Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('students.index') }}" class="btn btn-light border">
                            Cancel
                        </a>
                        <button type="reset" class="btn btn-outline-secondary">
                            Reset
                        </button>
                        <button type="submit" class="btn btn-primary">

                            PHP

                            <i class="bi bi-check-circle me-2"></i>
                            Register Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection