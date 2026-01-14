{{-- resources/views/components/accounting-actions.blade.php --}}
@php
    $currentRoute = Route::currentRouteName();
@endphp

<div class="btn-group">
    <button type="button" class="btn btn-modern dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-list me-2"></i>Actions
    </button>
    <ul class="dropdown-menu dropdown-menu-end" style="min-width: 250px;">
        <!-- Show "Main Dashboard" only if NOT already on main dashboard -->
        @if($currentRoute !== 'accounting.index')
        <li>
            <a class="dropdown-item" href="{{ route('accounting.index') }}">
                <i class="bi bi-house-door me-2"></i>Main Dashboard
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        @endif
        
        
        
        
        
        <!-- Course Dashboards - Hide current course -->
        <li><h6 class="dropdown-header">Course Dashboards</h6></li>
        
        @if($currentRoute !== 'accounting.caregiving.elderly')
        <li>
            <a class="dropdown-item" href="{{ route('accounting.caregiving.elderly') }}">
                <i class="bi bi-heart-pulse me-2" style="color: #4b6cb7;"></i>CAREGIVING NC II - ELDERLY
            </a>
        </li>
        @endif
        
        @if($currentRoute !== 'accounting.healthcare.services')
        <li>
            <a class="dropdown-item" href="{{ route('accounting.healthcare.services') }}">
                <i class="bi bi-heart me-2" style="color: #0d6efd;"></i>HEALTH CARE SERVICES NC II
            </a>
        </li>
        @endif
        
        @if($currentRoute !== 'accounting.caregiving.nc2')
        <li>
            <a class="dropdown-item" href="{{ route('accounting.caregiving.nc2') }}">
                <i class="bi bi-heart-fill me-2" style="color: #8B4513;"></i>CARE GIVING NC II
            </a>
        </li>
        @endif
        
        
        
        <li><hr class="dropdown-divider"></li>
        
        
        <!-- Settings toggle (only on main dashboard) -->
        @if($currentRoute === 'accounting.index')
        <li><hr class="dropdown-divider"></li>
        <li>
            <button type="button" class="dropdown-item" id="toggleSettings">
                <i class="bi bi-gear me-2"></i>Settings
            </button>
        </li>
        @endif
    </ul>
</div>

<!-- Add this script to initialize dropdowns -->
<script>
    // Initialize dropdowns when component loads
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Initialize dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
    });
</script>