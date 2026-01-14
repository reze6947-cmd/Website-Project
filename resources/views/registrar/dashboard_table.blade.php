@extends('layouts.accapp')
@section('title', 'Students Table')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Back to Dashboard -->
            <div class="mb-3">
                <div class="row">
                    <div class="col-12">
                        <a href="{{ route('admin.dashboard') }}" class="back-link d-inline-flex align-items-center text-decoration-none">
                            <i class="bi bi-arrow-left me-2 fs-5"></i>
                            <span class="fw-medium">Back to Dashboard</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0" id="tableTitle">
                        {{ request('title') ?? 'Students' }}
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Search Bar -->
                    <div class="mb-4">
                        <input type="text" id="tableSearch" class="form-control"
                               placeholder="Search by name, student no., email, batch, program, or class schedule..."
                               autocomplete="off">
                    </div>

                    <div id="loadingMsg" class="text-center text-muted py-5">
                        Loading students...
                    </div>

                    <div class="table-responsive" style="max-height: 700px; overflow-y: auto;">
                        <style>
                            .dashboard-students-table {
                                border-collapse: collapse;
                                min-width: 900px;
                            }
                            .dashboard-students-table th:nth-child(1), .dashboard-students-table td:nth-child(1) { width: 18%; min-width: 180px; }
                            .dashboard-students-table th:nth-child(2), .dashboard-students-table td:nth-child(2) { width: 12%; min-width: 100px; }
                            .dashboard-students-table th:nth-child(3), .dashboard-students-table td:nth-child(3) { width: 12%; min-width: 100px; }
                            .dashboard-students-table th:nth-child(4), .dashboard-students-table td:nth-child(4) { width: 12%; min-width: 150px; }
                            .dashboard-students-table th:nth-child(5), .dashboard-students-table td:nth-child(5) { width: 12%; min-width: 120px; }
                            .dashboard-students-table th:nth-child(6), .dashboard-students-table td:nth-child(6) { width: 20%; min-width: 150px; }
                            .dashboard-students-table th:nth-child(7), .dashboard-students-table td:nth-child(7) { text-align: center; }

                            .dashboard-students-table th,
                            .dashboard-students-table td {
                                border-right: 1px solid #dee2e6;
                            }
                            .dashboard-students-table th:last-child,
                            .dashboard-students-table td:last-child {
                                border-right: none;
                            }

                            .dashboard-students-table thead th {
                                position: sticky;
                                top: 0;
                                z-index: 10;
                                background-color: #cfe2ff !important;
                                color: rgb(0, 0, 0) !important;
                                font-weight: 600;
                            }

                            @media (max-width: 768px) {
                                .dashboard-students-table { font-size: 0.85rem !important; }
                                .dashboard-students-table td, .dashboard-students-table th { padding: 0.4rem !important; }
                                .action-btn-group { flex-direction: column; gap: 0.3rem !important; }
                                .action-btn-group .btn { width: 100%; }
                            }
                            @media (min-width: 769px) and (max-width: 1200px) {
                                .dashboard-students-table { font-size: 0.8rem !important; }
                                .dashboard-students-table td, .dashboard-students-table th { padding: 0.3rem 0.5rem !important; }
                            }
                            @media (min-width: 1201px) {
                                .dashboard-students-table { font-size: 0.9rem !important; }
                                .dashboard-students-table td, .dashboard-students-table th { padding: 0.5rem !important; }
                            }
                        </style>

                        <table class="table table-striped table-hover mb-0 dashboard-students-table" id="studentsTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Student No.</th>
                                    <th>Batch</th>
                                    <th style="min-width: 150px;">Program</th>
                                    <th style="min-width: 120px; cursor: pointer; user-select: none;" id="classTimeHeader">
                                        Class Schedule
                                        <span id="classTimeSortIndicator" class="ms-2"></span>
                                    </th>
                                    <th style="min-width: 150px;">Email</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="studentsTableBody"></tbody>
                        </table>

                        <div id="noStudentsMsg" class="text-center text-muted py-5" style="display: none;">
                            No students found.
                        </div>
                    </div>

                    <!-- Pagination Controls -->
                    <div class="d-flex justify-content-between align-items-center mt-4" id="paginationControls" style="display: none; font-size: 0.875rem;">
                        <div class="text-muted" id="paginationInfo">
                            Showing <span id="pageStart">0</span> to <span id="pageEnd">0</span> of <span id="totalCount">0</span> students
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm btn-secondary" id="prevPage" disabled>Prev</button>
                            <span class="text-muted">Page <span id="currentPage">1</span> of <span id="totalPages">1</span></span>
                            <button class="btn btn-sm btn-primary" id="nextPage" disabled>Next</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modals Container -->
            <div id="editModalsContainer"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const batches = @json($batches ?? collect());
    const programs = @json($programs ?? collect());

    let allStudents = [];
    let filteredStudents = [];
    let currentSortState = 0;
    const pageSize = 10;
    let currentPage = 1;

    const currentUrl = window.location.href;

    const classTimeOptions = [
        { value: 'AM', label: 'AM' },
        { value: 'PM', label: 'PM' },
        { value: 'M-W-F', label: 'M-W-F' },
        { value: 'Saturday Class', label: 'Saturday Class' },
        { value: 'Sunday Class', label: 'Sunday Class' },
        { value: 'Sat & Sun Class', label: 'Sat & Sun Class' }
    ];

    const classTimeOrder = {
        'AM': 1,
        'PM': 2,
        'M-W-F': 3,
        'Saturday Class': 4,
        'Sunday Class': 5,
        'Sat & Sun Class': 6
    };

    function createEditModal(student) {
        const batchOptions = `<option value="">Select Batch</option>` + batches.map(b =>
            `<option value="${b.id}" ${student.batch_id == b.id ? 'selected' : ''}>${b.name}</option>`
        ).join('');

        const programOptions = `<option value="">-- Select Program --</option>` + programs.map(p =>
            `<option value="${p.id}" ${student.program_id == p.id ? 'selected' : ''}>${p.name}</option>`
        ).join('');

        const classTimeSelect = `
            <select name="class_time" class="form-select">
                <option value="">-- Select Class Schedule --</option>
                ${classTimeOptions.map(opt => 
                    `<option value="${opt.value}" ${student.class_time === opt.value ? 'selected' : ''}>${opt.label}</option>`
                ).join('')}
            </select>
        `;

        return `
            <div class="modal fade" id="editModal${student.id}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="/admin/students/${student.id}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="return_to" value="${currentUrl}">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Student</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" value="${student.name}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Student No.</label>
                                    <input type="text" name="student_no" class="form-control" value="${student.student_no || ''}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Batch</label>
                                    <select name="batch_id" class="form-select" required>${batchOptions}</select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Program (optional)</label>
                                    <select name="program_id" class="form-select">${programOptions}</select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Class Schedule</label>
                                    ${classTimeSelect}
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="${student.email}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `;
    }

    function renderStudentRow(student) {
        const row = document.createElement('tr');
        row.style.verticalAlign = 'middle';

        row.innerHTML = `
            <td><strong>${student.name}</strong></td>
            <td>${student.student_no || '-'}</td>
            <td><span class="badge bg-primary">${student.batch_name || 'N/A'}</span></td>
            <td>
                ${student.program_name 
                    ? `<span class="badge bg-secondary">${student.program_name}</span>` 
                    : '<span class="text-muted">-</span>'
                }
            </td>
            <td>
                ${student.class_time 
                    ? `<span class="badge bg-info">${student.class_time}</span>` 
                    : '<span class="text-muted">-</span>'
                }
            </td>
            <td style="font-size: 0.9rem;">${student.email}</td>
            <td class="text-center">
                <div class="action-btn-group" style="display: flex; gap: 0.2rem; justify-content: center;">
                    <a href="/admin/students/${student.id}/grades" class="btn btn-sm btn-info" title="View Student Grades">
                        <i class="bi bi-eye"></i> <span class="d-none d-lg-inline">View Grade</span>
                    </a>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal${student.id}" title="Edit Student">
                        <i class="bi bi-pencil"></i> <span class="d-none d-lg-inline">Edit</span>
                    </button>
                </div>
            </td>
        `;
        return row;
    }

    function renderPage() {
        const tbody = document.getElementById('studentsTableBody');
        const modalsContainer = document.getElementById('editModalsContainer');
        
        tbody.innerHTML = '';
        modalsContainer.innerHTML = '';

        const start = (currentPage - 1) * pageSize;
        const end = start + pageSize;
        const pageStudents = filteredStudents.slice(start, end);

        if (pageStudents.length === 0) {
            document.getElementById('noStudentsMsg').style.display = 'block';
            document.getElementById('paginationControls').style.display = 'none';
            return;
        }

        document.getElementById('noStudentsMsg').style.display = 'none';
        document.getElementById('paginationControls').style.display = 'flex';

        pageStudents.forEach(student => {
            tbody.appendChild(renderStudentRow(student));
        });

        modalsContainer.innerHTML = pageStudents.map(s => createEditModal(s)).join('');

        document.getElementById('pageStart').textContent = start + 1;
        document.getElementById('pageEnd').textContent = Math.min(end, filteredStudents.length);
        document.getElementById('totalCount').textContent = filteredStudents.length;
        document.getElementById('currentPage').textContent = currentPage;
        document.getElementById('totalPages').textContent = Math.ceil(filteredStudents.length / pageSize);

        document.getElementById('prevPage').disabled = currentPage === 1;
        document.getElementById('nextPage').disabled = currentPage === Math.ceil(filteredStudents.length / pageSize);
    }

    function sortByClassTime() {
        currentSortState = (currentSortState + 1) % 3;
        const indicator = document.getElementById('classTimeSortIndicator');

        let sorted = [...allStudents];

        if (currentSortState === 1) {
            sorted.sort((a, b) => {
                const aOrder = classTimeOrder[a.class_time] || 999;
                const bOrder = classTimeOrder[b.class_time] || 999;
                return aOrder - bOrder;
            });
            indicator.textContent = '↑';
        } else if (currentSortState === 2) {
            sorted.sort((a, b) => {
                const aOrder = classTimeOrder[a.class_time] || 999;
                const bOrder = classTimeOrder[b.class_time] || 999;
                return bOrder - aOrder;
            });
            indicator.textContent = '↓';
        } else {
            sorted.sort((a, b) => a.name.localeCompare(b.name));
            indicator.textContent = '';
        }

        filteredStudents = sorted;
        currentPage = 1;
        renderPage();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const programId = urlParams.get('program_id');
        const batchId = urlParams.get('batch_id');

        const fetchParams = new URLSearchParams();
        if (programId) fetchParams.set('program_id', programId);
        if (batchId) fetchParams.set('batch_id', batchId);

        const fetchUrl = `/admin/dashboard/students?${fetchParams.toString()}`;

        fetch(fetchUrl)
            .then(r => {
                if (!r.ok) throw new Error('Network error');
                return r.json();
            })
            .then(data => {
                document.getElementById('loadingMsg').style.display = 'none';
                allStudents = data.students || [];

                allStudents.sort((a, b) => a.name.localeCompare(b.name));

                filteredStudents = [...allStudents];
                currentPage = 1;
                renderPage();

                document.getElementById('classTimeHeader').addEventListener('click', sortByClassTime);

                document.getElementById('prevPage').addEventListener('click', () => {
                    if (currentPage > 1) {
                        currentPage--;
                        renderPage();
                    }
                });

                document.getElementById('nextPage').addEventListener('click', () => {
                    if (currentPage < Math.ceil(filteredStudents.length / pageSize)) {
                        currentPage++;
                        renderPage();
                    }
                });

                document.getElementById('tableSearch').addEventListener('input', function(e) {
                    const query = e.target.value.toLowerCase().trim();
                    filteredStudents = allStudents.filter(student =>
                        student.name.toLowerCase().includes(query) ||
                        (student.student_no && student.student_no.toLowerCase().includes(query)) ||
                        student.email.toLowerCase().includes(query) ||
                        (student.batch_name && student.batch_name.toLowerCase().includes(query)) ||
                        (student.program_name && student.program_name.toLowerCase().includes(query)) ||
                        (student.class_time && student.class_time.toLowerCase().includes(query))
                    );

                    if (currentSortState === 0) {
                        filteredStudents.sort((a, b) => a.name.localeCompare(b.name));
                    }

                    currentPage = 1;
                    renderPage();
                });
            })
            .catch(err => {
                console.error(err);
                document.getElementById('loadingMsg').innerHTML = '<div class="text-danger text-center">Failed to load students.</div>';
            });
    });
</script>
@endpush
@endsection