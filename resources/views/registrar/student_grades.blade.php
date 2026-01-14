@extends('layouts.accapp')

@section('title', 'Student Grades')

@section('content')
<div class="container-fluid">
    <div class="mb-2">
        <div>
            @if(str_contains(url()->previous(), '/admin/dashboard'))
                <a href="{{ url()->previous() }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
                </a>
            @else
                <a href="{{ url()->previous() }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Students
                </a>
            @endif
        </div>
    </div>

    <div class="page-header-row mb-3">
        <div class="row mb-1">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-0 text-primary page-title">
                    {{ $student->program?->name ?? 'No Program Assigned' }}
                </h2>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Student No.:</strong> {{ $student->student_no ?? '-' }}</p>
            <p><strong>Class Schedule:</strong> 
                @if($student->class_time)
                    <span class="badge bg-info">{{ $student->class_time }}</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </p>
        </div>
        <div class="col-md-6">
            <p><strong>Batch:</strong> {{ $student->batch?->name ?? '-' }}</p>
            <p><strong>Program:</strong> 
                @if($student->program)
                    <span class="badge bg-secondary">{{ $student->program->name }}</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </p>
        </div>
    </div>

    @php
        $program = $student->program;
        $subjects = $program ? $program->subjects : collect();

        $basicCompetencies  = $subjects->where('category', 'basic');
        $commonCompetencies = $subjects->where('category', 'common');
        $coreCompetencies   = $subjects->where('category', 'core');
        $otherCompetencies  = $subjects->where('category', 'other');

        $existingGrades = $student->grades->keyBy('subject_id');

        // Overall average only
        $allGrades = $subjects->pluck('id')->map(fn($id) => $existingGrades[$id]->grade ?? null)
            ->filter()
            ->map(fn($g) => floatval($g));
        $overallAvg = $allGrades->count() > 0 ? round($allGrades->avg(), 2) : null;
    @endphp

    @if(request('subject'))
        @php $focusSubject = $subjects->firstWhere('id', request('subject')); @endphp
        @if($focusSubject)
            <div class="alert alert-info">
                Viewing subject: <strong>{{ $focusSubject->name }} ({{ $focusSubject->unit_code ?? '-' }})</strong>. 
                <a href="{{ route('admin.students.grades', $student->id) }}">Show all</a>
            </div>
        @endif
    @endif

    <style>
        .grade-table { width: 100%; }
        .grade-table th, .grade-table td { overflow-wrap: break-word; word-break: break-word; }
        .grade-table th:nth-child(1), .grade-table td:nth-child(1) { width: 12%; }
        .grade-table th:nth-child(2), .grade-table td:nth-child(2) { width: 40%; }
        .grade-table th:nth-child(3), .grade-table td:nth-child(3) { width: 10%; }
        .grade-table th:nth-child(4), .grade-table td:nth-child(4) { width: 20%; }
        .grade-table th:nth-child(5), .grade-table td:nth-child(5) { width: 18%; }
    </style>

    <!-- Basic Competencies -->
    @if($basicCompetencies->isNotEmpty())
        <div class="card mb-4 p-3 shadow-sm">
            <h5 class="mb-3">Basic Competencies</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered grade-table">
                    <thead class="table-primary">
                        <tr>
                            <th>Unit Code</th>
                            <th>Basic Competencies</th>
                            <th>Grades</th>
                            <th>Remarks</th>
                            <th>Teachers Initial</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($basicCompetencies as $subject)
                            @php $grade = $existingGrades[$subject->id] ?? null; @endphp
                            <tr id="subject-{{ $subject->id }}" class="{{ request('subject') == $subject->id ? 'table-warning' : '' }}">
                                <td>{{ $subject->unit_code ?? '-' }}</td>
                                <td>{{ $subject->name }}</td>
                                <td>
                                    @if($grade && $grade->grade !== null)
                                        <span class="badge bg-success">{{ $grade->grade }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $grade->remarks ?? '-' }}</td>
                                <td>
                                    @if($grade && $grade->teacher)
                                        {{ strtoupper(substr($grade->teacher->name, 0, 3)) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>

                            @if(auth()->guard('teacher')->check())
                            <div class="modal fade" id="gradeModal{{ $subject->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Grade for {{ $subject->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('teacher.updateGrade', [
                                            'subject_id' => $subject->id,
                                            'batch_id' => $student->batch_id,
                                            'student_id' => $student->id
                                        ]) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <input type="hidden" name="unit_code" value="{{ $subject->unit_code }}">
                                                <div class="mb-3">
                                                    <label class="form-label">Grade (0-100)</label>
                                                    <input type="number" name="grade" class="form-control" min="0" max="100" step="0.01"
                                                           value="{{ $grade?->grade ?? '' }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Remarks</label>
                                                    <textarea name="remarks" class="form-control" rows="3">{{ $grade?->remarks ?? '' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Grade</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Common Competencies -->
    @if($commonCompetencies->isNotEmpty())
        <div class="card mb-4 p-3 shadow-sm">
            <h5 class="mb-3">Common Competencies</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered grade-table">
                    <thead class="table-primary">
                        <tr>
                            <th>Unit Code</th>
                            <th>Common Competencies</th>
                            <th>Grades</th>
                            <th>Remarks</th>
                            <th>Teachers Initial</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commonCompetencies as $subject)
                            @php $grade = $existingGrades[$subject->id] ?? null; @endphp
                            <tr id="subject-{{ $subject->id }}" class="{{ request('subject') == $subject->id ? 'table-warning' : '' }}">
                                <td>{{ $subject->unit_code ?? '-' }}</td>
                                <td>{{ $subject->name }}</td>
                                <td>
                                    @if($grade && $grade->grade !== null)
                                        <span class="badge bg-success">{{ $grade->grade }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $grade->remarks ?? '-' }}</td>
                                <td>
                                    @if($grade && $grade->teacher)
                                        {{ strtoupper(substr($grade->teacher->name, 0, 3)) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>

                            @if(auth()->guard('teacher')->check())
                            <div class="modal fade" id="gradeModal{{ $subject->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Grade for {{ $subject->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('teacher.updateGrade', [
                                            'subject_id' => $subject->id,
                                            'batch_id' => $student->batch_id,
                                            'student_id' => $student->id
                                        ]) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <input type="hidden" name="unit_code" value="{{ $subject->unit_code }}">
                                                <div class="mb-3">
                                                    <label class="form-label">Grade (0-100)</label>
                                                    <input type="number" name="grade" class="form-control" min="0" max="100" step="0.01"
                                                           value="{{ $grade?->grade ?? '' }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Remarks</label>
                                                    <textarea name="remarks" class="form-control" rows="3">{{ $grade?->remarks ?? '' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Grade</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Core Competencies -->
    @if($coreCompetencies->isNotEmpty())
        <div class="card mb-4 p-3 shadow-sm">
            <h5 class="mb-3">Core Competencies</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered grade-table">
                    <thead class="table-primary">
                        <tr>
                            <th>Unit Code</th>
                            <th>Core Competencies</th>
                            <th>Grades</th>
                            <th>Remarks</th>
                            <th>Teachers Initial</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coreCompetencies as $subject)
                            @php $grade = $existingGrades[$subject->id] ?? null; @endphp
                            <tr id="subject-{{ $subject->id }}" class="{{ request('subject') == $subject->id ? 'table-warning' : '' }}">
                                <td>{{ $subject->unit_code ?? '-' }}</td>
                                <td>{{ $subject->name }}</td>
                                <td>
                                    @if($grade && $grade->grade !== null)
                                        <span class="badge bg-success">{{ $grade->grade }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $grade->remarks ?? '-' }}</td>
                                <td>
                                    @if($grade && $grade->teacher)
                                        {{ strtoupper(substr($grade->teacher->name, 0, 3)) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>

                            @if(auth()->guard('teacher')->check())
                            <div class="modal fade" id="gradeModal{{ $subject->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Grade for {{ $subject->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('teacher.updateGrade', [
                                            'subject_id' => $subject->id,
                                            'batch_id' => $student->batch_id,
                                            'student_id' => $student->id
                                        ]) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <input type="hidden" name="unit_code" value="{{ $subject->unit_code }}">
                                                <div class="mb-3">
                                                    <label class="form-label">Grade (0-100)</label>
                                                    <input type="number" name="grade" class="form-control" min="0" max="100" step="0.01"
                                                           value="{{ $grade?->grade ?? '' }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Remarks</label>
                                                    <textarea name="remarks" class="form-control" rows="3">{{ $grade?->remarks ?? '' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Grade</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Other Competencies -->
    @if($otherCompetencies->isNotEmpty())
        <div class="card mb-4 p-3 shadow-sm">
            <h5 class="mb-3">Other Competencies (Batch-Specific)</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered grade-table">
                    <thead class="table-primary">
                        <tr>
                            <th>Unit Code</th>
                            <th>Other Competencies</th>
                            <th>Grades</th>
                            <th>Remarks</th>
                            <th>Teachers Initial</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($otherCompetencies as $subject)
                            @php $grade = $existingGrades[$subject->id] ?? null; @endphp
                            <tr id="subject-{{ $subject->id }}" class="{{ request('subject') == $subject->id ? 'table-warning' : '' }}">
                                <td>{{ $subject->unit_code ?? '-' }}</td>
                                <td>{{ $subject->name }}</td>
                                <td>
                                    @if($grade && $grade->grade !== null)
                                        <span class="badge bg-success">{{ $grade->grade }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $grade->remarks ?? '-' }}</td>
                                <td>
                                    @if($grade && $grade->teacher)
                                        {{ strtoupper(substr($grade->teacher->name, 0, 3)) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>

                            @if(auth()->guard('teacher')->check())
                            <div class="modal fade" id="gradeModal{{ $subject->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Grade for {{ $subject->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('teacher.updateGrade', [
                                            'subject_id' => $subject->id,
                                            'batch_id' => $student->batch_id,
                                            'student_id' => $student->id
                                        ]) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <input type="hidden" name="unit_code" value="{{ $subject->unit_code }}">
                                                <div class="mb-3">
                                                    <label class="form-label">Grade (0-100)</label>
                                                    <input type="number" name="grade" class="form-control" min="0" max="100" step="0.01"
                                                           value="{{ $grade?->grade ?? '' }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Remarks</label>
                                                    <textarea name="remarks" class="form-control" rows="3">{{ $grade?->remarks ?? '' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Grade</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($subjects->isEmpty())
        <div class="alert alert-warning text-center py-5">
            <strong>No program assigned</strong><br>
            Please assign a Program / Qualification to this student to view subjects and grades.
        </div>
    @endif

    @if($overallAvg !== null)
        <div class="alert alert-success text-center mt-4">
            <h4>Overall Average Grade: <strong>{{ $overallAvg }}</strong></h4>
        </div>
    @endif

    <div class="alert alert-info mt-4">
        <small>This card is personal and non-transferable. Teacher's initial must be affixed on this card.</small>
    </div>

    @if(auth()->guard('hr')->check())
        <a href="{{ route('admin.students.grades.pdf', $student->id) }}{{ request('subject') ? '?subject=' . request('subject') : '' }}" 
           class="btn btn-success mb-3 pdf-download" 
           data-student-id="{{ $student->id }}" 
           data-student-no="{{ $student->student_no ?? '' }}">
            <i class="bi bi-file-pdf pdf-icon me-1"></i> Download Grades PDF (A4)
        </a>
    @endif

    @if(request('subject'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const el = document.getElementById('subject-{{ request('subject') }}');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el.classList.add('table-success');
                setTimeout(() => el.classList.remove('table-success'), 3000);
            }
        });
    </script>
    @endif

    <!-- PDF Progress Modal -->
    <div class="modal fade" id="pdfProgressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-body text-center">
                    <div class="mb-2">Generating PDF — please wait</div>
                    <div class="progress" style="height:10px;">
                        <div class="progress-bar" role="progressbar" style="width:0%" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="mt-2"><small id="pdfProgressText">0%</small></div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  function extractFilename(contentDisposition) {
    if (!contentDisposition) return null;
    var match = /filename\*?=(?:UTF-8'')?"?([^";]+)/i.exec(contentDisposition);
    if (match && match[1]) return decodeURIComponent(match[1].replace(/"/g, ''));
    return null;
  }

  const pdfButtons = document.querySelectorAll('.pdf-download');
  const modalEl = document.getElementById('pdfProgressModal');
  const progressBar = modalEl.querySelector('.progress-bar');
  const progressText = modalEl.querySelector('#pdfProgressText');

  const bsModal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });

  pdfButtons.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const url = this.getAttribute('href');
      const studentId = this.dataset.studentId;
      const studentNo = this.dataset.studentNo || '';

      btn.classList.add('disabled');
      btn.setAttribute('aria-disabled', 'true');
      const icon = btn.querySelector('.pdf-icon');
      if (icon) icon.classList.add('bi-spinner', 'bi-spin');

      progressBar.style.width = '0%';
      progressBar.setAttribute('aria-valuenow', '0');
      progressText.textContent = '0%';
      bsModal.show();

      let fakeInterval = null;

      const xhr = new XMLHttpRequest();
      xhr.open('GET', url, true);
      xhr.responseType = 'blob';

      xhr.onprogress = function (event) {
        if (event.lengthComputable) {
          const percent = Math.round((event.loaded / event.total) * 100);
          progressBar.style.width = percent + '%';
          progressBar.setAttribute('aria-valuenow', percent);
          progressText.textContent = percent + '%';
        } else {
          if (!fakeInterval) {
            let val = 0;
            fakeInterval = setInterval(() => {
              val = Math.min(90, val + Math.random() * 6);
              progressBar.style.width = val + '%';
              progressText.textContent = Math.floor(val) + '%';
            }, 400);
          }
        }
      };

      xhr.onload = function () {
        if (fakeInterval) { clearInterval(fakeInterval); fakeInterval = null; }
        let filename = extractFilename(xhr.getResponseHeader('Content-Disposition')) || `grades-${studentNo || studentId}.pdf`;
        const blob = xhr.response;
        const urlBlob = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = urlBlob;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(urlBlob);

        progressBar.style.width = '100%';
        progressBar.setAttribute('aria-valuenow', 100);
        progressText.textContent = '100%';

        setTimeout(() => {
          bsModal.hide();
          btn.classList.remove('disabled');
          btn.removeAttribute('aria-disabled');
          if (icon) icon.classList.remove('bi-spinner', 'bi-spin');
        }, 500);
      };

      xhr.onerror = function () {
        if (fakeInterval) { clearInterval(fakeInterval); fakeInterval = null; }
        progressText.textContent = 'Failed';
        progressBar.classList.add('bg-danger');
        setTimeout(() => {
          bsModal.hide();
          btn.classList.remove('disabled');
          btn.removeAttribute('aria-disabled');
          if (icon) icon.classList.remove('bi-spinner', 'bi-spin');
          progressBar.classList.remove('bg-danger');
        }, 1200);
      };

      xhr.send();
    });
  });
});
</script>
@endpush

@endsection