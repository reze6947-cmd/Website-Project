{{-- resources/views/registrar/dashboard_batches.blade.php --}}
@extends('layouts.accapp')

@section('title', 'Batches by Program')

@section('content')
<style>
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .dashboard-header {
        margin-bottom: 2.5rem;
    }

    .batch-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .batch-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.8rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        cursor: pointer;
        border-left: 6px solid;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .batch-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .batch-name {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .batch-info {
        font-size: 0.95rem;
        color: #6c757d;
        margin-bottom: 1rem;
    }

    .student-count {
        font-size: 2rem;
        font-weight: 800;
        margin-top: auto;
        margin-bottom: 1rem;
    }

    .batch-footer {
        margin-top: auto;
        text-align: right;
    }
</style>

<div class="dashboard-container">
    <!-- Back to Dashboard -->
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-inline-flex align-items-center">
            <i class="bi bi-arrow-left me-2 fs-4"></i>
            <span class="fw-medium">Back to Dashboard</span>
        </a>
    </div>

    <!-- Header -->
    <div class="dashboard-header">
        <h1 class="h3 fw-bold" style="color: var(--primary-color);">
            {{ $program ? $program->name . ' - Batches' : 'All Programs - Batches' }}
        </h1>
        <p class="text-muted">Click a batch to view its students</p>
    </div>

    <!-- Batches Grid -->
    <div class="batch-grid">
        @forelse($batches as $batch)
            <?php
                $colors = ['#0d6efd', '#2ec4b6', '#ff9f1c', '#7209b7', '#e63946', '#457b9d', '#06d6a0', '#ff006e'];
                $color = $colors[$loop->index % count($colors)];
                $title = $program 
                    ? $program->name . ' - ' . $batch->name 
                    : 'All Programs - ' . $batch->name;
            ?>
            <a href="{{ route('admin.dashboard.table') }}?batch_id={{ $batch->id }}{!! $program ? '&program_id=' . $program->id : '' !!}&title={{ urlencode($title) }}"
               class="text-decoration-none">
                <div class="batch-card" style="border-left-color: {{ $color }};">
                    <div class="batch-name" style="color: {{ $color }};">{{ $batch->name }}</div>
                    <div class="batch-info">
                        {{ $batch->program_name ?? ($program ? $program->name : 'Multiple Programs') }}
                    </div>
                    <div class="student-count">{{ $batch->student_count ?? 0 }}</div>
                    <div class="batch-footer">
                        <small class="text-muted">Students →</small>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                <p class="text-muted">No batches found for this program.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection