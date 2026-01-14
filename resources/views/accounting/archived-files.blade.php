<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Archived Files</title>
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
                            <i class="bi bi-archive me-2"></i>Archived Files
                        </h1>
                        <p class="text-muted mb-0">Manage archived uploaded files</p>
                    </div>
                    <div>
                        <a href="{{ route('accounting.index') }}" class="btn btn-modern">
                            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Archived Files Table -->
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

            @if($archivedFiles->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Batch</th>
                                <th>Upload Date</th>
                                <th>Archived Date</th>
                                <th>Records</th>
                                <th>Total Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($archivedFiles as $file)
                            <tr>
                                <td>
                                    <i class="bi bi-file-earmark-excel text-success me-2"></i>
                                    <strong class="small">{{ Str::limit($file->original_name, 25) }}</strong>
                                </td>
                                <td>
                                    @if($file->batch_name)
                                        <span class="badge bg-info">{{ $file->batch_name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $file->created_at->format('M d, Y') }}</small><br>
                                    <small class="text-muted">{{ $file->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    @if($file->archived_at)
                                        <small>{{ $file->archived_at->format('M d, Y') }}</small><br>
                                        <small class="text-muted">{{ $file->archived_at->format('H:i') }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-primary" data-bs-toggle="tooltip" title="Students">
                                            <i class="bi bi-people me-1"></i>{{ $file->student_count }}
                                        </span>
                                        <span class="badge bg-success" data-bs-toggle="tooltip" title="Payments">
                                            <i class="bi bi-cash me-1"></i>{{ $file->payment_count }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">₱{{ number_format($file->total_amount, 2) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-primary"
                                                onclick="showSavePdfModal('{{ $file->id }}', '{{ addslashes($file->original_name) }}')">
                                            <i class="bi bi-file-earmark-pdf me-1"></i> Save (PDF)
                                        </button>

                                        <button type="button" class="btn btn-sm btn-success" 
                                                onclick="showRestoreModal('{{ $file->id }}', '{{ addslashes($file->original_name) }}')">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                        </button>

                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="showDeleteModal('{{ $file->id }}', '{{ addslashes($file->original_name) }}')">
                                            <i class="bi bi-trash me-1"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-archive" style="font-size: 3rem; color: var(--primary-color); opacity: 0.5;"></i>
                    <h5 class="mt-3 text-muted">No Archived Files</h5>
                    <p class="text-muted">There are no archived files to display.</p>
                    <a href="{{ route('accounting.index') }}" class="btn btn-modern mt-2">
                        <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Modals -->
    <!-- Save PDF Confirmation Modal -->
    <div class="modal fade" id="savePdfModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-file-earmark-pdf me-2"></i>Save PDF</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-file-earmark-pdf text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <p>Are you sure you want to save a PDF of the file <strong id="savePdfFileName"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="savePdfForm" method="GET" style="display: inline;">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Save PDF
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete File Confirmation Modal -->
    <div class="modal fade" id="deleteFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-trash me-2"></i>Delete File</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <p>Are you sure you want to permanently delete the file <strong id="deleteFileName"></strong>?</p>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-diamond me-2"></i>
                        <strong>Warning:</strong> This will delete the file and all related data (students & payments).
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteFileForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="redirect" value="archived">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Delete File
                        </button>
                    </form> 
                </div>
            </div>
        </div>
    </div>

    <!-- Restore File Confirmation Modal -->
    <div class="modal fade" id="restoreFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Restore File
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-arrow-counterclockwise text-success" style="font-size: 3rem;"></i>
                    </div>
                    <p>Are you sure you want to restore the file <strong id="restoreFileName"></strong>?</p>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> This will:
                        <ul class="mb-0 mt-2">
                            <li>Restore the file to active files list</li>
                            <li>Restore all students from this file</li>
                            <li>Restore all payments from this file</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="restoreFileForm" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Restore File
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:20000;align-items:center;justify-content:center;">
        <div style="background:#fff;padding:16px 18px;border-radius:10px;display:flex;gap:12px;align-items:center;box-shadow:0 8px 24px rgba(0,0,0,0.18)">
            <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
            <div>
                <strong id="loadingOverlayMessage">Processing...</strong>
                <div class="text-muted small">This may take a few moments.</div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Modal functions
        function showSavePdfModal(fileId, fileName) {
            document.getElementById('savePdfFileName').textContent = fileName;
            const form = document.getElementById('savePdfForm');
            form.action = `/accounting/files/${fileId}/pdf`;
            form.dataset.fileName = fileName;
            const modal = new bootstrap.Modal(document.getElementById('savePdfModal'));
            modal.show();
        }

        function showDeleteModal(fileId, fileName) {
            document.getElementById('deleteFileName').textContent = fileName;
            const form = document.getElementById('deleteFileForm');
            form.action = `/accounting/files/${fileId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteFileModal'));
            modal.show();
        }

        function showRestoreModal(fileId, fileName) {
            document.getElementById('restoreFileName').textContent = fileName;
            const form = document.getElementById('restoreFileForm');
            form.action = `/accounting/files/${fileId}/restore`;
            const modal = new bootstrap.Modal(document.getElementById('restoreFileModal'));
            modal.show();
        }

        // Loading handler for forms
        function attachLoadingHandler(formId, loadingText) {
            const form = document.getElementById(formId);
            if (!form) return;
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn ? submitBtn.innerHTML : null;
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>' + loadingText;
                    submitBtn.disabled = true;
                }
                const overlay = document.getElementById('loadingOverlay');
                if (overlay) {
                    const msgEl = document.getElementById('loadingOverlayMessage');
                    if (msgEl) msgEl.textContent = loadingText || 'Processing...';
                    overlay.style.display = 'flex';
                }
                form.submit();
            });
        }

        attachLoadingHandler('restoreFileForm', 'Restoring...');
        attachLoadingHandler('deleteFileForm', 'Deleting...');

        // PDF download handler
        (function() {
            const form = document.getElementById('savePdfForm');
            if (!form) return;
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn ? submitBtn.innerHTML : null;
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving...';
                    submitBtn.disabled = true;
                }

                const modalEl = document.getElementById('savePdfModal');
                const modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();

                const overlay = document.getElementById('loadingOverlay');
                if (overlay) {
                    document.getElementById('loadingOverlayMessage').textContent = 'Generating PDF...';
                    overlay.style.display = 'flex';
                }

                const actionUrl = form.action;
                const fileNameRaw = form.dataset.fileName || 'file';
                const baseName = fileNameRaw.replace(/\.[^/.]+$/, '').replace(/[^A-Za-z0-9_\-]/g, '_');
                const filename = baseName + '.pdf';

                try {
                    const response = await fetch(actionUrl, { credentials: 'same-origin' });
                    if (!response.ok) throw new Error('Network response was not ok');
                    const blob = await response.blob();

                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    URL.revokeObjectURL(url);

                    showToast('Success', 'PDF generated', 'success');
                } catch (err) {
                    console.error(err);
                    showToast('Error', 'Failed to generate PDF', 'danger');
                } finally {
                    if (overlay) overlay.style.display = 'none';
                    if (submitBtn) {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                }
            });
        })();

        // Toast notification
        function showToast(title, message, type) {
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.className = 'position-fixed top-0 end-0 p-3';
                toastContainer.style.zIndex = '9999';
                document.body.appendChild(toastContainer);
            }
            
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
            
            const bsToast = new bootstrap.Toast(toast, { delay: 5000 });
            bsToast.show();
            
            toast.addEventListener('hidden.bs.toast', function () {
                toast.remove();
                if (toastContainer.children.length === 0) {
                    toastContainer.remove();
                }
            });
        }

        // Auto-dismiss flash alerts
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

    <!-- Idle Logout Script - Properly Included -->
    <script src="{{ asset('js/idle-logout.js') }}"></script>
</body>
</html>