<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Login | SchoolSys</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #0dcaf0);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Segoe UI", sans-serif;
      margin: 0;
    }
    .login-card {
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      width: 400px;
      padding: 2rem;
      animation: fadeInUp 0.6s ease;
    }
    @keyframes fadeInUp {
      from { transform: translateY(40px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .btn-success {
      background-color: #0d6efd;
      border: none;
    }
    .btn-success:hover {
      background-color: #0b5ed7;
    }
    .alert {
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h4 class="text-center mb-4 fw-bold text-primary">Teacher Login</h4>

    @if(session('status'))
      <div class="alert alert-info">{{ session('status') }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Back Button -->
    <a href="{{ url('/') }}" class="btn btn-outline-secondary mb-3 w-100">← Back to Home</a>

    <form method="POST" action="{{ route('teacher.login.submit') }}" id="teacherLoginForm" novalidate>
      @csrf

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="teacherEmail" value="{{ old('email') }}" required autofocus>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
          <input id="teacherPassword" type="password" class="form-control password-input @error('password') is-invalid @enderror" name="password" required>
          <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#teacherPassword" aria-label="Toggle password visibility">
            <i class="bi bi-eye" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      @if($errors->has('email') || $errors->has('password'))
        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
          <i class="bi bi-exclamation-circle me-2"></i>
          <strong>Login Failed!</strong>
          @if($errors->has('email'))
            <div>{{ $errors->first('email') }}</div>
          @endif
          @if($errors->has('password'))
            <div>{{ $errors->first('password') }}</div>
          @endif
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('teacherLoginForm');
        const emailInput = document.getElementById('teacherEmail');
        const passwordInput = document.getElementById('teacherPassword');

        form.addEventListener('submit', function(e) {
          let hasError = false;
          
          if (!emailInput.value.trim()) {
            emailInput.classList.add('is-invalid');
            hasError = true;
          } else {
            emailInput.classList.remove('is-invalid');
          }
          
          if (!passwordInput.value) {
            passwordInput.classList.add('is-invalid');
            hasError = true;
          } else {
            passwordInput.classList.remove('is-invalid');
          }
          
          if (hasError) {
            e.preventDefault();
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-warning alert-dismissible fade show';
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle me-2"></i><strong>Please fill in all fields</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            form.parentElement.insertBefore(alertDiv, form);
          }
        });
      });
    </script>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
          const target = document.querySelector(this.dataset.target);
          if (!target) return;
          if (target.type === 'password') {
            target.type = 'text';
            this.querySelector('i').classList.remove('bi-eye');
            this.querySelector('i').classList.add('bi-eye-slash');
          } else {
            target.type = 'password';
            this.querySelector('i').classList.remove('bi-eye-slash');
            this.querySelector('i').classList.add('bi-eye');
          }
        });
      });
    });
  </script>
</body>
</html>
