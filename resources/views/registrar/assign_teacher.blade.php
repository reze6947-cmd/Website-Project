@extends('layouts.accapp')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="mb-2">
                <div class="row mb-1">
                    <div class="col-12">
                        <a href="{{ route('admin.teachers') }}" class="back-link d-inline-flex align-items-center">
                            <i class="bi bi-arrow-left me-2"></i> Back to Teachers
                        </a>
                    </div>
                </div>
            </div>

            <div class="page-header-row mb-3">
                <div class="row mb-1">
                    <div class="col-12 text-center">
                        <h4 class="fw-bold mb-0 page-title">Assign Subjects & Batches to {{ $teacher->name }}</h4>
                    </div>
                </div>
            </div>

            <div class="card">

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.teachers.assign.store', $teacher->id) }}" id="assignForm">
                        @csrf
                        <input type="hidden" name="removed_assignments" id="removed_assignments">

                        <div id="assignments-container">
                            @foreach($teacher->subjectBatches as $index => $assignment)
                            <div class="assignment-row row mb-3">
                                <input type="hidden" name="assignments[{{ $index }}][id]" value="{{ $assignment->id }}">
                                <div class="col-md-5">
                                    <label class="form-label">Subject</label>
                                    <select name="assignments[{{ $index }}][subject_id]" class="form-select" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ $assignment->subject_id == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Batch</label>
                                    <select name="assignments[{{ $index }}][batch_id]" class="form-select" required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" {{ $assignment->batch_id == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="button" class="btn btn-danger remove-assignment w-100" {{ $teacher->subjectBatches->count() <= 1 ? 'disabled' : '' }}>Remove</button>
                                </div>
                            </div>
                            @endforeach
                            
                            @if($teacher->subjectBatches->isEmpty())
                            <div class="assignment-row row mb-3">
                                <div class="col-md-5">
                                    <label class="form-label">Subject</label>
                                    <select name="assignments[0][subject_id]" class="form-select" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Batch</label>
                                    <select name="assignments[0][batch_id]" class="form-select" required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="button" class="btn btn-danger remove-assignment w-100" disabled>Remove</button>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-success" id="add-assignment">+ Add Another Assignment</button>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Save Assignments</button>
                            <a href="{{ route('admin.teachers') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let assignmentCount = {{ $teacher->subjectBatches->count() ?: 1 }};
    const removedInput = document.getElementById('removed_assignments');
    
    // Add new assignment row
    document.getElementById('add-assignment').addEventListener('click', function() {
        const container = document.getElementById('assignments-container');
        const newRow = document.createElement('div');
        newRow.className = 'assignment-row row mb-3';
        newRow.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Subject</label>
                <select name="assignments[${assignmentCount}][subject_id]" class="form-select" required>
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Batch</label>
                <select name="assignments[${assignmentCount}][batch_id]" class="form-select" required>
                    <option value="">Select Batch</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-danger remove-assignment w-100">Remove</button>
            </div>
        `;
        container.appendChild(newRow);
        assignmentCount++;
        
        // Enable all remove buttons if there's more than one row
        document.querySelectorAll('.remove-assignment').forEach(btn => {
            btn.disabled = document.querySelectorAll('.assignment-row').length <= 1;
        });
    });

    // Remove assignment row
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-assignment')) {
            const row = e.target.closest('.assignment-row');
            if (document.querySelectorAll('.assignment-row').length > 1) {
                // If this row represents an existing assignment, capture its id so server can delete it
                const idField = row.querySelector('input[name*="[id]"]');
                if (idField) {
                    const prev = removedInput.value ? JSON.parse(removedInput.value) : [];
                    prev.push(idField.value);
                    removedInput.value = JSON.stringify(prev);
                }
                row.remove();
                // Reindex the remaining rows
                document.querySelectorAll('.assignment-row').forEach((row, index) => {
                    row.querySelector('select[name*="subject_id"]').name = `assignments[${index}][subject_id]`;
                    row.querySelector('select[name*="batch_id"]').name = `assignments[${index}][batch_id]`;
                });
                assignmentCount = document.querySelectorAll('.assignment-row').length;
            }
            // Disable remove buttons if only one row left
            document.querySelectorAll('.remove-assignment').forEach(btn => {
                btn.disabled = document.querySelectorAll('.assignment-row').length <= 1;
            });
        }
    });
});
</script>
@endsection