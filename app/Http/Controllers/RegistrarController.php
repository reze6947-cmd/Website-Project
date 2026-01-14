<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Batch;
use App\Models\Program;
use App\Models\Grade;
use App\Models\TeacherSubjectBatch;
use Illuminate\Support\Facades\Hash;
use App\Services\GradePdfService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistrarController extends Controller
{
    // =====================
    // DASHBOARD OVERVIEW
    // =====================
    public function dashboard()
    {
        if (! Auth::guard('hr')->user()->isAdmin()) {
            return redirect('/')->with('error', 'Access is restricted.');
        }
        $teachersCount = Teacher::where('archived', false)->count();
        $studentsCount = Student::where('archived', false)->count();
        $batchesCount = Batch::where('archived', false)->count();
        $subjectsCount = Subject::where('archived', false)->count();
        $programs = Program::where('archived', false)->orderBy('name')->get();
        $batches = Batch::where('archived', false)->orderBy('name')->get();
        return view('registrar.dashboard', compact(
            'teachersCount',
            'studentsCount',
            'batchesCount',
            'subjectsCount',
            'programs',
            'batches'
        ));
    }

    public function dashboardTable(Request $request)
    {
        $batches = Batch::where('archived', false)->orderBy('name')->get(['id', 'name']);
        $programs = Program::where('archived', false)->orderBy('name')->get(['id', 'name']);
        return view('registrar.dashboard_table', compact('batches', 'programs'));
    }

    public function dashboardBatches($programId = null)
    {
        if ($programId) {
            $batches = Student::where('program_id', $programId)
                ->where('archived', false)
                ->whereNotNull('batch_id')
                ->distinct()
                ->pluck('batch_id')
                ->map(function ($batchId) {
                    return Batch::select('id', 'name')
                        ->where('id', $batchId)
                        ->where('archived', false)
                        ->first();
                })
                ->filter()
                ->values();
        } else {
            $batches = Batch::select('id', 'name')
                ->where('archived', false)
                ->orderBy('name')
                ->get();
        }
        return response()->json(['batches' => $batches]);
    }

    public function dashboardBatchesPage($programId = null)
    {
        $program = null;
        if ($programId) {
            $program = Program::where('archived', false)->findOrFail($programId);
        }
        if ($programId) {
            $batches = Batch::whereHas('students', function ($q) use ($programId) {
                $q->where('program_id', $programId)->where('archived', false);
            })
            ->withCount(['students as student_count' => function ($q) use ($programId) {
                $q->where('program_id', $programId)->where('archived', false);
            }])
            ->where('archived', false)
            ->orderBy('name')
            ->get();
        } else {
            $batches = Batch::where('archived', false)
                ->withCount(['students as student_count' => function ($q) {
                    $q->where('archived', false);
                }])
                ->orderBy('name')
                ->get();
        }
        $batches->each(function ($batch) use ($program) {
            $batch->program_name = $program ? $program->name : null;
        });
        return view('registrar.dashboard_batches', compact('batches', 'program'));
    }

    public function dashboardStudents(Request $request)
    {
        $query = Student::with(['batch', 'program'])->where('archived', false);
        if ($request->query('program_id')) {
            $query->where('program_id', $request->query('program_id'));
        }
        if ($request->query('batch_id')) {
            $query->where('batch_id', $request->query('batch_id'));
        }
        $students = $query->orderBy('name')->get();
        $data = $students->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'student_no' => $student->student_no,
                'email' => $student->email,
                'class_time' => $student->class_time,
                'batch_id' => $student->batch_id,
                'batch_name' => $student->batch?->name ?? 'N/A',
                'program_id' => $student->program_id,
                'program_name' => $student->program?->name ?? '-',
            ];
        });
        return response()->json(['students' => $data]);
    }

    public function manageDashboard()
    {
        if (! auth()->guard('hr')->check()) {
            abort(403, 'This action is unauthorized.');
        }
        $setting = null;
        if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
            try {
                $setting = \App\Models\SiteSetting::first();
            } catch (\Exception $e) {
                $setting = null;
            }
        }
        return view('registrar.manage_dashboard', compact('setting'));
    }

    public function updateDashboard(Request $request)
    {
        if (! auth()->guard('hr')->check()) {
            abort(403, 'This action is unauthorized.');
        }
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_subtitle' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);
        $setting = \App\Models\SiteSetting::firstOrCreate([]);
        $setting->site_name = $validated['site_name'];
        $setting->site_subtitle = $validated['site_subtitle'] ?? '';
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $path = $file->storeAs('branding', $filename, 'public');
            if (!empty($setting->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($setting->logo) && $setting->logo !== $path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($setting->logo);
            }
            $setting->logo = $path;
        }
        $setting->save();
        $logoSaved = !empty($setting->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($setting->logo);
        return redirect()->route('admin.dashboard')->with(['success' => 'Dashboard branding updated successfully.', 'logo_saved' => $logoSaved]);
    }

    public function editProfile()
    {
        $hr = auth()->guard('hr')->user();
        return view('hr.profile_edit', compact('hr'));
    }

    public function updateProfile(Request $request)
    {
        $hr = auth()->guard('hr')->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:hrs,email,' . $hr->id,
            'password' => 'nullable|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $hr->name = $validated['name'];
        $hr->email = $validated['email'];
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            if (!empty($hr->avatar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($hr->avatar)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($hr->avatar);
            }
            $hr->avatar = $path;
        }
        if (!empty($validated['password'])) {
            $hr->password = Hash::make($validated['password']);
        }
        $hr->save();
        auth()->guard('hr')->setUser($hr);
        return redirect()->route('admin.dashboard')->with('success', 'Profile updated successfully.');
    }

    // =====================
    // TEACHERS
    // =====================
    public function teachers(Request $request)
    {
        $query = Teacher::with([
            'subjectBatches.subject',
            'subjectBatches.batch'
        ])->where('archived', false);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('subjectBatches.subject', fn($sub) => $sub->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('subjectBatches.batch', fn($bat) => $bat->where('name', 'like', "%{$search}%"));
            });
        }

        $teachers = $query->paginate(10)->withQueryString();

        $batches = Batch::where('archived', false)->orderBy('name')->get();
        $programs = Program::where('archived', false)->with('subjects')->orderBy('name')->get();

        return view('registrar.teachers', compact('teachers', 'batches', 'programs'));
    }

    public function getProgramsByBatch($batchId)
    {
        // Return all active programs — teachers can be assigned to any program
        $programs = Program::where('archived', false)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($programs);
    }

    public function showTeacher($id)
    {
        $teacher = Teacher::with(['subjectBatches.batch', 'subjectBatches.subject.programs'])->findOrFail($id);
        $assignments = $teacher->subjectBatches->map(function ($assignment) {
            $program = $assignment->subject->programs->first();
            return [
                'batch_id' => $assignment->batch_id,
                'program_id' => $program ? $program->id : null,
                'subject_id' => $assignment->subject_id,
            ];
        })->toArray();
        return response()->json([
            'teacher' => $teacher,
            'assignments' => $assignments
        ]);
    }

    public function storeTeacher(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:teachers,email',
            'password' => 'required|min:6|confirmed',
            'assignments' => 'nullable|array',
            'assignments.*' => 'regex:/^\d+:\d+$/',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $teacher = Teacher::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
        ]);

        if ($request->filled('assignments')) {
            foreach ($request->assignments as $assignment) {
                [$batchId, $subjectId] = explode(':', $assignment);
                TeacherSubjectBatch::firstOrCreate([
                    'teacher_id' => $teacher->id,
                    'batch_id'   => $batchId,
                    'subject_id' => $subjectId,
                ]);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.teachers')->with('success', 'Teacher added successfully.');
    }

    public function updateTeacher(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:teachers,email,' . $id,
            'assignments' => 'nullable|array',
            'assignments.*' => 'regex:/^\d+:\d+$/',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'required|min:6|confirmed';
        }

        $validator = \Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $teacher->name = $request->name;
        $teacher->email = $request->email;

        if ($request->filled('password')) {
            $teacher->password = bcrypt($request->password);
        }

        $teacher->save();

        $teacher->subjectBatches()->delete();

        if ($request->has('assignments') && is_array($request->assignments)) {
            foreach ($request->assignments as $assignment) {
                [$batchId, $subjectId] = explode(':', $assignment);
                $teacher->subjectBatches()->create([
                    'batch_id'   => $batchId,
                    'subject_id' => $subjectId,
                ]);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.teachers')->with('success', 'Teacher updated successfully.');
    }

    public function archiveTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->archived = true;
        $teacher->archived_at = now();
        $teacher->save();
        return redirect()->back()->with('success', 'Teacher archived.');
    }

    // =====================
    // STUDENTS
    // =====================
    public function students(Request $request)
    {
        $query = Student::with(['batch', 'program'])->where('archived', false);
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_no', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('class_time', 'like', "%{$search}%")
                  ->orWhereHas('batch', fn($bat) => $bat->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('program', fn($prog) => $prog->where('name', 'like', "%{$search}%"));
            });
        }
        if ($request->filled('batch')) {
            $query->where('batch_id', $request->batch);
        }
        $students = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $batches = Batch::where('archived', false)->orderBy('name')->get();
        $programs = Program::where('archived', false)->get();
        return view('registrar.students', compact('students', 'batches', 'programs'));
    }

    public function storeStudent(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'student_no'   => 'nullable|string|unique:students,student_no',
            'email'        => 'required|email|unique:students,email',
            'batch_id'     => 'required|exists:batches,id',
            'program_id'   => 'nullable|exists:programs,id',
            'class_time'   => 'nullable|in:AM,PM,M-W-F,Saturday Class,Sat & Sun Class,Sunday Class',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Student::create($request->all());

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.students')
            ->with('success', 'Student added successfully.');
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validator = \Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'student_no'   => 'nullable|string|unique:students,student_no,' . $id,
            'email'        => 'required|email|unique:students,email,' . $id,
            'batch_id'     => 'required|exists:batches,id',
            'program_id'   => 'nullable|exists:programs,id',
            'class_time'   => 'nullable|in:AM,PM,M-W-F,Saturday Class,Sat & Sun Class,Sunday Class',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $student->update($request->all());

        if ($request->has('return_to')) {
            return redirect($request->input('return_to'))
                ->with('success', 'Student updated successfully.');
        }

        return redirect()->route('admin.students')
            ->with('success', 'Student updated successfully.');
    }

    public function archiveStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->archived = true;
        $student->archived_at = now();
        $student->save();
        return redirect()->back()->with('success', 'Student archived.');
    }

    public function viewGrades($id)
    {
        $student = Student::with('batch', 'program')->findOrFail($id);
        $student->load(['grades' => fn($q) => $q->with(['subject', 'teacher'])]);

        $basicCodes = ['500311105','500311106','500311107','500311108', '400311210','400311211','400311212','400311213','400311214','400311215','400311216','400311217','400311218'];
        $commonCodes = ['HCS323201','HCS323202','HCS323203','HCS323204'];
        $coreCodes = ['HCS323301','HCS323302','HCS323303','HCS323304','HCS323305','HCS323306','HCS323307','HCS323308','HCS323309','HCS323310','HCS323311','HCS323314','HCS323315','HCS323316','HCS323317','HCS323318','HCS323319','HHC532320','HHC532321','HHC532322','HHC532323','HHC532324'];

        $programSubjects = $student->program
            ? $student->program->subjects()->where('archived', false)->get()
            : collect();

        if ($programSubjects->isNotEmpty()) {
            $basic = $programSubjects->whereIn('unit_code', $basicCodes)->values();
            $common = $programSubjects->whereIn('unit_code', $commonCodes)->values();
            $core = $programSubjects->whereIn('unit_code', $coreCodes)->values();
            $other = $programSubjects->whereNotIn('unit_code', array_merge($basicCodes, $commonCodes, $coreCodes))->values();
        } else {
            $basic = Subject::whereIn('unit_code', $basicCodes)->where('archived', false)->get();
            $common = Subject::whereIn('unit_code', $commonCodes)->where('archived', false)->get();
            $core = Subject::whereIn('unit_code', $coreCodes)->where('archived', false)->get();
            $other = Subject::whereNotIn('unit_code', array_merge($basicCodes, $commonCodes, $coreCodes))
                ->where('archived', false)
                ->orderBy('name')
                ->get();
        }

        $existingGrades = $student->grades->keyBy('subject_id');

        return view('registrar.student_grades', compact('student', 'basic', 'common', 'core', 'other', 'existingGrades'));
    }

    // =====================
    // SUBJECTS & PROGRAMS
    // =====================
    public function subjects(Request $request)
    {
        $programs = Program::with('subjects')->where('archived', false)->orderBy('name')->get();
        return view('registrar.subjects', compact('programs'));
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit_code' => [
                'nullable',
                'string',
                'max:50',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $exists = Subject::where('unit_code', $value)
                            ->whereHas('programs', function ($query) use ($request) {
                                $query->where('program_id', $request->program_id);
                            })
                            ->exists();

                        if ($exists) {
                            $fail('This unit code already exists in the selected program.');
                        }
                    }
                },
            ],
            'category' => 'required|in:basic,common,core,other',
            'program_id' => 'required|exists:programs,id',
        ]);

        $subject = Subject::create($request->only(['name', 'unit_code', 'category']));
        $subject->programs()->attach($request->program_id);

        return redirect()->back()->with('success', 'Subject added successfully.');
    }

    public function updateSubject(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'unit_code' => [
                'nullable',
                'string',
                'max:50',
                function ($attribute, $value, $fail) use ($request, $subject) {
                    if ($value) {
                        $exists = Subject::where('unit_code', $value)
                            ->where('id', '!=', $subject->id) // exclude current subject
                            ->whereHas('programs', function ($query) use ($subject) {
                                $query->whereIn('program_id', $subject->programs->pluck('id'));
                            })
                            ->exists();

                        if ($exists) {
                            $fail('This unit code is already used by another subject in one of this subject\'s programs.');
                        }
                    }
                },
            ],
            'category' => 'required|in:basic,common,core,other',
        ]);

        $subject->update($request->only(['name', 'unit_code', 'category']));

        return redirect()->back()->with('success', 'Subject updated successfully.');
    }

    public function archiveSubject($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->archived = true;
        $subject->archived_at = now();
        $subject->save();
        return redirect()->back()->with('success', 'Subject archived.');
    }

    public function destroySubject($id)
    {
        $subject = Subject::findOrFail($id);
        if (! $subject->archived) {
            $subject->archived = true;
            $subject->archived_at = now();
            $subject->save();
        }
        $subject->delete();
        return redirect()->route('admin.programs')->with('success', 'Subject permanently deleted.');
    }

    // =====================
    // BATCHES
    // =====================
    public function batches(Request $request)
    {
        $query = Batch::where('archived', false); // ← Fixed the broken line!
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('name', 'like', "%{$search}%");
        }
        $batches = $query->paginate(10)->withQueryString();
        $programs = Program::where('archived', false)->get();
        return view('registrar.batches', compact('batches', 'programs'));
    }

    public function storeBatch(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:batches,name',
        ]);
        Batch::create([
            'name' => $validated['name'],
            'status' => 'active',
        ]);
        return redirect()->route('admin.batches')->with('success', 'Batch added successfully.');
    }

    public function updateBatch(Request $request, $id)
    {
        $batch = Batch::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:batches,name,' . $batch->id,
            'status' => 'required|in:active,completed',
        ]);
        $batch->update($validated);
        return redirect()->route('admin.batches')->with('success', 'Batch updated successfully.');
    }

    public function archiveBatch($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->archived = true;
        $batch->archived_at = now();
        $batch->save();
        Student::where('batch_id', $id)->update([
            'archived' => true,
            'archived_at' => now(),
        ]);
        return redirect()->back()->with('success', 'Batch and all its students have been archived.');
    }

    public function destroyBatch($id)
    {
        $batch = Batch::findOrFail($id);
        if (! $batch->archived) {
            $batch->archived = true;
            $batch->archived_at = now();
            $batch->save();
        }
        $batch->delete();
        return redirect()->route('admin.batches')->with('success', 'Batch permanently deleted.');
    }

    // =====================
    // PROGRAMS
    // =====================
    public function programs(Request $request)
    {
        $query = Program::where('archived', false);
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('name', 'like', "%{$search}%");
        }
        $programs = $query->paginate(10)->withQueryString();
        return view('registrar.programs', compact('programs'));
    }

    public function storeProgram(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:programs,name',
        ]);
        Program::create(['name' => $request->name]);
        return redirect()->route('admin.programs')->with('success', 'Program added successfully.');
    }

    public function updateProgram(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:programs,name,' . $program->id,
        ]);
        $program->update($validated);
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Program updated successfully.', 'program' => $program]);
        }
        return redirect()->route('admin.programs')->with('success', 'Program updated successfully.');
    }

    public function archiveProgram($id)
    {
        $program = Program::findOrFail($id);
        $program->archived = true;
        $program->archived_at = now();
        $program->save();
        return redirect()->back()->with('success', 'Program archived.');
    }

    public function destroyProgram($id)
    {
        $program = Program::findOrFail($id);
        if (! $program->archived) {
            $program->archived = true;
            $program->archived_at = now();
            $program->save();
        }
        $program->delete();
        return redirect()->route('admin.programs')->with('success', 'Program permanently deleted.');
    }

    public function archivedPrograms()
    {
        $programs = Program::where('archived', true)->orderByDesc('archived_at')->paginate(10)->withQueryString();
        return view('registrar.programs_archive', compact('programs'));
    }

    public function restoreProgram($id)
    {
        $program = Program::findOrFail($id);
        $program->archived = false;
        $program->archived_at = null;
        $program->save();
        return redirect()->route('admin.programs')->with('success', 'Program restored.');
    }

    // =====================
    // ARCHIVES
    // =====================
    public function archivedSubjects()
    {
        $subjects = Subject::where('archived', true)->orderByDesc('archived_at')->paginate(10)->withQueryString();
        return view('registrar.subject_archive', compact('subjects'));
    }

    public function archivedBatches()
    {
        $batches = Batch::where('archived', true)->orderByDesc('archived_at')->paginate(10)->withQueryString();
        return view('registrar.batch_archive', compact('batches'));
    }

    public function restoreSubject($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->archived = false;
        $subject->archived_at = null;
        $subject->save();
        return redirect()->route('admin.programs.archived')->with('success', 'Subject restored successfully.');
    }

    public function restoreBatch($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->archived = false;
        $batch->archived_at = null;
        $batch->save();
        return redirect()->route('admin.batches.archived')->with('success', 'Batch restored successfully.');
    }

    public function archivedTeachers()
    {
        $teachers = Teacher::where('archived', true)->orderByDesc('archived_at')->paginate(10)->withQueryString();
        return view('registrar.teacher_archive', compact('teachers'));
    }

    public function restoreTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->archived = false;
        $teacher->archived_at = null;
        $teacher->save();
        return redirect()->route('admin.teachers')->with('success', 'Teacher restored successfully.');
    }

    public function destroyTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        if (! $teacher->archived) {
            $teacher->archived = true;
            $teacher->archived_at = now();
            $teacher->save();
        }
        $teacher->delete();
        return redirect()->route('admin.teachers.archived')->with('success', 'Teacher permanently deleted.');
    }

    public function archivedStudents()
    {
        $students = Student::with(['batch', 'program'])->where('archived', true)->orderByDesc('archived_at')->paginate(10)->withQueryString();
        return view('registrar.student_archive', compact('students'));
    }

    public function restoreStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->archived = false;
        $student->archived_at = null;
        $student->save();
        return redirect()->route('admin.students.archived')->with('success', 'Student restored successfully.');
    }

    public function destroyStudent($id)
    {
        $student = Student::findOrFail($id);
        if (! $student->archived) {
            $student->archived = true;
            $student->save();
        }
        $student->delete();
        return redirect()->route('admin.students.archived')->with('success', 'Student permanently deleted.');
    }

    public function archives()
    {
        $teachers = Teacher::where('archived', true)->get();
        $students = Student::where('archived', true)->get();
        $subjects = Subject::where('archived', true)->get();
        $batches = Batch::where('archived', true)->get();
        return view('registrar.archives', compact('teachers', 'students', 'subjects', 'batches'));
    }

    public function gradesPdf($id, Request $request)
    {
        if (!auth()->guard('hr')->check()) {
            abort(403, 'Unauthorized action.');
        }

        $student = Student::with([
            'batch',
            'program.subjects',
            'grades.teacher'
        ])->findOrFail($id);

        $focusSubjectId = $request->query('subject');

        $program = $student->program;
        $subjectsQuery = $program ? $program->subjects()->where('archived', false) : collect();
        $subjects = $subjectsQuery->get();

        if ($focusSubjectId) {
            $subjects = $subjects->where('id', $focusSubjectId);
        }

        $basic  = $subjects->where('category', 'basic');
        $common = $subjects->where('category', 'common');
        $core   = $subjects->where('category', 'core');
        $other  = $subjects->where('category', 'other');

        $existingGrades = $student->grades->keyBy('subject_id');

        $allNumericGrades = $subjects->pluck('id')
            ->map(fn($sid) => $existingGrades[$sid]->grade ?? null)
            ->filter()
            ->map(fn($g) => floatval($g));

        $overallAvg = $allNumericGrades->count() > 0 ? round($allNumericGrades->avg(), 2) : null;

        $studentNo = $student->student_no ?? 'ID' . $student->id;
        $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $student->name);
        $filename = "Grades_{$safeName}_{$studentNo}.pdf";

        // === CRITICAL: Full output buffering cleanup ===
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        // DomPDF configuration
        Pdf::setOptions([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'isFontSubsettingEnabled' => true,
            'defaultFont' => 'Arial',
            'dpi' => 150,
            'tempDir' => storage_path('app/temp'),
            'chroot' => base_path(),
        ]);

        // Use the full facade class to avoid any alias issues
        return Pdf::loadView('registrar.student_grades_pdf', compact(
            'student',
            'basic',
            'common',
            'core',
            'other',
            'existingGrades',
            'overallAvg'
        ))
        ->setPaper('a4', 'portrait')
        ->download($filename);
    }
}