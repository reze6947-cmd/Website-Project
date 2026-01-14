@extends('layouts.accapp')

@section('title', 'Batch Students')

@section('content')
<div class="container-fluid">
    <div class="page-header-row mb-3 flex-column align-items-start">
        <div class="mb-2">
            <a href="{{ route('teacher.dashboard') }}" class="back-link d-inline-flex align-items-center">
                <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
        <div>
            <h2 class="fw-bold mb-0 page-title">{{ $batch->name }} - Students</h2>
            <p class="text-muted">Manage students in this batch</p>
        </div>
        <div class="mt-2 d-flex gap-2 align-items-center">
            <form method="GET" class="d-flex" style="gap:8px;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name, email or student no" value="{{ request('search') }}" />
                <button class="btn btn-sm btn-primary" type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="border-right: 2px solid #dee2e6;">Name</th>
                            <th style="border-right: 2px solid #dee2e6;">Email</th>
                            <th style="border-right: 2px solid #dee2e6;">Program</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td style="border-right: 1px solid #dee2e6;">{{ $student->name }}</td>
                                <td style="border-right: 1px solid #dee2e6;">{{ $student->email }}</td>
                                <td style="border-right: 1px solid #dee2e6;">{{ $student->program->name ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('teacher.student.details', ['batch_id' => $batch->id, 'student_id' => $student->id]) }}" 
                                       class="btn btn-outline-primary btn-sm">View Grades</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No students found in this batch.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $students->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection