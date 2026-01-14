<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Payment Types</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .btn-modern {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(67, 97, 238, 0.3);
            color: white;
        }
        
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        
        .table-modern th {
            border: none;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            font-weight: 700;
            padding: 16px;
        }
        
        .table-modern td {
            background: white;
            padding: 16px;
            vertical-align: middle;
        }
        
        .table-modern tr:first-child td:first-child {
            border-top-left-radius: 12px;
        }
        
        .table-modern tr:first-child td:last-child {
            border-top-right-radius: 12px;
        }
        
        .table-modern tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }
        
        .table-modern tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h2 fw-bold" style="color: var(--primary-color);">
                            <i class="bi bi-archive me-2"></i>Archived Payment Types
                        </h1>
                        <p class="text-muted mb-0">Manage archived payment types</p>
                    </div>
                    <div>
                        <a href="{{ route('accounting.index') }}" class="btn btn-modern">
                            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Archived Payment Types -->
        <div class="glass-card p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if($archivedPaymentTypes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Payment Label</th>
                                <th>Payment Key</th>
                                <th>Due Date</th>
                                <th>Type</th>
                                <th>Archived Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($archivedPaymentTypes as $type)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if($type->is_custom)
                                                <i class="bi bi-plus-circle text-info"></i>
                                            @else
                                                <i class="bi bi-credit-card text-primary"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $type->label }}</strong>
                                            @if(!$type->is_active)
                                                <span class="badge bg-secondary ms-2">Inactive</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><code>{{ $type->payment_key }}</code></td>
                                <td>{{ $type->due_date ?? 'Not set' }}</td>
                                <td>
                                    @if($type->is_custom)
                                        <span class="badge bg-info">Custom</span>
                                    @else
                                        <span class="badge bg-primary">Standard</span>
                                    @endif
                                    @if($type->is_misc_fee)
                                        <span class="badge bg-warning ms-1">Misc Fee</span>
                                    @endif
                                </td>
                                <td>
                                    @if($type->archived_at)
                                        <small>{{ $type->archived_at->format('M d, Y') }}</small><br>
                                        <small class="text-muted">{{ $type->archived_at->format('H:i') }}</small>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-success" 
                                            onclick="showRestorePaymentTypeModal('{{ $type->id }}', '{{ addslashes($type->label) }}')">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Restore
                                    </button>
                                    
                                    <!-- Optional: Permanent delete button -->
                                    <button type="button" class="btn btn-sm btn-outline-danger ms-1" 
                                            onclick="confirmDelete('{{ $type->id }}', '{{ $type->label }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-archive" style="font-size: 3rem; color: var(--primary-color); opacity: 0.5;"></i>
                    <h5 class="mt-3 text-muted">No Archived Payment Types</h5>
                    <p class="text-muted">There are no archived payment types to display.</p>
                    <a href="{{ route('accounting.index') }}" class="btn btn-modern mt-2">
                        <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Permanently Delete Payment Type</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <p>Are you sure you want to permanently delete <strong id="deleteTypeName"></strong>?</p>
                    <p class="text-danger fw-semibold">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        This action cannot be undone! This will remove the payment type from the system.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Permanently Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Restore Payment Type Confirmation Modal -->
    <div class="modal fade" id="restorePaymentTypeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Restore Payment Type
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-arrow-counterclockwise text-success" style="font-size: 3rem;"></i>
                    </div>
                    <p>Are you sure you want to restore the payment type <strong id="restoreTypeName"></strong>?</p>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> This will:
                        <ul class="mb-0 mt-2">
                            <li>Restore the payment type to active list</li>
                            <li>Restore all payments of this type (if their files are not archived)</li>
                            <li>Make it available for new payments</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="restorePaymentTypeForm" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Restore Payment Type
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirm permanent deletion
        function confirmDelete(id, name) {
            document.getElementById('deleteTypeName').textContent = name;
            document.getElementById('deleteForm').action = `/accounting/payment-types/${id}/force-delete`;
            
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
        
        // Toast notification function
        function showToast(title, message, type) {
            // Create toast container if it doesn't exist
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.className = 'position-fixed top-0 end-0 p-3';
                toastContainer.style.zIndex = '9999';
                document.body.appendChild(toastContainer);
            }
            
            // Create toast
            const toastId = 'toast-' + Date.now();
            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');
            
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <strong>${title}:</strong> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            
            toastContainer.appendChild(toast);
            
            // Initialize and show toast
            const bsToast = new bootstrap.Toast(toast, { delay: 5000 });
            bsToast.show();
            
            // Remove toast after hiding
            toast.addEventListener('hidden.bs.toast', function () {
                toast.remove();
                if (toastContainer.children.length === 0) {
                    toastContainer.remove();
                }
            });
        }

                // Show restore payment type confirmation modal
        function showRestorePaymentTypeModal(id, name) {
            // Update the modal content
            document.getElementById('restoreTypeName').textContent = name;
            
            // Set the form action
            const form = document.getElementById('restorePaymentTypeForm');
            form.action = `/accounting/payment-types/${id}/restore`;
            
            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('restorePaymentTypeModal'));
            modal.show();
        }
        
        // Handle restore payment type form submission
        document.getElementById('restorePaymentTypeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Restoring...';
            submitBtn.disabled = true;
            
            // Get the modal instance
            const modal = bootstrap.Modal.getInstance(document.getElementById('restorePaymentTypeModal'));
            
            // Submit the form
            form.submit();
        });
        
        // Handle delete form submission
        document.getElementById('deleteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Deleting...';
            submitBtn.disabled = true;
            
            // Submit via AJAX
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    _method: 'DELETE'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
                    
                    // Show success message
                    showToast('Success', data.message, 'success');
                    
                    // Reload page after delay
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showToast('Error', data.message, 'danger');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error', 'Failed to delete payment type', 'danger');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/idle-logout.js') }}"></script>
</body>
</html>