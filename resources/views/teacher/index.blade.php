@extends('layouts.app')
@section('title', 'Teacher')
@section('heading', 'Teacher Management')
@section('content')
    <div class="container-fluid">
        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Teachers</h4>
                <p class="text-muted mb-0">
                    Manage all registered Teachers.
                </p>
            </div>
            <a href="{{ route('teacher.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Add Teacher
            </a>
        </div>
        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>
            </div>
        @endif
        {{-- Teacher Statistics --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="content-card">
                    <div class="text-muted small">
                        Total Teachers
                    </div>
                    <h3 class="fw-bold mb-0">

                        {{ $teacher->count() }}
                    </h3>
                </div>
            </div>
        </div>
        {{-- Student Table --}}
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    Teachers Records
                </h5>
                <span class="badge bg-light text-dark">
                    {{ $teacher->count() }} Records
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>

                            <th>ID</th>
                            <th>Teacher Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Experience</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teacher as $teacher)
                            <tr>
                                <td>{{ $teacher->id }}</td>
                                <td class="fw-semibold">
                                    {{ $teacher->name }}
                                </td>
                                <td>{{ $teacher->email }}</td>
                                <td>{{ $teacher->phone }}</td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $teacher->course }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $teacher->experience }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">

                                        {{-- View --}}
                                        <a href="{{ route('teacher.show', $teacher->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('teacher.edit', $teacher->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('teacher.destroy', $teacher->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this teacher?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-people fs-1 text-muted"></i>
                                    <h6 class="fw-bold mt-3">
                                        No Teacher Found
                                    </h6>
                                    <p class="text-muted">
                                        Start by registering your first teacher.
                                    </p>
                                    <a href="{{ route('teacher.create') }}" class="btn btn-primary">
                                        Add Teacher
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection