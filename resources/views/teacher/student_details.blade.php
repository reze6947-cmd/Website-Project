@extends('layouts.accapp')

@section('title', 'Student Grades')

@section('content')
<div class="container-fluid">
    <div class="page-header-row mb-3 flex-column align-items-start">
        <div class="mb-2">
            <a href="{{ route('teacher.batch.students', $batch->id) }}" class="back-link d-inline-flex align-items-center">
                <i class="bi bi-arrow-left me-2"></i> Back to {{ $batch->name }} Students
            </a>
        </div>
        <div>
            <h2 class="fw-bold mb-0 page-title">{{ $student->name }} - Grades</h2>
            <p class="text-muted">Program: {{ $student->program->name ?? 'N/A' }} | Batch: {{ $batch->name }}</p>
        </div>
        <div class="mt-2">
            <a href="{{ route('teacher.student.downloadPDF', ['batch_id' => $batch->id, 'student_id' => $student->id]) }}" 
               class="btn btn-success btn-sm">
                <i class="bi bi-download me-1"></i> Download PDF
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="border-right: 2px solid #dee2e6; width: 45%;">Subject</th>
                            <th style="border-right: 2px solid #dee2e6; width: 25%;">Grade</th>
                            <th style="width: 30%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $subject)
                            <tr>
                                <td style="border-right: 1px solid #dee2e6;">{{ $subject->name }}</td>
                                <td style="border-right: 1px solid #dee2e6;">
                                    @if(isset($gradesByTeacher[$subject->id]))
                                        <span class="badge bg-success fs-6">{{ number_format($gradesByTeacher[$subject->id]->grade, 2) }}</span>
                                    @elseif(isset($gradesAny[$subject->id]))
                                        @php $g = $gradesAny[$subject->id]; @endphp
                                        <span class="badge bg-info text-dark fs-6">{{ number_format($g->grade, 2) }}</span>
                                        <br><small class="text-muted">by {{ $g->teacher->name }}</small>
                                    @else
                                        <span class="badge bg-secondary">No Grade</span>
                                    @endif
                                </td>
                                <td>
                                    @if(isset($gradesByTeacher[$subject->id]))
                                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $subject->id }}">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </button>
                                    @elseif(isset($gradesAny[$subject->id]))
                                        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $subject->id }}">
                                            <i class="bi bi-eye me-1"></i> View
                                        </button>
                                    @else
                                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $subject->id }}">
                                            <i class="bi bi-plus-lg me-1"></i> Add Grade
                                        </button>
                                    @endif
                                </td>
                            </tr>

                            <!-- Grade Modal -->
                            <div class="modal fade" id="gradeModal{{ $subject->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Grade - {{ $subject->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        @php
                                            $own = $gradesByTeacher[$subject->id] ?? null;
                                            $any = $gradesAny[$subject->id] ?? null;
                                            $readonly = $own ? false : ($any ? true : false);
                                        @endphp
                                        <form action="{{ route('teacher.updateGrade', ['batch_id' => $batch->id, 'student_id' => $student->id, 'subject_id' => $subject->id]) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Grade (0–100)</label>
                                                    <input type="number" name="grade" class="form-control form-control-lg text-center" 
                                                           min="0" max="100" step="0.01"
                                                           value="{{ $own->grade ?? ($any->grade ?? '') }}" 
                                                           {{ $readonly ? 'readonly' : '' }} required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Remarks (optional)</label>
                                                    <textarea name="remarks" class="form-control" rows="3" {{ $readonly ? 'readonly' : '' }}>{{ $own->remarks ?? ($any->remarks ?? '') }}</textarea>
                                                </div>
                                                @if($readonly && $any)
                                                    <div class="alert alert-info small p-2">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        This grade was entered by <strong>{{ $any->teacher->name }}</strong> on {{ $any->updated_at->format('M d, Y') }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                @if(!$readonly)
                                                    <button type="submit" class="btn btn-primary px-4">Save Grade</button>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-5">
                                    <i class="bi bi-exclamation-triangle fs-3 mb-3 d-block"></i>
                                    No subjects assigned for this student in your teaching load.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection