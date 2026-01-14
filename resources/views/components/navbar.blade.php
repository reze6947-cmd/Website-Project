@php
    // Helpers for determining current area
    $onTeacher = request()->is('teacher*');
    $onAdmin = request()->is('admin*') || request()->is('accounting*');

    $showTeacher = false;
    $showAdmin = false;

    if ($onTeacher && auth()->guard('teacher')->check()) {
        $showTeacher = true;
    } elseif ($onAdmin && auth()->guard('hr')->check()) {
        $showAdmin = true;
    } else {
        if (auth()->guard('hr')->check() && !auth()->guard('teacher')->check()) {
            $showAdmin = true;
        } elseif (auth()->guard('teacher')->check() && !auth()->guard('hr')->check()) {
            $showTeacher = true;
        } elseif (auth()->guard('hr')->check() && auth()->guard('teacher')->check()) {
            if ($onTeacher) {
                $showTeacher = true;
            } elseif ($onAdmin) {
                $showAdmin = true;
            } else {
                $showAdmin = true;
            }
        }
    }

    $program = null;
    try {
        if ($showTeacher && auth()->guard('teacher')->check()) {
            $teacher = auth()->guard('teacher')->user();
            $batch = \App\Models\TeacherSubjectBatch::where('teacher_id', $teacher->id)
                ->join('batches', 'teacher_subject_batches.batch_id', '=', 'batches.id')
                ->select('batches.program_id')
                ->first();
            if ($batch && $batch->program_id) {
                $program = \App\Models\Program::find($batch->program_id);
            }
        }
    } catch (\Exception $e) {
        $program = null;
    }
@endphp

@unless(request()->is('/'))
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
  <div class="container-fluid">

    {{-- Fixed Logo + School Name --}}
    <a class="navbar-brand d-flex align-items-center me-3" href="{{ url('/') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Everbright Logo" style="height:48px; width:auto; object-fit:contain; margin-right:12px;">
        <div class="d-none d-md-block">
            <div style="color: var(--primary-color); font-weight:700; line-height: 1.2; font-size:1.1rem;">
                Everbright International Academy Inc.
            </div>
            @if($program)
                <small style="color: #666; font-weight: 500; font-size: 0.85em;">{{ $program->name }}</small>
            @endif
        </div>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">

        @if($showAdmin)
          <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/programs') || request()->is('admin/programs/archived') ? 'active' : '' }}" href="{{ route('admin.programs') }}">Programs</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/programs/archived') ? 'active' : '' }}" href="{{ route('admin.programs.archived') }}">Archive</a>
          </li>
          <li class="nav-item">
            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-link nav-link m-0 p-0 text-dark">Logout</button>
            </form>
          </li>
        @endif

        @if($showTeacher)
          <li class="nav-item">
            <a class="nav-link {{ request()->is('teacher/dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">Dashboard</a>
          </li>
          <li class="nav-item">
            <form method="POST" action="{{ route('teacher.logout') }}" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-link nav-link m-0 p-0 text-dark">Logout</button>
            </form>
          </li>
        @endif

        @if(! $showAdmin && ! $showTeacher)
          <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/login') ? 'active' : '' }}" href="{{ route('admin.login') }}">Admin Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('teacher/login') ? 'active' : '' }}" href="{{ route('teacher.login') }}">Teacher Login</a>
          </li>
        @endif

      </ul>
    </div>
  </div>
</nav>
@endunless