@extends('layouts.app')
@section('title', 'Add Teacher')
@section('heading', 'Add Teacher')
@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="fw-bold mb-1">
                Register New Teacher
            </h4>
            <p class="text-muted">
                Enter the teacher details below.
            </p>
        </div>
        <div class="content-card">
            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif
            <form action="{{ route('teacher.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    {{-- Name --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Teachers Name
                        </label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Enter full name" required>
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Email Address
                        </label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="Enter email address" required>
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    {{-- Phone --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Phone Number
                        </label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}" placeholder="10-digit phone number" maxlength="10" required>
                        @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    {{-- Date of Birth --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Date of Birth
                        </label>
                        <input type="date" name="date_of_birth"
                            class="form-control @error('date_of_birth') is-invalid @enderror"
                            value="{{ old('date_of_birth') }}">

                        @error('date_of_birth')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    {{-- Course --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Course
                        </label>
                        <select name="course" class="form-select @error('course') is-invalid @enderror" required>
                            <option value="">
                                Select Course
                            </option>
                            <option value="PHP" {{ old('course') == 'PHP' ? 'selected' : '' }}>
                                PHP
                            </option>
                            <option value="Laravel" {{ old('course') == 'Laravel' ? 'selected' : '' }}>
                                Laravel
                            </option>
                            <option value="Python" {{ old('course') == 'Python' ? 'selected' : '' }}>
                                Python
                            </option>
                            <option value="ReactJS" {{ old('course') == 'ReactJS' ? 'selected' : '' }}>
                                ReactJS
                            </option>
                        </select>

                        @error('course')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    {{-- Marks --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Experience
                        </label>
                        <input type="number" name="experience" class="form-control @error('marks') is-invalid @enderror"
                            value="{{ old('experience') }}" min="0" max="50" placeholder="Enter Experience" required>
                        @error('experience')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <hr class="my-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>
                        Register Teacher
                    </button>

                    <a href="{{ route('teacher.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection