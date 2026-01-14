@extends('layouts.accapp')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="container-fluid">
    <h2 class="h2 fw-bold mb-4">Teacher Dashboard</h2>
    <p class="text-muted mb-3">Welcome, {{ $teacher->name }}! Select a batch to manage students.</p>

    @if($groupedBatches->isEmpty())
        <div class="alert alert-info">
            No batches assigned yet. Contact the registrar if you expect to have classes.
        </div>
    @else
        @foreach($groupedBatches as $group)
            <div class="mb-5">
                <h4 class="fw-bold text-primary mb-3">{{ $group['program']->name }}</h4>
                <div class="row g-4">
                    @forelse($group['batches'] as $batch)
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">{{ $batch->name }}</h5>
                                    <p class="text-muted mb-3">
                                        Students in this program: <strong>{{ $batch->students_count }}</strong>
                                    </p>
                                    <a href="{{ route('teacher.batch.students', $batch->id) }}"
                                       class="btn btn-outline-primary btn-sm w-100">
                                        View Students
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted">No active batches in this program.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection