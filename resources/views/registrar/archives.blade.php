@extends('layouts.app')

@section('title', 'Archives')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4 text-primary">Archives</h2>

    <!-- Teachers Archive -->
    <div class="mb-5">
        <h4 class="mb-3">Teachers</h4>
        <input type="text" class="form-control mb-3" placeholder="Search Teachers..." id="searchTeachers">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="teachersTable">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Students Archive -->
    <div class="mb-5">
        <h4 class="mb-3">Students</h4>
        <input type="text" class="form-control mb-3" placeholder="Search Students..." id="searchStudents">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="studentsTable">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Batch</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->batch?->name ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Subjects Archive -->
    <div class="mb-5">
        <h4 class="mb-3">Subjects</h4>
        <input type="text" class="form-control mb-3" placeholder="Search Subjects..." id="searchSubjects">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="subjectsTable">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                    <tr>
                        <td>{{ $subject->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Batches Archive -->
    <div class="mb-5">
        <h4 class="mb-3">Batches</h4>
        <input type="text" class="form-control mb-3" placeholder="Search Batches..." id="searchBatches">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="batchesTable">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($batches as $batch)
                    <tr>
                        <td>{{ $batch->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Search functionality -->
<script>
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toLowerCase();
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) { // skip header row
        let match = false;
        const cells = rows[i].getElementsByTagName('td');
        for (let j = 0; j < cells.length; j++) {
            if (cells[j].innerText.toLowerCase().includes(filter)) {
                match = true;
                break;
            }
        }
        rows[i].style.display = match ? '' : 'none';
    }
}

document.getElementById('searchTeachers').addEventListener('input', () => filterTable('searchTeachers', 'teachersTable'));
document.getElementById('searchStudents').addEventListener('input', () => filterTable('searchStudents', 'studentsTable'));
document.getElementById('searchSubjects').addEventListener('input', () => filterTable('searchSubjects', 'subjectsTable'));
document.getElementById('searchBatches').addEventListener('input', () => filterTable('searchBatches', 'batchesTable'));
</script>
@endsection
