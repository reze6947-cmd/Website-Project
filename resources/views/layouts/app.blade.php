<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'SchoolSys Dashboard' }}</title>

  <!-- Favicon -->
  {{-- <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}"> --}}

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Styles -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">

  <!-- Optional: Bootstrap Select -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

  <style>
    html, body {
      margin: 0 !important;
      padding: 0 !important;
      width: 100%;
      overflow-x: hidden;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    main {
      margin: 0 !important;
      padding: 0 !important;
      width: 100%;
      flex: 1;
    }
    footer {
      margin-top: auto;
    }
  </style>
</head>
<body class="bg-light m-0 p-0" 
  @if(auth()->guard('hr')->check()) 
    data-role="{{ auth()->guard('hr')->user()->role ?? 'hr' }}"
  @elseif(auth()->guard('teacher')->check())
    data-role="teacher"
  @endif>

  <!-- Navbar Component -->
  <x-navbar />

  <!-- Main Content -->
  <main class="w-100">
      @yield('content')
  </main>

  <!-- Footer Component -->
  <x-footer />

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
  <!-- Idle Session Timeout Script -->
  <script src="{{ asset('js/idle-logout.js') }}"></script>
</body>
</html>
