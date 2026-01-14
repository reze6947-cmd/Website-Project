<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everbright International Academy Inc. — Management Portal</title>
    <!-- Favicon -->
    {{-- <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.png') }}"> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/accounting.css') }}">
    <style>
        :root {
            --primary-color: #0066cc;
            --secondary-color: #0052a3;
            --dark-bg: #f8f9fa;
        }

        body {
            background-color: var(--dark-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            scroll-behavior: smooth;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        main {
            flex: 1;
        }

        footer {
            margin-top: auto;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 6rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"><path d="M0,50 Q300,0 600,50 T1200,50 L1200,120 L0,120 Z" fill="rgba(255,255,255,0.1)"></path></svg>') repeat-x;
            background-size: 600px 60px;
            animation: wave 15s linear infinite;
        }

        @keyframes wave {
            0% { background-position: 0 0; }
            100% { background-position: 600px 0; }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .btn-hero {
            padding: 0.875rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-hero-primary {
            background-color: white;
            color: var(--primary-color);
            border: 2px solid white;
        }

        .btn-hero-primary:hover {
            background-color: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-hero-secondary {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-hero-secondary:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            color: white;
        }

        /* Features Section */
        .features-section {
            padding: 5rem 0;
        }

        .feature-card {
            background: white;
            border: none;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(39, 110, 241, 0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(39, 110, 241, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .feature-icon-1 { color: var(--primary-color); }
        .feature-icon-2 { color: var(--secondary-color); }
        .feature-icon-3 { color: #1e90ff; }
        .feature-icon-4 { color: #17a2b8; }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .feature-description {
            color: #6c757d;
            line-height: 1.6;
        }

        /* Section Title */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 3rem 0;
            margin-top: 3rem;
            border-radius: 1rem;
        }

        .cta-section h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        /* Footer */
        footer {
            background-color: #f8f9fa;
            color: #6c757d;
            padding: 1.5rem 0;
            border-top: 1px solid #dee2e6;
            font-size: 0.875rem;
            margin-top: auto;
        }

        footer p {
            margin-bottom: 0;
        }

        footer a {
            color: #6c757d;
        }

        footer a:hover {
            color: var(--primary-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-hero {
                width: 100%;
            }

            .section-title h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header/Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" id="topNav">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 40px; width: auto; margin-right: 0.5rem;">
                <span style="color: var(--primary-color);">Everbright International Academy Inc.</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="hero">
        <div class="container">
            <div class="hero-content">
                <h1><i class="bi bi-shield-check me-3"></i>Education Management Excellence</h1>
                <p>Streamline academic operations with our comprehensive school management platform</p>
                <div class="hero-buttons">
                    @if(Auth::guard('hr')->check())
                        @php $user = Auth::guard('hr')->user(); @endphp
                        @if($user->role === 'accounting')
                            <a href="{{ route('accounting.index') }}" class="btn btn-hero btn-hero-primary">
                                <i class="bi bi-calculator me-2"></i>Accounting Dashboard
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-hero btn-hero-primary">
                                <i class="bi bi-person-gear me-2"></i>HR Dashboard
                            </a>
                        @endif
                    @else
                        <a href="{{ route('admin.login') }}" class="btn btn-hero btn-hero-primary">
                            <i class="bi bi-person-gear me-2"></i>Admin Login
                        </a>
                    @endif

                    @if(Auth::guard('teacher')->check())
                        <a href="{{ route('teacher.dashboard') }}" class="btn btn-hero btn-hero-secondary">
                            <i class="bi bi-person-badge me-2"></i>Teacher Dashboard
                        </a>
                    @else
                        <a href="{{ route('teacher.login') }}" class="btn btn-hero btn-hero-secondary">
                            <i class="bi bi-person-badge me-2"></i>Teacher Login
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Platform Features</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-1">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5 class="feature-title">Student & Batch Management</h5>
                        <p class="feature-description">Efficiently organize and manage student batches with comprehensive tracking and assignment capabilities.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-2">
                            <i class="bi bi-person-video3"></i>
                        </div>
                        <h5 class="feature-title">Teacher Dashboard</h5>
                        <p class="feature-description">Intuitive interface for teachers to manage grades, track student progress, and communicate assignments in real-time.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-3">
                            <i class="bi bi-book-fill"></i>
                        </div>
                        <h5 class="feature-title">Curriculum Management</h5>
                        <p class="feature-description">Organize subjects by competency levels and manage course assignments across multiple batches seamlessly.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-4">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <h5 class="feature-title">Financial Tracking</h5>
                        <p class="feature-description">Comprehensive accounting system to manage student payments, fees, and financial records effortlessly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll for anchor links on this landing page
        document.addEventListener('DOMContentLoaded', function () {
            // Generic smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
        });
    </script>
</body>
</html>
