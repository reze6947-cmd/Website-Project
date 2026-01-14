<x-layouts.app>
<div class="container-fluid mt-4">
    <h2 class="fw-bold mb-4">Assign Teacher to Subject & Batch</h2>

    <div class="card p-3 shadow-sm">
        <form action="{{ route('admin.assign.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <select name="teacher_id" class="form-select" required>
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="subject_id" class="form-select" required>
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="batch_id" class="form-select" required>
                    <option value="">Select Batch</option>
                    @foreach($batches as $batch)
                    <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 mt-2">
                <button type="submit" class="btn btn-primary btn-sm">Assign</button>
            </div>
        </form>
    </div>
</div>
</x-layouts.app>
