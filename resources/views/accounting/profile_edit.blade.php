@extends('layouts.accapp')

@section('title', 'Edit Profile')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height:60vh">
        <div class="col-12 mb-3">
            <div>
                <a href="{{ route('accounting.index') }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card p-4 no-pop">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Edit Profile</h4>
                </div>

                <form method="POST" action="{{ route('accounting.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Avatar Upload -->
                    <div class="mb-4 d-flex gap-3 align-items-center">
                        <div id="avatarContainer">
                            @if($hr->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($hr->avatar))
                                <img id="avatarPreview"
                                     src="{{ route('avatar.show', ['file' => basename($hr->avatar)]) }}?v={{ \Illuminate\Support\Facades\Storage::disk('public')->lastModified($hr->avatar) }}"
                                     alt="Avatar"
                                     class="rounded-circle"
                                     style="width:80px;height:80px;object-fit:cover;"
                                     onerror="this.style.display='none'; document.getElementById('avatarIcon').style.display='block';">
                            @else
                                <img id="avatarPreview" src="" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;display:none;">
                            @endif
                            <i id="avatarIcon" class="bi bi-person-circle fs-1 text-muted"
                               style="@if($hr->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($hr->avatar)) display:none; @endif"></i>
                        </div>
                        <div>
                            <label class="form-label mb-1">Profile Picture <small class="text-muted">(JPG, PNG)</small></label>
                            <input type="file" name="avatar" id="avatarInput" accept=".jpg,.jpeg,.png" class="form-control form-control-sm">
                        </div>
                    </div>

                    <!-- Avatar Preview Script -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const input = document.getElementById('avatarInput');
                            const preview = document.getElementById('avatarPreview');
                            const icon = document.getElementById('avatarIcon');

                            if (input) {
                                input.addEventListener('change', function() {
                                    const file = this.files[0];
                                    if (!file) return;

                                    const allowed = ['image/jpeg', 'image/jpg', 'image/png'];
                                    if (!allowed.includes(file.type)) {
                                        alert('Please select a valid image (JPG or PNG).');
                                        this.value = '';
                                        return;
                                    }

                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        preview.src = e.target.result;
                                        preview.style.display = 'block';
                                        if (icon) icon.style.display = 'none';
                                    };
                                    reader.readAsDataURL(file);
                                });
                            }
                        });
                    </script>

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $hr->name) }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $hr->email) }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- New Password -->
                    <div class="mb-3">
                        <label class="form-label">New Password <small class="text-muted">(leave blank to keep current)</small></label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter new password">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye-slash" id="passwordIcon"></i>
                            </button>
                        </div>
                        @error('password') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm new password">
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                <i class="bi bi-eye-slash" id="confirmIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-modern">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Password Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle for main password
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const icon = document.getElementById('passwordIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                passwordField.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        });

        // Toggle for confirm password
        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const confirmField = document.getElementById('password_confirmation');
            const icon = document.getElementById('confirmIcon');
            if (confirmField.type === 'password') {
                confirmField.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                confirmField.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        });
    });
</script>
@endsection