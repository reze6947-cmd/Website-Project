<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Batch;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Program;
use App\Models\TeacherSubjectBatch;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    /**
     * Teacher Dashboard - Show batches grouped by Program
     */
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();

        if (!$teacher) {
            return redirect()->route('teacher.login')->with('error', 'Please log in first.');
        }

        // Get all Teacher-Subject-Batch assignments for this teacher
        $assignments = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->with(['batch' => fn($q) => $q->where('archived', false)])
            ->with('subject.programs')
            ->get();

        // Build a collection grouped by Program
        $groupedBatches = collect();

        foreach ($assignments as $assignment) {
            $batch = $assignment->batch;
            if (!$batch) continue; // skip archived batches

            $programs = $assignment->subject->programs;

            foreach ($programs as $program) {
                if (!$groupedBatches->has($program->id)) {
                    $groupedBatches[$program->id] = [
                        'program' => $program,
                        'batches' => collect(),
                    ];
                }

                // Avoid duplicate batches under same program
                if (!$groupedBatches[$program->id]['batches']->contains('id', $batch->id)) {
                    $groupedBatches[$program->id]['batches']->push($batch);
                }
            }
        }

        // Now calculate student count per batch (only students in that program)
        $groupedBatches->each(function ($group) use ($teacher) {
            $group['batches']->each(function ($batch) use ($group, $teacher) {
                $programId = $group['program']->id;

                // Get subject IDs teacher teaches in this batch
                $subjectIds = TeacherSubjectBatch::where('teacher_id', $teacher->id)
                    ->where('batch_id', $batch->id)
                    ->pluck('subject_id');

                // Confirm at least one subject belongs to this program
                $hasSubjectInProgram = Subject::whereIn('id', $subjectIds)
                    ->whereHas('programs', fn($q) => $q->where('program_id', $programId))
                    ->exists();

                if (!$hasSubjectInProgram) {
                    $batch->students_count = 0;
                    return;
                }

                $batch->students_count = Student::where('batch_id', $batch->id)
                    ->where('program_id', $programId)
                    ->where('archived', false)
                    ->count();
            });
        });

        // Sort programs alphabetically
        $groupedBatches = $groupedBatches->sortBy(fn($group) => $group['program']->name);

        // Sort batches inside each program
        $groupedBatches->each(fn($group) => $group['batches']->sortBy('name'));

        return view('teacher.dashboard', compact('teacher', 'groupedBatches'));
    }

    // ==================== KEEP ALL OTHER METHODS UNCHANGED ====================

    public function editProfile()
    {
        $teacher = Auth::guard('teacher')->user();
        return view('teacher.profile_edit', compact('teacher'));
    }

    public function updateProfile(Request $request)
    {
        $teacher = Auth::guard('teacher')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'password' => 'nullable|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $teacher->name = $validated['name'];
        $teacher->email = $validated['email'];

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            if (!empty($teacher->avatar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($teacher->avatar)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($teacher->avatar);
            }
            $teacher->avatar = $path;
        }

        if (!empty($validated['password'])) {
            $teacher->password = bcrypt($validated['password']);
        }

        $teacher->save();

        return redirect()->route('teacher.dashboard')->with('success', 'Profile updated successfully.');
    }

    public function showBatchStudents($batch_id)
    {
        $teacher = Auth::guard('teacher')->user();

        $batch = Batch::where('archived', false)->findOrFail($batch_id);

        $isAssigned = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->where('batch_id', $batch_id)
            ->exists();

        if (!$isAssigned) {
            abort(403, 'You are not assigned to teach in this batch.');
        }

        $subjectIds = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->where('batch_id', $batch_id)
            ->pluck('subject_id');

        $programIds = Subject::whereIn('id', $subjectIds)
            ->with('programs')
            ->get()
            ->flatMap->programs
            ->pluck('id')
            ->unique();

        $studentsQuery = Student::with('program')
            ->where('batch_id', $batch_id)
            ->where('archived', false);

        if (!$programIds->isEmpty()) {
            $studentsQuery->whereIn('program_id', $programIds);
        }

        if (request()->filled('search')) {
            $search = trim(request('search'));
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_no', 'like', "%{$search}%");
            });
        }

        $students = $studentsQuery->orderBy('name')->paginate(15);

        return view('teacher.batch_students', compact('batch', 'students'));
    }

    public function showStudentDetails($batch_id, $student_id)
    {
        $teacher = Auth::guard('teacher')->user();

        $batch = Batch::where('archived', false)->findOrFail($batch_id);
        $student = Student::with('program')->findOrFail($student_id);

        if ($student->batch_id != $batch_id || $student->archived) {
            abort(404, 'Student not found in this batch.');
        }

        $isAssigned = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->where('batch_id', $batch_id)
            ->exists();

        if (!$isAssigned) {
            abort(403, 'Unauthorized access.');
        }

        $assignedSubjectIds = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->where('batch_id', $batch_id)
            ->pluck('subject_id');

        $subjects = Subject::whereIn('id', $assignedSubjectIds)
            ->whereHas('programs', function ($q) use ($student) {
                $q->where('program_id', $student->program_id);
            })
            ->orderBy('name')
            ->get();

        $gradesByTeacher = Grade::where('teacher_id', $teacher->id)
            ->where('student_id', $student_id)
            ->where('batch_id', $batch_id)
            ->whereIn('subject_id', $subjects->pluck('id'))
            ->get()
            ->keyBy('subject_id');

        $gradesAny = Grade::where('student_id', $student_id)
            ->where('batch_id', $batch_id)
            ->whereIn('subject_id', $subjects->pluck('id'))
            ->with('teacher')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->unique('subject_id')
            ->keyBy('subject_id');

        return view('teacher.student_details', compact(
            'batch',
            'student',
            'subjects',
            'gradesByTeacher',
            'gradesAny'
        ));
    }

    public function updateGrade(Request $request, $batch_id, $student_id, $subject_id)
    {
        $teacher = Auth::guard('teacher')->user();

        $assignment = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->where('batch_id', $batch_id)
            ->where('subject_id', $subject_id)
            ->firstOrFail();

        $student = Student::findOrFail($student_id);
        if ($student->batch_id != $batch_id) {
            abort(403, 'Student not in this batch.');
        }

        $subject = Subject::findOrFail($subject_id);
        $program = $subject->programs->first();

        if ($program && $student->program_id != $program->id) {
            abort(403, 'Subject not part of student\'s program.');
        }

        $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
            'remarks' => 'nullable|string|max:500'
        ]);

        Grade::updateOrCreate(
            [
                'teacher_id'  => $teacher->id,
                'student_id'  => $student_id,
                'subject_id'  => $subject_id,
                'batch_id'    => $batch_id,
            ],
            [
                'grade'   => $request->grade,
                'remarks' => $request->remarks ?? '',
            ]
        );

        return redirect()->back()->with('success', 'Grade saved successfully.');
    }

    public function downloadStudentPDF($batch_id, $student_id)
    {
        $teacher = Auth::guard('teacher')->user();

        $batch = Batch::findOrFail($batch_id);
        $student = Student::with('program')->findOrFail($student_id);

        if ($student->batch_id != $batch_id) {
            abort(403);
        }

        $isAssigned = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->where('batch_id', $batch_id)
            ->exists();

        if (!$isAssigned) {
            abort(403);
        }

        $assignedSubjectIds = TeacherSubjectBatch::where('teacher_id', $teacher->id)
            ->where('batch_id', $batch_id)
            ->pluck('subject_id');

        $subjects = Subject::whereIn('id', $assignedSubjectIds)
            ->whereHas('programs', fn($q) => $q->where('program_id', $student->program_id))
            ->orderBy('name')
            ->get();

        $grades = Grade::where('student_id', $student_id)
            ->whereIn('subject_id', $subjects->pluck('id'))
            ->with('teacher')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->unique('subject_id')
            ->keyBy('subject_id');

        $pdf = Pdf::loadView('teacher.student_pdf', [
            'student' => $student,
            'batch'   => $batch,
            'subjects'=> $subjects,
            'grades'  => $grades,
            'teacher' => $teacher,
            'program' => $student->program,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("Grades_{$student->name}_{$batch->name}.pdf");
    }
}