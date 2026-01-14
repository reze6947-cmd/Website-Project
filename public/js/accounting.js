
    // File upload preview
    function updateFileName(input) {
        const fileNameDiv = document.getElementById('fileName');
        if (input.files.length > 0) {
            const list = Array.from(input.files).map(file => {
                const size = (file.size / 1024 / 1024).toFixed(2);
                return `<li>${file.name} <small class="text-muted">(${size} MB)</small></li>`;
            }).join('');

            fileNameDiv.innerHTML = `
                <div class="alert alert-success text-start">
                    <strong>Selected file(s):</strong>
                    <ul class="mb-0 mt-2">${list}</ul>
                </div>
            `;
        } else {
            fileNameDiv.innerHTML = '';
        }
    }

    // Delete file confirmation
    function confirmDelete(fileId, fileName) {
        document.getElementById('deleteFileName').textContent = fileName;
        document.getElementById('deleteForm').action = `/accounting/files/${fileId}`;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    // View student details modal
    function viewStudentDetails(studentId) {
        document.getElementById('studentName').textContent = 'Loading...';
        const pdfBtn = document.getElementById('downloadPdfBtn');
        if (pdfBtn) pdfBtn.setAttribute('data-student-id', studentId);

        const modalEl = document.getElementById('studentDetailsModal');
        const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);

        // Only show the modal if it's not already visible (prevents duplicate backdrops/modal-open)
        if (!modalEl.classList.contains('show')) {
            modalInstance.show();
        }

        // Show loading spinner / placeholder in modal body
        const detailsEl = document.getElementById('studentDetailsContent');
        if (detailsEl) {
            detailsEl.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-3 text-muted">Loading details...</p>
                </div>
            `;
        }

        fetch(`/accounting/student/${studentId}/details`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('studentName').textContent = data.student.name;
                    document.getElementById('studentDetailsContent').innerHTML = data.html;
                } else {
                    document.getElementById('studentDetailsContent').innerHTML =
                        '<div class="alert alert-danger">Error loading details</div>';
                }
            })
            .catch(() => {
                document.getElementById('studentDetailsContent').innerHTML =
                    '<div class="alert alert-danger">Failed to load student details</div>';
            });
    }

    // Open payment modal (add or edit)
    function openPaymentBreakdownModal(studentId, paymentType = '', paymentId = null) {
        const isEdit = paymentId !== null;
        document.getElementById('paymentBreakdownTitle').innerHTML =
            `<i class="bi bi-cash-stack me-2"></i>${isEdit ? 'Edit' : 'Add'} Payment`;

        document.getElementById('breakdownStudentId').value = studentId;
        document.getElementById('breakdownPaymentId').value = paymentId || '';

        // Clear form
        document.getElementById('breakdownPaymentTypeSelect').value = '';
        document.getElementById('breakdownPaymentTypeCustom').value = '';
        document.getElementById('breakdownAmount').value = '';
        document.getElementById('breakdownOrNumber').value = '';
        document.getElementById('breakdownPaymentDate').value = '';
        document.getElementById('breakdownNotes').value = '';

        // Ensure payment type inputs are enabled by default
        const selectEl = document.getElementById('breakdownPaymentTypeSelect');
        const customEl = document.getElementById('breakdownPaymentTypeCustom');
        selectEl.disabled = false;
        customEl.disabled = false;

        // Special token to indicate 'disable only select for add-payment' without setting a type
        const disableSelectOnly = paymentType === '__DISABLE_SELECT__';
        if (disableSelectOnly) paymentType = '';

        if (isEdit && paymentId) {
            fetch(`/accounting/student/${studentId}/payment/${paymentId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const p = data.payment;
                        const select = document.getElementById('breakdownPaymentTypeSelect');
                        const custom = document.getElementById('breakdownPaymentTypeCustom');
                        if ([...select.options].some(opt => opt.value === p.payment_key)) {
                            select.value = p.payment_key;
                            custom.value = '';
                        } else {
                            let customValue = p.payment_key || p.payment_type || '';
                            customValue = String(customValue).replace(/\s*\(.+\)$/, '').trim();
                            custom.value = customValue;
                            select.value = '';
                        }
                        document.getElementById('breakdownAmount').value = p.amount || '';
                        document.getElementById('breakdownOrNumber').value = p.or_number || '';
                        document.getElementById('breakdownPaymentDate').value = p.payment_date || '';
                        document.getElementById('breakdownNotes').value = p.notes || '';
                    }
                });
            // If opened for editing from a breakdown box (paymentType passed),
            // lock both the dropdown and the custom text so the payment type cannot be changed.
            if (paymentType) {
                // If edit was triggered from a breakdown box (paymentType passed), keep both fields locked
                selectEl.disabled = true;
                customEl.disabled = true;
            } else {
                // Editing from Recent Payments: keep the dropdown locked but enable the custom text field
                selectEl.disabled = true;
                customEl.disabled = false;
            }
        } else if (paymentType) {
            const select = document.getElementById('breakdownPaymentTypeSelect');
            const custom = document.getElementById('breakdownPaymentTypeCustom');
            if ([...select.options].some(opt => opt.value === paymentType)) {
                select.value = paymentType;
            } else {
                // Clean paymentType label by removing trailing parenthetical (e.g., " (DEC 2025)")
                const cleaned = String(paymentType).replace(/\s*\(.+\)$/, '').trim();
                custom.value = cleaned;
            }
            // When opened from a breakdown box with a specific payment type, lock both
            // the dropdown and the custom input to prevent changing the payment type.
            selectEl.disabled = true;
            customEl.disabled = true;
        } else if (disableSelectOnly) {
            // Special case: Add Payment action requested dropdown disabled but no preset type
            selectEl.disabled = true;
            customEl.disabled = false;
        }

        new bootstrap.Modal(document.getElementById('paymentBreakdownModal')).show();
    }

    // Add payment button in student details
    function addPaymentForStudent(studentId) {
        // Pass a special token to indicate we want the dropdown disabled for add-payment
        openPaymentBreakdownModal(studentId, '__DISABLE_SELECT__', null);
    }
//changes
// === NEW: Refresh only the main dashboard table after payment save ===
    function refreshDashboardTable() {
        // Only run if we are on the main accounting dashboard page
        const tableContainer = document.querySelector('.glass-card .table-responsive');
        if (!tableContainer) return;

        // Add a loading overlay
        tableContainer.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-3 text-muted">Updating table...</p>
            </div>
        `;

        // Fetch the updated table HTML from the current URL (preserves all filters/search)
        fetch(window.location.href, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.text())
        .then(html => {
            // Parse the new page HTML
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // Find the new table HTML
            const newTableContainer = doc.querySelector('.glass-card .table-responsive');
            const newPagination = doc.querySelector('.d-flex.justify-content-center.mt-5');

            if (newTableContainer) {
                tableContainer.innerHTML = newTableContainer.innerHTML;
            }
            if (newPagination) {
                document.querySelector('.d-flex.justify-content-center.mt-5').outerHTML = newPagination.outerHTML;
            }

            // Optional: Update the total students badge
            const newBadge = doc.querySelector('.badge.bg-primary.rounded-pill');
            if (newBadge) {
                document.querySelector('.badge.bg-primary.rounded-pill').textContent = newBadge.textContent;
            }
        })
        .catch(() => {
            tableContainer.innerHTML = '<div class="alert alert-danger">Failed to update table</div>';
        });
    }
    // === SAVE PAYMENT - NO PAGE RELOAD ===
    // Guard: only attach handler if form exists on the page
    const paymentBreakdownForm = document.getElementById('paymentBreakdownForm');
    paymentBreakdownForm?.addEventListener('submit', function(e) {
        e.preventDefault();

        // Reset previous errors
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.getElementById('paymentTypeError').style.display = 'none';

        let hasError = false;

        // Validate Payment Type
        let paymentType = document.getElementById('breakdownPaymentTypeSelect').value;
        if (!paymentType) {
            paymentType = document.getElementById('breakdownPaymentTypeCustom').value.trim();
        }
        if (!paymentType) {
            document.getElementById('paymentTypeError').style.display = 'block';
            document.getElementById('breakdownPaymentTypeSelect').closest('.mb-4').querySelector('.form-select, .form-control').classList.add('is-invalid');
            hasError = true;
        }

        // Validate Amount
        const amountInput = document.getElementById('breakdownAmount');
        const amount = parseFloat(amountInput.value);
        if (!amountInput.value || amount <= 0) {
            amountInput.classList.add('is-invalid');
            hasError = true;
        }

        // NEW: Payment Date validation
        const paymentDateInput = document.getElementById('breakdownPaymentDate');
        if (!paymentDateInput.value) {
            paymentDateInput.classList.add('is-invalid');
            hasError = true;
        }

        // If errors, stop submission
        if (hasError) {
            showToast('Validation Error', 'Please fix the errors above', 'danger');
            // Focus first invalid input for convenience
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid && typeof firstInvalid.focus === 'function') firstInvalid.focus();
            // Hide global loading overlay if for some reason it was shown

            
            const loadingScreen = document.getElementById('loadingScreen');
            if (loadingScreen) {
                loadingScreen.classList.remove('show');
                loadingScreen.style.display = 'none';
            }
            return;
        }

        

        // Proceed with save (your existing fetch code)
        const studentId = document.getElementById('breakdownStudentId').value;
        const paymentId = document.getElementById('breakdownPaymentId').value;
        const isNew = !paymentId;

        const formData = new FormData();
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        formData.append('payment_type', paymentType);
        formData.append('amount', amount);
        formData.append('or_number', document.getElementById('breakdownOrNumber').value || '');
        formData.append('payment_date', document.getElementById('breakdownPaymentDate').value || '');
        formData.append('notes', document.getElementById('breakdownNotes').value || '');

        if (!isNew) formData.append('payment_id', paymentId);

        const btn = this.querySelector('button[type="submit"]');
        const original = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';
        btn.disabled = true;

        // Show global loading overlay for AJAX save so user sees progress
        const loadingScreen = document.getElementById('loadingScreen');
        if (loadingScreen) {
            const msgEl = loadingScreen.querySelector('.loading-container p');
            if (msgEl) msgEl.textContent = 'Saving payment...';
            loadingScreen.classList.add('show');
            loadingScreen.style.display = 'flex';
        }

        const url = isNew
            ? `/accounting/student/${studentId}/payment`
            : `/accounting/student/${studentId}/payment/update`;

        fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(res => res.ok ? res.json() : Promise.reject(res))
        //changes
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('paymentBreakdownModal')).hide();
                showToast('Success', data.message || 'Payment saved!', 'success');

                // Existing: refresh student details modal if open
                if (document.getElementById('studentDetailsModal').classList.contains('show')) {
                    setTimeout(() => viewStudentDetails(studentId), 300);
                }

                // === NEW: Also refresh the main dashboard table if visible ===
                refreshDashboardTable();
            } else {
                showToast('Error', data.message || 'Failed to save', 'danger');
            }
        })
        .catch(() => showToast('Error', 'Failed to save payment', 'danger'))
        .finally(() => {
            btn.innerHTML = original;
            btn.disabled = false;
            const loadingScreen = document.getElementById('loadingScreen');
            if (loadingScreen) {
                loadingScreen.classList.remove('show');
                loadingScreen.style.display = 'none';
            }
        });
    });

    // Toast notification
    function showToast(title, message, type = 'success') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'position-fixed bottom-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}:</strong> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;

        container.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
        bsToast.show();
        toast.addEventListener('hidden.bs.toast', () => toast.remove());
    }

    // PDF Download
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('downloadPdfBtn');
        if (btn) {
            btn.addEventListener('click', function() {
                const studentId = this.getAttribute('data-student-id');
                if (!studentId) return showToast('Error', 'No student selected', 'danger');

                const original = this.innerHTML;
                this.innerHTML = 'Generating...';
                this.disabled = true;

                fetch(`/accounting/student/${studentId}/pdf`)
                    .then(res => res.ok ? res.blob() : Promise.reject())
                    .then(blob => {
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `student-payment-${studentId}.pdf`;
                        a.click();
                        URL.revokeObjectURL(url);
                        showToast('Success', 'PDF downloaded!', 'success');
                    })
                    .catch(() => showToast('Error', 'Failed to generate PDF', 'danger'))
                    .finally(() => {
                        this.innerHTML = original;
                        this.disabled = false;
                    });
            });
        }
    });

    // Ensure modal cleanup when any modal hides to prevent leftover backdrop / locked scroll
    document.addEventListener('hidden.bs.modal', function (e) {
        try {
            document.body.classList.remove('modal-open');
            document.querySelectorAll('.modal-backdrop').forEach(function(b) { b.parentNode && b.parentNode.removeChild(b); });
        } catch (err) { /* ignore */ }
    });

    // Prevent clicks on modal close buttons from bubbling to underlying elements (e.g., row click)
    document.querySelectorAll('.modal .btn-close, .modal [data-bs-dismiss="modal"]').forEach(function(btn){
        btn.addEventListener('click', function(e){
            try { e.stopPropagation(); } catch (err) { /* ignore */ }
        });
    });

    // === ARCHIVE FUNCTIONS - FULLY RESTORED ===
    function confirmArchivePaymentType(id, name) {
        document.getElementById('deletePaymentTypeName').textContent = name;
        document.getElementById('deletePaymentTypeForm').action = `/accounting/payment-types/${id}`;
        new bootstrap.Modal(document.getElementById('deletePaymentTypeModal')).show();
    }

    function confirmArchiveFile(id, name) {
        document.getElementById('archiveFileName').textContent = name;
        document.getElementById('archiveFileForm').action = `/accounting/files/${id}/archive`;
        new bootstrap.Modal(document.getElementById('archiveFileModal')).show();
    }

    // AJAX archive file
    document.getElementById('archiveFileForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const btn = this.querySelector('button[type="submit"]');
        const original = btn.innerHTML;
        btn.innerHTML = 'Archiving...';
        btn.disabled = true;

        fetch(this.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('archiveFileModal')).hide();
                showToast('Success', data.message, 'success');
                setTimeout(() => location.reload(), 1000); // Only archive needs reload
            } else {
                showToast('Error', data.message, 'danger');
            }
        })
        .catch(() => showToast('Error', 'Failed to archive file', 'danger'))
        .finally(() => {
            btn.innerHTML = original;
            btn.disabled = false;
            // Hide global loading overlay if shown
            const loadingScreen = document.getElementById('loadingScreen');
            if (loadingScreen) {
                loadingScreen.classList.remove('show');
                loadingScreen.style.display = 'none';
            }
        });
    });

    // View archived payment types
    function viewArchivedPaymentTypes() {
        location.href = '/accounting/payment-types/archived';
    }

    // Bulk file selection & archive
    function updateSelectedCount() {
        const checkboxes = document.querySelectorAll('.fileSelectCheckbox:checked');
        const count = checkboxes.length;
        const btn = document.getElementById('archiveSelectedBtn');
        const selectedCountEl = document.getElementById('selectedCount');
        if (selectedCountEl) selectedCountEl.textContent = count;
        if (btn) btn.disabled = count === 0;
    }

    // Select all
    document.getElementById('selectAllFiles')?.addEventListener('change', function() {
        const checked = this.checked;
        document.querySelectorAll('.fileSelectCheckbox').forEach(function(cb) {
            cb.checked = checked;
        });
        updateSelectedCount();
    });

    // Use event delegation for checkbox changes (robust if rows change)
    document.querySelector('.table-responsive')?.addEventListener('change', function(e) {
        const target = e.target;
        if (!target) return;
        if (target.classList && target.classList.contains('fileSelectCheckbox')) {
            const all = document.querySelectorAll('.fileSelectCheckbox');
            const checked = document.querySelectorAll('.fileSelectCheckbox:checked');
            const selectAll = document.getElementById('selectAllFiles');
            if (selectAll) selectAll.checked = (checked.length === all.length && all.length > 0);
            updateSelectedCount();
        }
    });

    // Initialize selected count on load
    document.addEventListener('DOMContentLoaded', function() {
        updateSelectedCount();
    });

    // Show bulk archive modal
    document.getElementById('archiveSelectedBtn')?.addEventListener('click', function() {
        const checked = Array.from(document.querySelectorAll('.fileSelectCheckbox:checked')).map(cb => cb.value);
        document.getElementById('archiveSelectedCount').textContent = checked.length;
        document.getElementById('archiveSelectedIds').value = JSON.stringify(checked);
        new bootstrap.Modal(document.getElementById('archiveSelectedModal')).show();
    });

    // Handle bulk archive submit via AJAX
    document.getElementById('archiveSelectedForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = this.querySelector('button[type="submit"]');
        const original = btn.innerHTML;
        btn.innerHTML = 'Archiving...';
        btn.disabled = true;

        const ids = JSON.parse(document.getElementById('archiveSelectedIds').value || '[]');

        fetch('/accounting/files/archive-multiple', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ ids: ids, _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content') })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // hide modal if exists
                const modalEl = document.getElementById('archiveSelectedModal');
                if (modalEl && bootstrap.Modal.getInstance(modalEl)) {
                    bootstrap.Modal.getInstance(modalEl).hide();
                }
                showToast('Success', data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('Error', data.message, 'danger');
            }
        })
        .catch(() => showToast('Error', 'Failed to archive selected files', 'danger'))
        .finally(() => {
            btn.innerHTML = original;
            btn.disabled = false;
        });
    });

    // Optional: collapse settings toggle
    document.getElementById('toggleSettings')?.addEventListener('click', function() {
        const content = document.getElementById('settingsContent');
        const icon = document.getElementById('settingsIcon');
        content.classList.toggle('d-none');
        icon.classList.toggle('bi-chevron-up');
        icon.classList.toggle('bi-chevron-down');
    });
    //blr
    const secondModal = document.getElementById('paymentBreakdownModal');

    secondModal.addEventListener('show.bs.modal', () => {
        // find all open modals except this one
        const openModals = document.querySelectorAll('.modal.show');
        openModals.forEach(modal => {
            if (modal !== secondModal) {
                modal.classList.add('shadow-under-modal');
                modal.style.zIndex = 1050; // ensure above backdrop
            }
        });
    });

    secondModal.addEventListener('hidden.bs.modal', () => {
        document.querySelectorAll('.shadow-under-modal')
            .forEach(modal => {
                modal.classList.remove('shadow-under-modal');
                modal.style.zIndex = ''; // reset
            });
        // Re-enable payment type inputs when modal is closed so next open starts fresh
        try {
            const selectEl = document.getElementById('breakdownPaymentTypeSelect');
            const customEl = document.getElementById('breakdownPaymentTypeCustom');
            if (selectEl) selectEl.disabled = false;
            if (customEl) customEl.disabled = false;
        } catch (e) {
            // silently ignore
        }
    });
//ss
// Auto-detect course from A2 and show/hide course select
document.getElementById('excel_files').addEventListener('change', async function(e) {
    const files = e.target.files;
    if (files.length === 0) {
        document.getElementById('courseSelectionContainer').style.display = 'none';
        updateFileName(e.target);
        return;
    }

    let allSheetsHaveCourse = true;

    for (let file of files) {
        if (!file.name.match(/\.(xlsx|xls)$/i)) continue;

        const arrayBuffer = await file.arrayBuffer();
        const workbook = XLSX.read(arrayBuffer, { type: 'array' });
        const sheetNames = workbook.SheetNames;

        for (let sheetName of sheetNames) {
            const worksheet = workbook.Sheets[sheetName];
            const cellA2 = worksheet['A2'];
            const courseInA2 = cellA2 ? cellA2.v?.toString().trim() : '';

            if (!courseInA2) {
                allSheetsHaveCourse = false;
                break;
            }
        }

        if (!allSheetsHaveCourse) break;
    }

    // Show course select only if at least one sheet has empty A2
    const container = document.getElementById('courseSelectionContainer');
    const select = container.querySelector('select');
    if (allSheetsHaveCourse) {
        container.style.display = 'none';
        select.removeAttribute('required');
    } else {
        container.style.display = 'block';
        select.setAttribute('required', 'required');
    }

    updateFileName(e.target);
});