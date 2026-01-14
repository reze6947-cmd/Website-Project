<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Payment Tracker')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.png') }}">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/accounting.css') }}">

    <!-- Libraries -->
    <script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/vfs_fonts.min.js"></script>

    @stack('styles')
</head>

<body class="bg-gray-50 min-h-screen d-flex flex-column"
    @if(auth()->guard('teacher')->check())
        data-guard="teacher"
    @elseif(auth()->guard('hr')->check())
        data-guard="hr"
        data-role="{{ auth()->guard('hr')->user()->role ?? 'hr' }}"
    @endif
>

    <!-- ================= TOP HEADER ================= -->
    <div class="container-fluid py-3 border-bottom bg-white">
        <div class="d-flex justify-content-between align-items-center">

            @php
                if (auth()->guard('hr')->check()) {
                    $hr = auth()->guard('hr')->user();
                    if (!empty($hr->role) && $hr->role === 'accounting') {
                        $home = route('accounting.index');
                    } else {
                        $home = route('admin.dashboard');
                    }
                } elseif (auth()->guard('teacher')->check()) {
                    $home = route('teacher.dashboard');
                } else {
                    $home = url('/');
                }
            @endphp

            @php
                $site = null;
                if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                    try {
                        $site = \App\Models\SiteSetting::first();
                    } catch (\Exception $e) {
                        $site = null;
                    }
                }
            @endphp

            <a href="{{ $home }}" class="d-flex align-items-center text-decoration-none text-dark">
                @if(!empty($site->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($site->logo))
                    <img id="siteLogoNav"
                         src="{{ route('avatar.show', ['file' => basename($site->logo)]) }}?v={{ \Illuminate\Support\Facades\Storage::disk('public')->lastModified($site->logo) }}"
                         alt="Site Logo"
                         class="site-logo me-3"
                         onerror="this.style.display='none';">
                @else
                    <img id="siteLogoNav" src="/images/logo.png" alt="School Logo" class="site-logo me-3">
                @endif

                <div>
                    <h5 class="mb-0 fw-bold">{{ $site->site_name ?? 'Everbright International Academy Inc.' }}</h5>
                    <small class="text-muted">{{ $site->site_subtitle ?? 'Administrative Portal' }}</small>
                </div>
            </a>

            <!-- ================= USER INFO ================= -->
            <div class="d-flex align-items-center gap-3">

                {{-- TEACHER --}}
                @if(auth()->guard('teacher')->check() && (request()->is('teacher*') || !auth()->guard('hr')->check()))
                    @php $user = auth()->guard('teacher')->user(); @endphp

                    <a href="{{ route('teacher.profile.edit') }}" class="d-flex align-items-center text-decoration-none text-dark me-3">
                        <div class="position-relative me-2">
                            @if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar))
                                <img src="{{ route('avatar.show', ['file' => basename($user->avatar)]) }}?v={{ \Illuminate\Support\Facades\Storage::disk('public')->lastModified($user->avatar) }}"
                                     alt="Avatar"
                                     class="rounded-circle"
                                     style="width:40px;height:40px;object-fit:cover;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            @endif
                            <i class="bi bi-person-circle fs-3 text-muted"
                               style="@if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)) display:none; @endif"></i>
                        </div>
                        <div>
                            <span class="fw-semibold">{{ $user->name ?? 'Teacher' }}</span>
                            <small class="d-block text-muted">Teacher</small>
                        </div>
                    </a>

                    <div class="vr" style="height:30px;"></div>

                    <form method="POST" action="{{ route('teacher.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>

                {{-- HR / ACCOUNTING --}}
                @elseif(auth()->guard('hr')->check())
                    @php
                        $user = auth()->guard('hr')->user();
                        $profileEditRoute = ($user->role === 'accounting')
                            ? 'accounting.profile.edit'
                            : 'admin.profile.edit';
                    @endphp

                    <a href="{{ route($profileEditRoute) }}" class="d-flex align-items-center text-decoration-none text-dark me-3">
                        <div class="position-relative me-2">
                            @if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar))
                                <img src="{{ route('avatar.show', ['file' => basename($user->avatar)]) }}?v={{ \Illuminate\Support\Facades\Storage::disk('public')->lastModified($user->avatar) }}"
                                     alt="Avatar"
                                     class="rounded-circle"
                                     style="width:40px;height:40px;object-fit:cover;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            @endif
                            <i class="bi bi-person-circle fs-3 text-muted"
                               style="@if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)) display:none; @endif"></i>
                        </div>
                        <div>
                            <span class="fw-semibold">{{ $user->name ?? 'HR User' }}</span>
                            <small class="d-block text-muted">
                                {{ $user->role === 'accounting' ? 'Accounting Department' : 'HR Department' }}
                            </small>
                        </div>
                    </a>

                    <div class="vr" style="height:30px;"></div>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>

                @else
                    <span class="fw-semibold">Guest User</span>
                @endif

            </div>
        </div>
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="container-fluid py-4 flex-fill">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    <x-footer />

    <!-- ================= SCRIPTS ================= -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/accounting.js') }}"></script>
    <script src="{{ asset('js/idle-logout.js') }}"></script>

    <script>
        console.log('=== ACCOUNTING PAGE DEBUG ===');
        console.log('Document ready state:', document.readyState);
        console.log('idleLogout object exists:', typeof idleLogout !== 'undefined');
    </script>

    @stack('scripts')

    <!-- =============== MULTI-TAB LOGOUT SYNCHRONIZATION =============== -->
    <script>
        // Listen for logout event from other tabs
        window.addEventListener('storage', function(event) {
            if (event.key === 'logout_event' && event.newValue !== null) {
                localStorage.removeItem('logout_event'); // prevent loop

                const currentPath = window.location.pathname;
                let loginUrl = '/';

                if (currentPath.startsWith('/teacher')) {
                    loginUrl = '/teacher/login';
                } else if (currentPath.startsWith('/admin') || currentPath.startsWith('/accounting')) {
                    loginUrl = '/admin/login';
                }

                window.location.href = loginUrl + '?logged_out=1';
            }
        });

        // Optional: show message if redirected due to logout in another tab
        document.addEventListener('DOMContentLoaded', function() {
            if (new URLSearchParams(window.location.search).get('logged_out') === '1') {
                console.log('You were logged out from another tab.');
                // You can add a toast here later if desired
            }
        });
    </script>

    <!-- Execute custom script from controller (logout trigger) -->
    @if(session('__script'))
        <script>{!! session('__script') !!}</script>
    @endif

</body>
</html>