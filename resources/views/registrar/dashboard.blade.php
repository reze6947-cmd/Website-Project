{{-- resources/views/registrar/dashboard.blade.php --}}
@extends('layouts.accapp')

@section('title', 'Registrar Dashboard')

@section('content')
<style>
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .summary-card {
        transition: all 0.3s ease;
        cursor: pointer;
        height: 100%;
        border: none !important;
        position: relative;
        overflow: hidden;
    }

    .summary-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        opacity: 0.12;
        transition: opacity 0.3s ease;
        z-index: 0;
    }

    .summary-card:hover::before {
        opacity: 0.18;
    }

    .summary-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15) !important;
    }

    .summary-card .card-body {
        padding: 1.8rem 1.4rem;
        position: relative;
        z-index: 1;
    }

    .summary-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 2rem;
        background: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(4px);
    }

    .card-title {
        font-size: 2.2rem !important;
        font-weight: 700;
        margin: 0.4rem 0 0 0;
    }

    .card-subtitle {
        font-size: 0.9rem;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    .dashboard-header {
        margin-bottom: 2rem;
    }

    /* New: Program Cards (box style similar to summary cards) */
    .program-card {
        transition: all 0.3s ease;
        cursor: pointer;
        height: 100%;
        border: none !important;
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .program-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, var(--card-gradient-start) 0%, var(--card-gradient-end) 100%);
        opacity: 0.1;
        transition: opacity 0.3s ease;
        z-index: 0;
    }

    .program-card:hover::before {
        opacity: 0.18;
    }

    .program-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .program-card .card-body {
        padding: 1.5rem;
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .program-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--card-color);
    }

    .program-arrow {
        font-size: 1.4rem;
        font-weight: bold;
        color: var(--card-color);
        transition: transform 0.3s ease;
    }

    .program-card:hover .program-arrow {
        transform: translateX(6px);
    }

    .program-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    @media (max-width: 768px) {
        .program-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header">
        <div class="row mb-2">
            <div class="col-12">
                <h1 class="h2 fw-bold" style="color: var(--primary-color); font-size: 2.2rem;">Welcome to Registrar Dashboard</h1>
                <p class="text-muted mb-0" style="font-size: 1.1rem;">Overview of teachers, students, batches, and programs</p>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-5 g-4">
        <div class="col-lg-3 col-md-6">
            <a href="{{ route('admin.teachers') }}" class="text-decoration-none" style="color: inherit;">
                <div class="card summary-card shadow-sm"
                     style="--gradient-start: #0d6efd; --gradient-end: #0d6efd;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-subtitle text-muted mb-2">Teachers</h6>
                                <h2 class="card-title" style="color: #0d6efd;">{{ number_format($teachersCount) }}</h2>
                                <small class="text-muted d-block">Click to manage →</small>
                            </div>
                            <div class="summary-icon" style="color: #0d6efd;">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6">
            <a href="{{ route('admin.students') }}" class="text-decoration-none" style="color: inherit;">
                <div class="card summary-card shadow-sm"
                     style="--gradient-start: #2ec4b6; --gradient-end: #20b2aa;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-subtitle text-muted mb-2">Students</h6>
                                <h2 class="card-title" style="color: #2ec4b6;">{{ number_format($studentsCount) }}</h2>
                                <small class="text-muted d-block">Click to manage →</small>
                            </div>
                            <div class="summary-icon" style="color: #2ec4b6;">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6">
            <a href="{{ route('admin.batches') }}" class="text-decoration-none" style="color: inherit;">
                <div class="card summary-card shadow-sm"
                     style="--gradient-start: #ff9f1c; --gradient-end: #ff8c00;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-subtitle text-muted mb-2">Batches</h6>
                                <h2 class="card-title" style="color: #ff9f1c;">{{ number_format($batchesCount) }}</h2>
                                <small class="text-muted d-block">Click to manage →</small>
                            </div>
                            <div class="summary-icon" style="color: #ff9f1c;">
                                <i class="bi bi-grid-3x3-gap-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6">
            <a href="{{ route('admin.programs') }}" class="text-decoration-none" style="color: inherit;">
                <div class="card summary-card shadow-sm"
                     style="--gradient-start: #7209b7; --gradient-end: #5a0890;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-subtitle text-muted mb-2">Programs</h6>
                                <h2 class="card-title" style="color: #7209b7;">{{ number_format($subjectsCount) }}</h2>
                                <small class="text-muted d-block">Click to manage →</small>
                            </div>
                            <div class="summary-icon" style="color: #7209b7;">
                                <i class="bi bi-book-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Students by Program Section -->
    <h5 class="mb-4">Students by Program</h5>

    <!-- Program Cards Grid -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="program-grid">
                <!-- All Programs Card -->
                <a href="{{ route('admin.dashboard.batches') }}" class="text-decoration-none">
                    <div class="card program-card shadow-sm"
                         style="--card-gradient-start: #6c757d; --card-gradient-end: #5a6268; --card-color: #6c757d;">
                        <div class="card-body">
                            <div class="program-name">All Programs</div>
                            <span class="program-arrow">›</span>
                        </div>
                    </div>
                </a>

                @foreach($programs as $program)
                    <?php
                        $colors = ['#0d6efd', '#2ec4b6', '#ff9f1c', '#7209b7', '#e63946', '#457b9d', '#06d6a0', '#ff006e'];
                        $color = $colors[$loop->index % count($colors)];
                        $darker = $color; // You can adjust if you want a slightly darker shade
                    ?>
                    <a href="{{ route('admin.dashboard.batches', $program->id) }}" class="text-decoration-none">
                        <div class="card program-card shadow-sm"
                             style="--card-gradient-start: {{ $color }}; --card-gradient-end: {{ $darker }}; --card-color: {{ $color }};">
                            <div class="card-body">
                                <div class="program-name">{{ $program->name }}</div>
                                <span class="program-arrow">›</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection