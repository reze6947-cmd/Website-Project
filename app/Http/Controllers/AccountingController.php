<?php

namespace App\Http\Controllers;

use App\Models\AccUploadedFile;
use App\Models\AccStudent;
use App\Models\AccPayment;
use App\Models\AccPaymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Course;

class AccountingController extends Controller
{
public function index(Request $request)
    {
        $hr = auth()->guard('hr')->user();
        if (!$hr || !$hr->isAccounting()) {
            return redirect()->route('home')->with('error', 'Accounting access is restricted.');
        }
        // Get all batches for filter (excluding archived students)
        $batches = AccStudent::where('is_archived', false)
            ->select('batch')
            ->distinct()
            ->orderBy('batch')
            ->pluck('batch');

        // Get uploaded files (exclude archived) with pagination (max 10 per page)
        $uploadedFiles = AccUploadedFile::where('is_archived', false)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Get course list for filter — prefer canonical entries from `courses` table but include any previously stored values
        $fileCourses = AccUploadedFile::where('is_archived', false)
            ->whereNotNull('course')
            ->pluck('course')
            ->filter()
            ->flatMap(function ($c) {
                return array_map('trim', explode(',', $c));
            })
            ->unique()
            ->values();

        $dbCourses = Course::orderBy('name')->pluck('name');

        $courses = $dbCourses->merge($fileCourses)->unique()->sort()->values();

        // Add this line to fetch all courses for the settings section
        $allCourses = Course::orderBy('name')->get();

        // Get ALL active payment types (including custom ones) ordered properly
        $paymentTypes = AccPaymentType::where('is_archived', false)
            ->orderBy('display_order')
            ->get();

        // Get only custom payment types for settings (exclude archived)
        $customPaymentTypes = AccPaymentType::where('is_custom', true)
            ->where('is_archived', false)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get statistics (exclude archived)
        $totalStudents = AccStudent::where('is_archived', false)->count();
        $totalPayments = AccPayment::where('is_archived', false)->count();
        $totalAmount = AccPayment::where('is_archived', false)->sum('amount');
        $totalMiscFees = AccPayment::where('is_misc_fee', true)
            ->where('is_archived', false)
            ->sum('amount');

        // Search and filter (exclude archived students)
        $query = AccStudent::where('is_archived', false)
            ->with(['payments' => function($query) {
                $query->where('is_archived', false);
            }, 'uploadedFile']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_code', 'like', "%{$search}%")
                  ->orWhere('vc_info', 'like', "%{$search}%")
                  ->orWhereHas('payments', function($q2) use ($search) {
                      $q2->where('or_number', 'like', "%{$search}%")
                         ->where('is_archived', false);
                  });
            });
        }

        if ($request->filled('batch') && $request->batch !== 'all') {
            $query->where('batch', $request->batch);
        }

        if ($request->filled('payment_date')) {
            $query->whereHas('payments', function($q) use ($request) {
                $q->whereDate('payment_date', $request->payment_date)
                  ->where('is_archived', false);
            });
        }

        // Filter by course (uploaded file course)
        if ($request->filled('course') && $request->course !== 'all') {
            $selectedCourse = $request->course;
            $query->whereHas('uploadedFile', function($q) use ($selectedCourse) {
                $q->where('course', 'like', '%' . $selectedCourse . '%');
            });
        }

        // By default, hide CAREGIVING NC II - ELDERLY students from the main dashboard
        // In the index() method, update the default hide condition:
        if (!$request->filled('course')) {
            $query->whereDoesntHave('uploadedFile', function($q) {
                $q->where('course', 'like', '%CAREGIVING NC II - ELDERLY%')
                ->orWhere('course', 'like', '%HEALTH CARE SERVICES NC II%')
                ->orWhere('course', 'like', '%CARE GIVING NC II%')
                ->orWhere('course', 'like', '%CAREGIVING NC II%'); // Add this line for no-space version
            });
        }

        $students = $query->orderBy('batch')
            ->orderBy('name')
            ->paginate(10);

        return view('accounting.index', compact(
            'students',
            'batches',
            'uploadedFiles',
            'totalStudents',
            'totalPayments',
            'totalAmount',
            'totalMiscFees',
            'paymentTypes',
            'customPaymentTypes',
            'courses',
            'allCourses'  // Add this to compact
        ));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:courses,name',
            'parent_course' => 'required|string|in:CAREGIVING NC II – ELDERLY,CARE GIVING NC II,HEALTH CARE SERVICES NC II'
        ]);

        $course = Course::create([
            'name' => $request->name,
            'parent_course' => $request->parent_course,
        ]);

        return response()->json(['course' => $course], 201);
    }

    // Add this new method for updating courses
    public function updateCourse(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:courses,name,' . $id,
            'parent_course' => 'required|string|in:CAREGIVING NC II – ELDERLY,CARE GIVING NC II,HEALTH CARE SERVICES NC II'
        ]);

        $course = Course::findOrFail($id);
        $course->update([
            'name' => $request->name,
            'parent_course' => $request->parent_course,
        ]);

        return response()->json(['course' => $course]);
    }

    public function editProfile()
    {
        $hr = auth()->guard('hr')->user();
        if (!$hr || !$hr->isAccounting()) {
            return redirect()->route('home')->with('error', 'Accounting access is restricted.');
        }

        return view('accounting.profile_edit', compact('hr'));
    }

    public function updateProfile(Request $request)
    {
        $hr = auth()->guard('hr')->user();
        if (!$hr || !$hr->isAccounting()) {
            return redirect()->route('home')->with('error', 'Accounting access is restricted.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:hrs,email,' . $hr->id,
            'password' => 'nullable|min:6',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $hr->name = $validated['name'];
        $hr->email = $validated['email'];

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('avatars', $filename, 'public');
            if (!empty($hr->avatar) && Storage::disk('public')->exists($hr->avatar)) {
                Storage::disk('public')->delete($hr->avatar);
            }
            $hr->avatar = $path;
        }

        if (!empty($validated['password'])) {
            $hr->password = $validated['password'];
        }
        $hr->save();

        try {
            auth()->guard('hr')->setUser($hr);
        } catch (\Exception $e) {
            // ignore
        }

        return redirect()->route('accounting.index')->with('success', 'Profile updated successfully.');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'excel_files' => 'required',
            'excel_files.*' => 'file|mimes:xlsx,xls|max:10240',
            'course' => 'nullable|array', // optional now
            'course.*' => 'nullable|string|max:255',
        ]);

        $files = $request->file('excel_files');
        if (!is_array($files)) {
            $files = [$files];
        }

        $summary = [];
        $errors = [];
        $seenOriginalNames = [];

        foreach ($files as $file) {
            $originalName = $file->getClientOriginalName();

            if (in_array($originalName, $seenOriginalNames)) {
                $errors[] = "File '{$originalName}' was skipped: duplicate filename in this upload request.";
                continue;
            }
            $seenOriginalNames[] = $originalName;

            $existing = AccUploadedFile::where('original_name', $originalName)
                ->where('is_archived', false)
                ->first();

            if ($existing) {
                $errors[] = "File '{$originalName}' was skipped: a file with the same name already exists (uploaded on " . $existing->created_at->format('M d, Y') . ").";
                continue;
            }

            try {
                DB::beginTransaction();

                $filename = time() . '_' . uniqid() . '_' . $originalName;
                $path = $file->storeAs('uploads/excel', $filename, 'public');

                $spreadsheet = IOFactory::load(storage_path('app/public/' . $path));
                $sheetNames = $spreadsheet->getSheetNames();

                foreach ($sheetNames as $sheetIndex => $sheetName) {
                    $worksheet = $spreadsheet->getSheet($sheetIndex);
                    $rows = $worksheet->toArray();

                    $batchName = 'Unknown Batch - ' . $sheetName;
                    if (!empty($rows[0][0])) {
                        $batchInfo = trim($rows[0][0]);
                        $batchParts = explode('-', $batchInfo);
                        if (count($batchParts) >= 2) {
                            $batchName = trim($batchParts[0]) . ' - ' . trim($batchParts[1]);
                        } else {
                            $batchName = $batchInfo;
                        }
                    }

                    $detectedCourse = null;
                    if (!empty($rows[1][0])) {
                        $detectedCourse = trim($rows[1][0]);
                    }

                    $sheetCourse = $detectedCourse ?: ($request->course[0] ?? 'Unknown Course');

                    $filePaymentDues = [];
                    try {
                        $headerRow = $rows[3] ?? null;
                        if ($headerRow) {
                            $allPaymentTypes = AccPaymentType::where('is_custom', false)
                                ->where('is_misc_fee', false)
                                ->orderBy('display_order')
                                ->get();
                            foreach ($allPaymentTypes as $paymentType) {
                                if ($paymentType->payment_key === 'downpayment') {
                                    $cols = ['amount_col' => 2, 'or_col' => 3, 'date_col' => 4];
                                } else {
                                    $paymentNumber = intval(str_replace(['st', 'nd', 'rd', 'th'], '', $paymentType->payment_key));
                                    if ($paymentNumber >= 1) {
                                        $startCol = 5 + (($paymentNumber - 1) * 3);
                                        $cols = ['amount_col' => $startCol, 'or_col' => $startCol + 1, 'date_col' => $startCol + 2];
                                    } else {
                                        continue;
                                    }
                                }
                                $headerCell = $headerRow[$cols['amount_col']] ?? null;
                                if ($headerCell && is_string($headerCell)) {
                                    if (preg_match('/\(([^)]+)\)/', $headerCell, $m)) {
                                        $raw = trim($m[1]);
                                        $ts = strtotime($raw);
                                        $due = $ts !== false ? date('M Y', $ts) : $raw;
                                        $filePaymentDues[$paymentType->payment_key] = $due;
                                    }
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        // Non-fatal
                    }

                    $sheetOriginalName = $originalName . ' - ' . $sheetName;

                    $uploadedFile = AccUploadedFile::create([
                        'filename' => $filename, // same physical file for all sheets
                        'original_name' => $sheetOriginalName,
                        'course' => $sheetCourse,
                        'batch_name' => $batchName,
                        'student_count' => 0,
                        'payment_count' => 0,
                        'total_amount' => 0,
                        'payment_due_map' => $filePaymentDues ?? []
                    ]);

                    $studentCount = 0;
                    $paymentCount = 0;
                    $totalAmount = 0;
                    $duplicateStudents = 0;

                    // === FIXED LOOP STARTS HERE ===
                    $currentStudent = null;
                    for ($j = 4; $j < count($rows); $j++) {
                        $row = $rows[$j];
                        $isCaregiving = str_contains(strtoupper($uploadedFile->course ?? ''), 'CAREGIVING NC II - ELDERLY');

                        // Student row
                        if (!empty($row[0]) && is_numeric($row[0]) && !empty($row[1])) {
                            $studentNumber = intval($row[0]);
                            $name = trim($row[1]);

                            $existingStudent = AccStudent::where('batch', $batchName)
                                ->where('student_number', $studentNumber)
                                ->first();

                            if ($existingStudent) {
                                $student = $existingStudent;
                                $student->update(['name' => $name]);
                                $duplicateStudents++;
                            } else {
                                $studentCode = 'B' . str_pad($studentCount + 1, 3, '0', STR_PAD_LEFT) .
                                              '-S' . str_pad($studentNumber, 3, '0', STR_PAD_LEFT) .
                                              '-F' . $uploadedFile->id;

                                $student = AccStudent::create([
                                    'student_code' => $studentCode,
                                    'student_number' => $studentNumber,
                                    'name' => $name,
                                    'batch' => $batchName,
                                    'batch_schedule' => '',
                                    'vc_info' => '',
                                    'uploaded_file_id' => $uploadedFile->id
                                ]);
                                $studentCount++;
                            }
                            $currentStudent = $student;

                            $this->processStudentPayments($currentStudent, $row, $uploadedFile, $paymentCount, $totalAmount, $filePaymentDues ?? []);
                        } else if ($currentStudent) {
                            // Check if this is a misc fee row (row after student with amount in column C)
                            if (empty($row[0]) && isset($row[2]) && $this->isValidAmount($row[2])) {
                                // Check if column B has VC info
                                if (!empty($row[1])) {
                                    $currentStudent->update(['vc_info' => trim($row[1])]);
                                }
                                $this->processVCRowPayment($currentStudent, $row, $uploadedFile, $paymentCount, $totalAmount, $filePaymentDues ?? []);
                            }

                            // Continuation row (blank column A) — process monthly + possible misc
                            if ($isCaregiving && empty($row[0]) && !$this->isRowCompletelyEmpty($row)) {
                                $this->processCaregivingPayments($currentStudent, $row, $uploadedFile, $paymentCount, $totalAmount, $filePaymentDues ?? []);

                                // Handle misc fee if present on blank row
                                if (isset($row[2]) && $this->isValidAmount($row[2])) {
                                    $amount = $this->parseAmount($row[2]);
                                    if (in_array($amount, [6000, 5000, 1000])) {
                                        $this->processVCRowPayment($currentStudent, $row, $uploadedFile, $paymentCount, $totalAmount, $filePaymentDues ?? []);
                                    }
                                }
                            }

                            // Reset currentStudent on completely empty row
                            if ($this->isRowCompletelyEmpty($row)) {
                                $currentStudent = null;
                            }
                        }
                    }
                    // === FIXED LOOP ENDS HERE ===

                    $uploadedFile->update([
                        'student_count' => $studentCount,
                        'payment_count' => $paymentCount,
                        'total_amount' => $totalAmount
                    ]);

                    $message = "Sheet '{$sheetName}' in '{$originalName}' uploaded successfully: Added {$studentCount} new students and {$paymentCount} payments.";
                    if ($duplicateStudents > 0) {
                        $message .= " Updated {$duplicateStudents} existing students.";
                    }
                    $summary[] = $message;
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                $errors[] = "File '{$originalName}' failed: " . $e->getMessage();
            }
        }

        if (!empty($summary)) {
            session()->flash('success', implode(' ', $summary));
            // Flag used to show a simple upload toast message in the UI
            session()->flash('upload_success', true);
        }
        if (!empty($errors)) {
            session()->flash('error', implode(' ', $errors));
        }

        return redirect()->route('accounting.index');
    }

    private function processStudentPayments($student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues = [])
{
    $course = strtoupper($uploadedFile->course ?? '');
    $isCaregivingElderly = str_contains($course, 'CAREGIVING NC II - ELDERLY');
    $isCaregivingNC2 = str_contains($course, 'CAREGIVING NC II') && !str_contains($course, 'ELDERLY');
    $isCareGivingWithSpace = str_contains($course, 'CARE GIVING NC II');

    // Treat child courses connected to HEALTH CARE SERVICES NC II as Health Care for parsing
    $parentHealth = 'HEALTH CARE SERVICES NC II';
    $isHealthCare = str_contains($course, $parentHealth) || 
        Course::where('parent_course', $parentHealth)->where('name', $uploadedFile->course ?? '')->exists();

    if ($isCaregivingElderly) {
        $this->processCaregivingPayments($student, $row, $uploadedFile, $paymentCount, $totalAmount, $filePaymentDues);
        return;
    }

    if ($isHealthCare) {
        $this->processHealthCarePayments($student, $row, $uploadedFile, $paymentCount, $totalAmount, $filePaymentDues);
        return;
    }

    // Add this condition for CAREGIVING NC II (without ELDERLY)
    if ($isCaregivingNC2 || $isCareGivingWithSpace) {
        // Process with 6 payments (downpayment + 1st to 6th)
        $this->processCaregivingNC2Payments($student, $row, $uploadedFile, $paymentCount, $totalAmount, $filePaymentDues);
        return;
    }

    // Original non-caregiving logic for other courses
    $allPaymentTypes = AccPaymentType::where('is_custom', false)
        ->where('is_misc_fee', false)
        ->orderBy('display_order')
        ->get();

        $baseColumns = [
            'downpayment' => ['amount_col' => 2, 'or_col' => 3, 'date_col' => 4],
        ];

        foreach ($allPaymentTypes as $paymentType) {
            if ($paymentType->payment_key === 'downpayment') {
                $cols = $baseColumns['downpayment'];
            } else {
                $paymentNumber = intval(str_replace(['st', 'nd', 'rd', 'th'], '', $paymentType->payment_key));
                if ($paymentNumber >= 1) {
                    $startCol = 5 + (($paymentNumber - 1) * 3);
                    $cols = [
                        'amount_col' => $startCol,
                        'or_col' => $startCol + 1,
                        'date_col' => $startCol + 2
                    ];
                } else {
                    continue;
                }
            }

            if (isset($row[$cols['amount_col']])) {
                $amount = $row[$cols['amount_col']];
                if ($this->isValidAmount($amount)) {
                    $payment = AccPayment::create([
                        'student_id' => $student->id,
                        'payment_type' => $paymentType->label,
                        'payment_key' => $paymentType->payment_key,
                        'amount' => $this->parseAmount($amount),
                        'or_number' => $this->parseOrNumber($row[$cols['or_col']] ?? null),
                        'payment_date' => $this->parseDate($row[$cols['date_col']] ?? null),
                        'due_date' => ($filePaymentDues[$paymentType->payment_key] ?? $paymentType->due_date),
                        'is_misc_fee' => false,
                        'uploaded_file_id' => $uploadedFile->id
                    ]);

                    $paymentCount++;
                    $totalAmount += $payment->amount;
                }
            }
        }
    }

    private function processCaregivingPayments($student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues = [])
{
    $createPayment = function($key, $amountCol, $orCol, $dateCol, $label) use (
        $student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues
    ) {
        if (!isset($row[$amountCol]) || !$this->isValidAmount($row[$amountCol])) {
            return;
        }

        $amount = $this->parseAmount($row[$amountCol]);
        $orNumber = $this->parseOrNumber($row[$orCol] ?? null);
        $paymentDate = $this->parseDate($row[$dateCol] ?? null);

        // Prevent duplicates: same key + amount + OR + date + file
        $exists = AccPayment::where('student_id', $student->id)
            ->where('payment_key', $key)
            ->where('amount', $amount)
            ->where('or_number', $orNumber)
            ->where('uploaded_file_id', $uploadedFile->id)
            ->when($paymentDate, fn($q) => $q->whereDate('payment_date', $paymentDate))
            ->exists();

        if (!$exists) {
            AccPayment::create([
                'student_id' => $student->id,
                'payment_type' => $label,
                'payment_key' => $key,
                'amount' => $amount,
                'or_number' => $orNumber,
                'payment_date' => $paymentDate,
                'due_date' => $filePaymentDues[$key] ?? null,
                'is_misc_fee' => false,
                'uploaded_file_id' => $uploadedFile->id
            ]);
            $paymentCount++;
            $totalAmount += $amount;
        }
    };

    // Downpayment (only 500)
    if (isset($row[2]) && $this->isValidAmount($row[2])) {
        $downAmount = $this->parseAmount($row[2]);
        if ($downAmount == 500) {
            $createPayment('downpayment', 2, 3, 4, 'Downpayment');
        }
    }

    // Monthly payments
    $createPayment('1st_month', 5, 6, 7, '1st Month');
    $createPayment('2nd_month', 8, 9, 10, '2nd Month');
    $createPayment('3rd_month', 11, 12, 13, '3rd Month');
}

    private function processVCRowPayment($student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues = [])
{
    if (!isset($row[2]) || !$this->isValidAmount($row[2])) {
        return;
    }

    $amount = $this->parseAmount($row[2]);
    $orNumber = $this->parseOrNumber($row[3] ?? null);
    $paymentDate = $this->parseDate($row[4] ?? null);

    // Prevent duplicates
    $exists = AccPayment::where('student_id', $student->id)
        ->where('payment_key', 'misc_fee')
        ->where('amount', $amount)
        ->where('or_number', $orNumber)
        ->where('uploaded_file_id', $uploadedFile->id)
        ->when($paymentDate, fn($q) => $q->whereDate('payment_date', $paymentDate))
        ->exists();

    if (!$exists) {
        AccPayment::create([
            'student_id' => $student->id,
            'payment_type' => 'Miscellaneous Fee',
            'payment_key' => 'misc_fee',
            'amount' => $amount,
            'or_number' => $orNumber,
            'payment_date' => $paymentDate,
            'due_date' => 'AS APPLICABLE',
            'is_misc_fee' => true,
            'uploaded_file_id' => $uploadedFile->id
        ]);
        $paymentCount++;
        $totalAmount += $amount;
    }
}

// Add this method after the caregivingElderly() method
public function healthCareServices(Request $request)
{
    $hr = auth()->guard('hr')->user();
    if (!$hr || !$hr->isAccounting()) {
        return redirect()->route('home')->with('error', 'Accounting access is restricted.');
    }
    
    // Filter specifically for HEALTH CARE SERVICES NC II and any connected child courses
    $parentCourse = 'HEALTH CARE SERVICES NC II';
    $childCourses = Course::where('parent_course', $parentCourse)->pluck('name')->toArray();

    // Include uploaded-file course names that reference Health Care so dropdown reflects real values
    $fileCourses = AccUploadedFile::where('is_archived', false)
        ->whereNotNull('course')
        ->where(function($q) {
            $q->where('course', 'like', '%HEALTH CARE%')
              ->orWhere('course', 'like', '%HEALTHCARE%')
              ->orWhere('course', 'like', '%HEALTH%');
        })
        ->pluck('course')
        ->filter()
        ->map(function($c){
            // Normalize: trim, collapse spaces, replace en/em-dashes with hyphen, upper-case
            return strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $c))));
        })
        ->unique()
        ->values();

    $childCoursesNormalized = collect($childCourses)->map(function($c){
        return strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $c))));
    })->unique()->values();

    $parentCourseNormalized = strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $parentCourse))));

    $courses = $childCoursesNormalized->merge($fileCourses)->push($parentCourseNormalized)->unique()->sort()->values();

    $query = AccStudent::where('is_archived', false)
        ->whereHas('uploadedFile', function($q) use ($parentCourse, $childCourses) {
            $q->where('course', 'like', "%{$parentCourse}%");
            if (!empty($childCourses)) {
                $q->orWhereIn('course', $childCourses);
            }
        })
        ->with(['payments' => function($query) {
            $query->where('is_archived', false)
                  ->orderBy('payment_date', 'asc');
        }, 'uploadedFile']);
    
    // Get all batches for this course
    $batches = $query->clone()
        ->select('batch')
        ->distinct()
        ->orderBy('batch')
        ->pluck('batch');
    
    // Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('student_code', 'like', "%{$search}%")
              ->orWhere('vc_info', 'like', "%{$search}%")
              ->orWhereHas('payments', function($q2) use ($search) {
                  $q2->where('or_number', 'like', "%{$search}%")
                     ->where('is_archived', false);
              });
        });
    }
    
    // Batch filter
    if ($request->filled('batch') && $request->batch !== 'all') {
        $query->where('batch', $request->batch);
    }
    
    // Course filter (normalize dashes/spaces and do case-insensitive match)
    if ($request->filled('course') && $request->course !== 'all') {
        $selectedCourse = $request->course;
        $normalizedSelected = strtoupper(str_replace(["–", "—"], "-", trim(preg_replace('/\s+/', ' ', $selectedCourse))));
        $normalizedSelectedAlt = str_replace('HEALTH CARE', 'HEALTHCARE', $normalizedSelected);

        $query->whereHas('uploadedFile', function($q) use ($normalizedSelected, $normalizedSelectedAlt) {
            $q->whereRaw("(REPLACE(REPLACE(UPPER(course), '–', '-'), '—', '-') LIKE ? OR REPLACE(REPLACE(UPPER(course), '–', '-'), '—', '-') LIKE ?)", ['%'.$normalizedSelected.'%','%'.$normalizedSelectedAlt.'%']);
        });
    }

    // Payment Date filter
    if ($request->filled('payment_date')) {
        $query->whereHas('payments', function($q) use ($request) {
            $q->whereDate('payment_date', $request->payment_date)
              ->where('is_archived', false);
        });
    }
    
    $students = $query->orderBy('batch')
        ->orderBy('name')
        ->paginate(10);
    
    // Create custom payment types structure for Health Care Services
    $healthCarePaymentTypes = collect([
        (object)[
            'payment_key' => 'downpayment',
            'label' => 'Downpayment',
            'is_misc_fee' => false,
            'is_custom' => false,
            'due_date' => null,
            'max_payments' => 1
        ],
        (object)[
            'payment_key' => 'misc_fee',
            'label' => 'Miscellaneous Fee',
            'is_misc_fee' => true,
            'is_custom' => false,
            'due_date' => 'AS APPLICABLE',
            'max_payments' => 1
        ]
    ]);
    
    // Add 1st to 9th payments
    for ($i = 1; $i <= 9; $i++) {
        $suffix = $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'));
        $healthCarePaymentTypes->push((object)[
            'payment_key' => $i . $suffix,
            'label' => $i . $suffix . ' Payment',
            'is_misc_fee' => false,
            'is_custom' => false,
            'due_date' => null,
            'max_payments' => 1
        ]);
    }
    
    return view('accounting.health-care-services', compact(
        'students',
        'batches',
        'healthCarePaymentTypes',
        'courses'
    ));
}

// Add this method for student details
public function healthCareStudentDetails($id)
{
    try {
        $student = AccStudent::where('is_archived', false)
            ->with(['payments' => function($query) {
                $query->where('is_archived', false)
                      ->orderBy('payment_date', 'asc');
            }, 'uploadedFile'])
            ->findOrFail($id);
        
        // Check if student is from Health Care Services course (including child courses)
        $parentCourse = 'HEALTH CARE SERVICES NC II';
        $uploadedCourse = $student->uploadedFile->course ?? '';
        $isHealthCare = str_contains(strtoupper($uploadedCourse), strtoupper($parentCourse))
            || Course::where('parent_course', $parentCourse)->where('name', $uploadedCourse)->exists();
        
        if (!$isHealthCare) {
            return response()->json([
                'success' => false,
                'message' => 'Student is not from HEALTH CARE SERVICES NC II course'
            ]);
        }
        
        // Create payment types structure for Health Care Services
        $healthCarePaymentTypes = collect([
            (object)[
                'payment_key' => 'downpayment',
                'label' => 'Downpayment',
                'is_misc_fee' => false,
                'is_custom' => false,
                'due_date' => null,
                'max_payments' => 1
            ],
            (object)[
                'payment_key' => 'misc_fee',
                'label' => 'Miscellaneous Fee',
                'is_misc_fee' => true,
                'is_custom' => false,
                'due_date' => 'AS APPLICABLE',
                'max_payments' => 1
            ]
        ]);
        
        // Add 1st to 9th payments
        for ($i = 1; $i <= 9; $i++) {
            $suffix = $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'));
            $healthCarePaymentTypes->push((object)[
                'payment_key' => $i . $suffix,
                'label' => $i . $suffix . ' Payment',
                'is_misc_fee' => false,
                'is_custom' => false,
                'due_date' => null,
                'max_payments' => 1
            ]);
        }
        
        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');
        
        // Calculate totals
        $regularTotal = $student->payments->where('is_misc_fee', false)->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $regularTotal + $miscTotal;
        
        $html = view('accounting.health-care-student-details', compact(
            'student',
            'healthCarePaymentTypes',
            'paymentsByType',
            'regularTotal',
            'miscTotal',
            'totalPaid'
        ))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'batch' => $student->batch,
                'vc_info' => $student->vc_info
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

public function generateHealthCarePDF($id)
{
    try {
        $student = AccStudent::with(['payments', 'uploadedFile'])->findOrFail($id);

        // Create Health Care Services payment types list (1st to 9th)
        $paymentTypes = collect([
            (object)['payment_key' => 'downpayment', 'label' => 'Downpayment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
        ]);
        
        // Add 1st to 9th payments
        for ($i = 1; $i <= 9; $i++) {
            $suffix = $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'));
            $paymentTypes->push((object)[
                'payment_key' => $i . $suffix,
                'label' => $i . $suffix . ' Payment',
                'is_misc_fee' => false,
                'is_custom' => false,
                'due_date' => null,
            ]);
        }
        
        // Add misc fee
        $paymentTypes->push((object)['payment_key' => 'misc_fee', 'label' => 'Miscellaneous Fee', 'is_misc_fee' => true, 'is_custom' => false, 'due_date' => 'AS APPLICABLE']);

        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');

        // Debug: Log what payments exist
        \Log::info('Health Care PDF - Student Payments:', [
            'student_id' => $student->id,
            'payments_count' => $student->payments->count(),
            'payment_keys' => $student->payments->pluck('payment_key')->toArray(),
            'grouped_keys' => $paymentsByType->keys()->toArray(),
        ]);

        // Calculate totals
        $regularTotal = $student->payments->where('is_misc_fee', false)->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $regularTotal + $miscTotal;

        $data = [
            'student' => $student,
            'paymentTypes' => $paymentTypes,
            'paymentsByType' => $paymentsByType,
            'regularTotal' => $regularTotal,
            'miscTotal' => $miscTotal,
            'totalPaid' => $totalPaid,
            'generatedDate' => now()->format('F d, Y h:i A'),
            'course_type' => 'healthcare', // Add this to identify in the PDF view
        ];

        // Load a healthcare-specific PDF view if it exists, otherwise use the generic one
        $pdfView = view()->exists('accounting.pdf.healthcare-student-report') 
            ? 'accounting.pdf.healthcare-student-report' 
            : 'accounting.pdf.student-report';
        
        $pdf = Pdf::loadView($pdfView, $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download("health-care-student-{$student->student_number}.pdf");

    } catch (\Exception $e) {
        \Log::error('Health Care PDF Generation Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate health care PDF: ' . $e->getMessage()
        ], 500);
    }
}

    private function isRowCompletelyEmpty($row)
    {
        foreach ($row as $cell) {
            if (!empty(trim($cell ?? ''))) {
                return false;
            }
        }
        return true;
    }

    private function isValidAmount($amount)
    {
        if (empty($amount)) return false;
        
        $parsed = $this->parseAmount($amount);
        return $parsed > 0;
    }
    
    private function parseAmount($amount)
    {
        if (is_numeric($amount)) {
            return floatval($amount);
        }
        
        if (is_string($amount)) {
            $clean = preg_replace('/[^0-9.]/', '', $amount);
            return floatval($clean);
        }
        
        return 0;
    }
    
    private function parseOrNumber($orNumber)
    {
        if (empty($orNumber)) return null;
        
        if (is_numeric($orNumber)) {
            return strval(intval($orNumber));
        }
        
        $clean = preg_replace('/[^0-9]/', '', strval($orNumber));
        return !empty($clean) ? $clean : null;
    }
    
    private function parseDate($dateValue)
    {
    if (empty($dateValue)) {
        return null;
    }

    try {
        // Case 1: Excel serial number (e.g., 45818)
        if (is_numeric($dateValue)) {
            return Date::excelToDateTimeObject($dateValue)->format('Y-m-d');
        }

        // Case 2: String date - try multiple common formats
        if (is_string($dateValue)) {
            $dateValue = trim($dateValue);

            // List of formats to try (most common first)
            $formats = [
                'm/d/y',   // 10/21/25 → 2025-10-21
                'm/d/Y',   // 10/21/2025 → 2025-10-21
                'n/j/y',   // 10/21/25 without leading zeros
                'n/j/Y',   // 3/11/2025
                'd/m/y',   // In case day/month is swapped
                'd/m/Y',
                'Y-m-d',
                'm-d-y',
                'm-d-Y',
            ];

            foreach ($formats as $format) {
                $date = \DateTime::createFromFormat($format, $dateValue);
                if ($date !== false && $date->format($format) === $dateValue) {
                    return $date->format('Y-m-d');
                }
            }

            // Final fallback: let strtotime try (very forgiving)
            $timestamp = strtotime($dateValue);
            if ($timestamp !== false) {
                return date('Y-m-d', $timestamp);
            }
        }

        return null;

    } catch (\Exception $e) {
        // Log if needed: \Log::warning('Date parse failed: ' . $dateValue);
        return null;
    }
}
    
    // Delete uploaded file
    public function deleteFile(Request $request, $id)
    {
        try {
            $file = AccUploadedFile::findOrFail($id);
            
            // Delete physical file
            Storage::delete('public/uploads/excel/' . $file->filename);
            
            // Delete database records (cascade will handle related records)
            $file->delete();

            $redirectTarget = $request->input('redirect');
            if ($redirectTarget === 'archived') {
                return redirect()->route('accounting.files.archived')
                    ->with('success', 'File and all related data deleted successfully!');
            }
            
            return redirect()->route('accounting.index')
                ->with('success', 'File and all related data deleted successfully!');
            
        } catch (\Exception $e) {
            $redirectTarget = $request->input('redirect');
            if ($redirectTarget === 'archived') {
                return redirect()->route('accounting.files.archived')
                    ->with('error', 'Error deleting file: ' . $e->getMessage());
            }
            return redirect()->route('accounting.index')
                ->with('error', 'Error deleting file: ' . $e->getMessage());
        }
    }
    
     // Update addPaymentType method to include payment_key
    public function addPaymentType(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'payment_key' => 'required|string|max:100|unique:acc_payment_types',
            'due_date' => 'nullable|string|max:50',
        ]);
        
        AccPaymentType::create([
            'payment_key' => $request->payment_key,
            'label' => $request->label,
            'due_date' => $request->due_date,
            'display_order' => 100, // Put custom types at the end
            'is_custom' => true,
            'is_misc_fee' => false,
            
        ]);
        
        return redirect()->route('accounting.index')
            ->with('success', 'Payment type added successfully!');
    }

    // Add single student manually (from Add Student modal)
    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'batch' => 'required|string|max:255',
            'course' => 'nullable|array',
            'course.*' => 'nullable|string|max:255',
            'vc_info' => 'nullable|string|max:1000',

            // Optional payment inputs
            'downpayment_amount' => 'nullable',
            'downpayment_due' => 'nullable|string|max:50',
            'downpayment_date' => 'nullable|date',

            'payment_1_amount' => 'nullable',
            'payment_1_due' => 'nullable|string|max:50',
            'payment_1_date' => 'nullable|date',
            'payment_2_amount' => 'nullable',
            'payment_2_due' => 'nullable|string|max:50',
            'payment_2_date' => 'nullable|date',
            'payment_3_amount' => 'nullable',
            'payment_3_due' => 'nullable|string|max:50',
            'payment_3_date' => 'nullable|date',
            'payment_4_amount' => 'nullable',
            'payment_4_due' => 'nullable|string|max:50',
            'payment_4_date' => 'nullable|date',
            'payment_5_amount' => 'nullable',
            'payment_5_due' => 'nullable|string|max:50',
            'payment_5_date' => 'nullable|date',
            'payment_6_amount' => 'nullable',
            'payment_6_due' => 'nullable|string|max:50',
            'payment_6_date' => 'nullable|date',
            'payment_misc_amount' => 'nullable',
            'payment_misc_due' => 'nullable|string|max:50',
            'payment_misc_date' => 'nullable|date',
        ]);

        // Prevent duplicates in same batch by name
        $exists = AccStudent::where('batch', $request->batch)
            ->where('name', $request->name)
            ->first();

        if ($exists) {
            return redirect()->route('accounting.index')
                ->with('error', 'Student with that name already exists in this batch.');
        }

        // Generate student code
        $studentCode = 'M' . time() . '-' . uniqid();

        // Auto-generate student number
        $studentNumber = AccStudent::where('batch', $request->batch)->max('student_number');
        $studentNumber = $studentNumber ? intval($studentNumber) + 1 : 1;
        while (AccStudent::where('batch', $request->batch)->where('student_number', $studentNumber)->exists()) {
            $studentNumber++;
        }

        // Find or create a manual uploaded file record for this batch
        $defaults = [
            'filename' => 'manual-' . preg_replace('/[^A-Za-z0-9]+/', '-', $request->batch) . '-' . time(),
            'student_count' => 0,
            'payment_count' => 0,
            'total_amount' => 0,
            'payment_due_map' => []
        ];

        // Add course to defaults only if the column exists (defensive for environments where migrations weren't run yet)
        if (Schema::hasColumn('acc_uploaded_files', 'course')) {
            $courses = array_filter((array) $request->input('course', []));
            $defaults['course'] = $courses ? implode(', ', $courses) : null;
        }

        $manualFile = AccUploadedFile::firstOrCreate([
            'original_name' => 'Manual Entry',
            'batch_name' => $request->batch
        ], $defaults);

        // Ensure course is set/updated if the user provided one and the column exists
        if (Schema::hasColumn('acc_uploaded_files', 'course')) {
            $courses = array_filter((array) $request->input('course', []));
            $courseString = $courses ? implode(', ', $courses) : null;
            if ($request->filled('course') && ($manualFile->course ?? null) !== $courseString) {
                $manualFile->course = $courseString;
                $manualFile->save();
            }
        }

        // Create the student
        $student = AccStudent::create([
            'student_code' => $studentCode,
            'student_number' => $studentNumber,
            'name' => $request->name,
            'batch' => $request->batch,
            'batch_schedule' => '',
            'vc_info' => $request->vc_info ?? '',
            'uploaded_file_id' => $manualFile->id
        ]);

        // Increment student count
        $manualFile->increment('student_count');

        // Build payment inputs (include downpayment and dates)
        $paymentInputs = [
            'downpayment' => ['amount' => $request->input('downpayment_amount'), 'due' => $request->input('downpayment_due'), 'date' => $request->input('downpayment_date')],
            '1st' => ['amount' => $request->input('payment_1_amount'), 'due' => $request->input('payment_1_due'), 'date' => $request->input('payment_1_date')],
            '2nd' => ['amount' => $request->input('payment_2_amount'), 'due' => $request->input('payment_2_due'), 'date' => $request->input('payment_2_date')],
            '3rd' => ['amount' => $request->input('payment_3_amount'), 'due' => $request->input('payment_3_due'), 'date' => $request->input('payment_3_date')],
            '4th' => ['amount' => $request->input('payment_4_amount'), 'due' => $request->input('payment_4_due'), 'date' => $request->input('payment_4_date')],
            '5th' => ['amount' => $request->input('payment_5_amount'), 'due' => $request->input('payment_5_due'), 'date' => $request->input('payment_5_date')],
            '6th' => ['amount' => $request->input('payment_6_amount'), 'due' => $request->input('payment_6_due'), 'date' => $request->input('payment_6_date')],
            'misc_fee' => ['amount' => $request->input('payment_misc_amount'), 'due' => $request->input('payment_misc_due'), 'date' => $request->input('payment_misc_date')],
        ];

        $paymentsCreated = 0;
        $totalAmount = 0;

        $dueMap = $manualFile->payment_due_map ?? [];

        foreach ($paymentInputs as $key => $vals) {
            $amt = $this->parseAmount($vals['amount'] ?? null);
            $due = $vals['due'] ?? null;
            $date = $vals['date'] ?? null;
            $parsedDate = $this->parseDate($date);

            // Update due map if provided
            if (!empty($due)) {
                $dueMap[$key] = $due;
            }

            if ($amt > 0) {
                $paymentType = AccPaymentType::where('payment_key', $key)->first();
                $label = $paymentType ? $paymentType->label : ($key === 'misc_fee' ? 'Miscellaneous Fee' : strtoupper($key) . ' Payment');
                $isMisc = $key === 'misc_fee';

                // Prevent duplicate payment creation for the same student if an identical payment exists
                $paymentExistsQuery = AccPayment::where('student_id', $student->id)
                    ->where('payment_key', $key)
                    ->where('amount', $amt)
                    ->where('uploaded_file_id', $manualFile->id);

                if ($parsedDate) {
                    $paymentExistsQuery->whereDate('payment_date', $parsedDate);
                } else {
                    $paymentExistsQuery->whereNull('payment_date');
                }

                if ($paymentExistsQuery->exists()) {
                    // Skip creating duplicate
                    continue;
                }

                AccPayment::create([
                    'student_id' => $student->id,
                    'payment_type' => $label,
                    'payment_key' => $key,
                    'amount' => $amt,
                    'or_number' => null,
                    'payment_date' => $parsedDate,
                    'due_date' => $due ?? ($paymentType ? $paymentType->due_date : null),
                    'is_misc_fee' => $isMisc,
                    'uploaded_file_id' => $manualFile->id
                ]);

                $paymentsCreated++;
                $totalAmount += $amt;
            }
        }


        // Save updated due map
        $manualFile->payment_due_map = $dueMap;
        $manualFile->save();

        // Update file statistics
        $this->updateFileStatistics($manualFile->id);

        $message = 'Student added successfully.';
        if ($paymentsCreated > 0) {
            $message .= " Added {$paymentsCreated} payment(s).";
        }

        return redirect()->route('accounting.index')
            ->with('success', $message);
    }
    //new payment type
    




    //new
    // Add new payment for student
public function addPayment(Request $request, $id)
{
    try {
        $student = AccStudent::where('is_archived', false)->findOrFail($id);
        
        $request->validate([
            'payment_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'or_number' => 'nullable|string',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        
        $paymentType = AccPaymentType::where('payment_key', $request->payment_type)->first();
        
        $payment = AccPayment::create([
            'student_id' => $student->id,
            'payment_type' => $paymentType ? $paymentType->label : $request->payment_type,
            'payment_key' => $request->payment_type,
            'amount' => $request->amount,
            'or_number' => $request->or_number,
            'payment_date' => $request->payment_date,
            'due_date' => $paymentType ? $paymentType->due_date : null,
            'is_misc_fee' => $paymentType ? $paymentType->is_misc_fee : false,
            'notes' => $request->notes,
            'uploaded_file_id' => $student->uploaded_file_id,
        ]);
        
        // Update uploaded file statistics
        $this->updateFileStatistics($student->uploaded_file_id);
        
        return response()->json([
            'success' => true,
            'message' => 'Payment added successfully!',
            'payment' => $payment
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error adding payment: ' . $e->getMessage()
        ]);
    }
}

// Update existing payment
public function updatePayment(Request $request, $id)
{
    try {
        $student = AccStudent::findOrFail($id);
        
        $request->validate([
            'payment_id' => 'required|exists:acc_payments,id',
            'payment_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'or_number' => 'nullable|string',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        
        $payment = AccPayment::where('id', $request->payment_id)
            ->where('student_id', $student->id)
            ->firstOrFail();
        
        // Check if this is a custom payment
        $isCustom = $request->has('is_custom') && $request->is_custom === 'true';
        
        $payment->update([
            'payment_type' => $request->payment_type,
            'payment_key' => $isCustom ? 'custom_' . strtolower(str_replace(' ', '_', $request->payment_type)) : $payment->payment_key,
            'amount' => $request->amount,
            'or_number' => $request->or_number,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
            'is_custom' => $isCustom,
        ]);
        
        // Update uploaded file statistics
        $this->updateFileStatistics($student->uploaded_file_id);
        
        return response()->json([
            'success' => true,
            'message' => 'Payment updated successfully!',
            'payment' => $payment
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error updating payment: ' . $e->getMessage()
        ]);
    }
}

// Delete payment
public function deletePayment($studentId, $paymentId)
{
    try {
        $payment = AccPayment::where('id', $paymentId)
            ->where('student_id', $studentId)
            ->firstOrFail();
        
        $fileId = $payment->uploaded_file_id;
        $payment->delete();
        
        // Update uploaded file statistics
        $this->updateFileStatistics($fileId);
        
        return response()->json([
            'success' => true,
            'message' => 'Payment deleted successfully!'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error deleting payment: ' . $e->getMessage()
        ]);
    }
}

// Helper method to update file statistics
private function updateFileStatistics($fileId)
{
    $file = AccUploadedFile::find($fileId);
    if ($file) {
        $file->update([
            'payment_count' => AccPayment::where('uploaded_file_id', $fileId)->count(),
            'total_amount' => AccPayment::where('uploaded_file_id', $fileId)->sum('amount')
        ]);
    }
}

// Student details method - update to return JSON
public function studentDetails($id)
{
    try {
        $student = AccStudent::where('is_archived', false)
            ->with(['payments' => function($query) {
                $query->where('is_archived', false);
            }, 'uploadedFile'])
            ->findOrFail($id);
        
        // Get all payment types
        $paymentTypes = AccPaymentType::where('is_archived', false)
            ->orderBy('display_order')
            ->get();
        
        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');
        
        // Calculate totals
        $regularTotal = $student->payments->where('is_misc_fee', false)->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $regularTotal + $miscTotal;
        
        $html = view('accounting.student-details', compact(
            'student',
            'paymentTypes',
            'paymentsByType',
            'regularTotal',
            'miscTotal',
            'totalPaid'
        ))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'batch' => $student->batch
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
// Get single payment details
public function getPayment($studentId, $paymentId)
{
    try {
        $payment = AccPayment::where('is_archived', false)
            ->where('id', $paymentId)
            ->where('student_id', $studentId)
            ->firstOrFail();
        
        return response()->json([
            'success' => true,
            'payment' => $payment
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Payment not found'
        ]);
    }
}
//news
public function generatePDF($id)
{
    try {
        $student = AccStudent::with(['payments', 'uploadedFile'])->findOrFail($id);
        
        // Get all payment types
        $paymentTypes = AccPaymentType::orderBy('display_order')->get();
        
        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');
        
        // Calculate totals
        $regularTotal = $student->payments->where('is_misc_fee', false)->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $regularTotal + $miscTotal;
        
        $data = [
            'student' => $student,
            'paymentTypes' => $paymentTypes,
            'paymentsByType' => $paymentsByType,
            'regularTotal' => $regularTotal,
            'miscTotal' => $miscTotal,
            'totalPaid' => $totalPaid,
            'generatedDate' => now()->format('F d, Y h:i A'),
        ];
        
        // Generate PDF with landscape orientation
        $pdf = Pdf::loadView('accounting.pdf.student-report', $data)
            ->setPaper('a4', 'landscape');
        
        // Return PDF for download
        return $pdf->download("student-payment-{$student->student_number}.pdf");
        
    } catch (\Exception $e) {
        // If PDF generation fails, return JSON error
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate PDF: ' . $e->getMessage()
        ], 500);
    }
}

// Generate caregiving-specific PDF (only DOWNPAYMENT, 1st/2nd/3rd Month, Misc Fee)
public function generateCaregivingPDF($id)
{
    try {
        $student = AccStudent::with(['payments', 'uploadedFile'])->findOrFail($id);

        // Create caregiving payment types list (limited set)
        $paymentTypes = collect([
            (object)['payment_key' => 'downpayment', 'label' => 'Downpayment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => '1st_month', 'label' => '1st Month', 'is_misc_fee' => false, 'is_custom' => true, 'due_date' => null],
            (object)['payment_key' => '2nd_month', 'label' => '2nd Month', 'is_misc_fee' => false, 'is_custom' => true, 'due_date' => null],
            (object)['payment_key' => '3rd_month', 'label' => '3rd Month', 'is_misc_fee' => false, 'is_custom' => true, 'due_date' => null],
            (object)['payment_key' => 'misc_fee', 'label' => 'Miscellaneous Fee', 'is_misc_fee' => true, 'is_custom' => false, 'due_date' => 'AS APPLICABLE'],
        ]);

        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');

        // Totals (only include caregiving payment keys in regular total)
        $regularTotal = $student->payments->where('is_misc_fee', false)
            ->whereIn('payment_key', ['downpayment', '1st_month', '2nd_month', '3rd_month'])
            ->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $student->payments->sum('amount');

        $data = [
            'student' => $student,
            'paymentTypes' => $paymentTypes,
            'paymentsByType' => $paymentsByType,
            'regularTotal' => $regularTotal,
            'miscTotal' => $miscTotal,
            'totalPaid' => $totalPaid,
            'generatedDate' => now()->format('F d, Y h:i A'),
        ];

        $pdf = Pdf::loadView('accounting.pdf.student-report', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download("caregiving-student-{$student->student_number}.pdf");

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate caregiving PDF: ' . $e->getMessage()
        ], 500);
    }
}

// Archive payment type instead of delete
// Archive payment type instead of delete
public function deletePaymentType(Request $request, $id)
{
    try {
        DB::beginTransaction();
        
        $paymentType = AccPaymentType::findOrFail($id);
        
        // Archive the payment type
        $paymentType->update([
            'is_archived' => true,
            'archived_at' => now(),
        ]);
        
        // Also archive all payments of this type
        AccPayment::where('payment_key', $paymentType->payment_key)
            ->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);
        
        DB::commit();
        
        // Check if request is AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment type and related payments archived successfully!'
            ]);
        }
        
        return redirect()->route('accounting.index')
            ->with('success', 'Payment type and related payments archived successfully!');
            
    } catch (\Exception $e) {
        DB::rollBack();
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Error archiving payment type: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->route('accounting.index')
            ->with('error', 'Error archiving payment type: ' . $e->getMessage());
    }
}

// Permanently delete a payment type and its payments (force delete)
public function forceDeletePaymentType(Request $request, $id)
{
    try {
        DB::beginTransaction();

        $paymentType = AccPaymentType::findOrFail($id);
        $paymentKey = $paymentType->payment_key;

        // Permanently remove payments of this type
        AccPayment::where('payment_key', $paymentKey)->delete();

        // Permanently remove the payment type
        $paymentType->delete();

        DB::commit();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment type permanently deleted.'
            ]);
        }

        return redirect()->route('accounting.paymentTypes.archived')
            ->with('success', 'Payment type permanently deleted.');

    } catch (\Exception $e) {
        DB::rollBack();
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting payment type: ' . $e->getMessage()
            ], 500);
        }

        return redirect()->route('accounting.paymentTypes.archived')
            ->with('error', 'Error deleting payment type: ' . $e->getMessage());
    }
}

// Get payment type for editing
    public function editPaymentType($id)
    {
        try {
            $paymentType = AccPaymentType::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'paymentType' => $paymentType
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment type not found'
            ], 404);
        }
    }
// Update payment type
    public function updatePaymentType(Request $request, $id)
    {
        try {
            $request->validate([
                'label' => 'required|string|max:100',
                'payment_key' => 'required|string|max:100|unique:acc_payment_types,payment_key,' . $id,
                'due_date' => 'nullable|string|max:50',
                'is_active' => 'boolean'
            ]);
            
            $paymentType = AccPaymentType::findOrFail($id);
            
            $paymentType->update([
                'label' => $request->label,
                'payment_key' => $request->payment_key,
                'due_date' => $request->due_date,
                'is_active' => $request->boolean('is_active')
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment type updated successfully!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating payment type: ' . $e->getMessage()
            ], 500);
        }
    }
// Archive uploaded file
// Archive uploaded file
public function archiveFile(Request $request, $id)
{
    try {
        DB::beginTransaction();
        
        $file = AccUploadedFile::findOrFail($id);
        
        // Archive the file
        $file->update([
            'is_archived' => true,
            'archived_at' => now(),
        ]);
        
        // Also archive all students from this file
        AccStudent::where('uploaded_file_id', $file->id)
            ->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);
        
        // Also archive all payments from this file
        AccPayment::where('uploaded_file_id', $file->id)
            ->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);
        
        DB::commit();
        
        // Check if request is AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'File "' . $file->original_name . '" and all related data archived successfully!'
            ]);
        }
        
        return redirect()->route('accounting.index')
            ->with('success', 'File "' . $file->original_name . '" and all related data archived successfully!');
            
    } catch (\Exception $e) {
        DB::rollBack();
        
        // Check if request is AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Error archiving file: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->route('accounting.index')
            ->with('error', 'Error archiving file: ' . $e->getMessage());
    }
}

    // Bulk archive selected uploaded files
    public function archiveFiles(Request $request)
    {
        $ids = $request->input('ids', []);

        if (!is_array($ids) || count($ids) === 0) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([ 'success' => false, 'message' => 'No files selected.' ], 422);
            }
            return redirect()->route('accounting.index')->with('error', 'No files selected.');
        }

        try {
            DB::beginTransaction();

            $files = AccUploadedFile::whereIn('id', $ids)->get();

            foreach ($files as $file) {
                $file->update([
                    'is_archived' => true,
                    'archived_at' => now(),
                ]);

                AccStudent::where('uploaded_file_id', $file->id)
                    ->update([
                        'is_archived' => true,
                        'archived_at' => now(),
                    ]);

                AccPayment::where('uploaded_file_id', $file->id)
                    ->update([
                        'is_archived' => true,
                        'archived_at' => now(),
                    ]);
            }

            DB::commit();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([ 'success' => true, 'message' => 'Selected files and related data archived successfully!' ]);
            }

            return redirect()->route('accounting.index')->with('success', 'Selected files archived successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([ 'success' => false, 'message' => 'Error archiving files: ' . $e->getMessage() ], 500);
            }

            return redirect()->route('accounting.index')->with('error', 'Error archiving files: ' . $e->getMessage());
        }
    }

    // View archived payment types
    public function archivedPaymentTypes()
    {
        $archivedPaymentTypes = AccPaymentType::where('is_archived', true)
            ->orderBy('archived_at', 'desc')
            ->get();
        
        return view('accounting.archived-payment-types', compact('archivedPaymentTypes'));
    }

    // Restore payment type from archive
// Restore payment type from archive
public function restorePaymentType(Request $request, $id)
{
    try {
        DB::beginTransaction();
        
        $paymentType = AccPaymentType::findOrFail($id);
        
        // Check if it's actually archived
        if (!$paymentType->is_archived) {
            return redirect()->route('accounting.paymentTypes.archived')
                ->with('error', 'This payment type is not archived.');
        }
        
        // Restore from archive
        $paymentType->update([
            'is_archived' => false,
            'archived_at' => null,
        ]);
        
        // Also restore all payments of this type (only if their files are not archived)
        AccPayment::where('payment_key', $paymentType->payment_key)
            ->whereHas('student.uploadedFile', function($query) {
                $query->where('is_archived', false);
            })
            ->update([
                'is_archived' => false,
                'archived_at' => null,
            ]);
        
        DB::commit();
        
        return redirect()->route('accounting.paymentTypes.archived')
            ->with('success', 'Payment type restored successfully!');
            
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->route('accounting.paymentTypes.archived')
            ->with('error', 'Error restoring payment type: ' . $e->getMessage());
    }
}


// View archived files
public function archivedFiles()
{
    try {
        $archivedFiles = AccUploadedFile::where('is_archived', true)
            ->orderBy('archived_at', 'desc')
            ->get();
        
        return view('accounting.archived-files', compact('archivedFiles'));
        
    } catch (\Exception $e) {
        return redirect()->route('accounting.index')
            ->with('error', 'Error loading archived files: ' . $e->getMessage());
    }
}
// Restore archived file
public function restoreFile(Request $request, $id)
{
    try {
        DB::beginTransaction();
        
        $file = AccUploadedFile::findOrFail($id);
        
        // Restore from archive
        $file->update([
            'is_archived' => false,
            'archived_at' => null,
        ]);
        
        // Also restore all students from this file
        AccStudent::where('uploaded_file_id', $file->id)
            ->update([
                'is_archived' => false,
                'archived_at' => null,
            ]);
        
        // Also restore all payments from this file
        AccPayment::where('uploaded_file_id', $file->id)
            ->update([
                'is_archived' => false,
                'archived_at' => null,
            ]);
        
        DB::commit();
        
        return redirect()->route('accounting.files.archived')
            ->with('success', 'File "' . $file->original_name . '" and all related data restored successfully!');
            
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->route('accounting.files.archived')
            ->with('error', 'Error restoring file: ' . $e->getMessage());
    }
}

    // Download PDF of uploaded file
    public function downloadFilePdf($id)
    {
        try {
            $file = AccUploadedFile::with(['students', 'payments.student'])->findOrFail($id);

            $pdf = Pdf::loadView('accounting.file-pdf', compact('file'))->setPaper('a4', 'landscape');
            $filename = preg_replace('/[^A-Za-z0-9_\\-]/', '_', pathinfo($file->original_name, PATHINFO_FILENAME)) . '.pdf';
            return $pdf->download($filename);
        } catch (\Exception $e) {
            return redirect()->route('accounting.files.archived')->with('error', 'Error generating PDF: ' . $e->getMessage());
        }
    }

public function caregivingElderly(Request $request)
{
    $hr = auth()->guard('hr')->user();
    if (!$hr || !$hr->isAccounting()) {
        return redirect()->route('home')->with('error', 'Accounting access is restricted.');
    }
    
    // Filter specifically for CAREGIVING NC II - ELDERLY
    $mainCourse = 'CAREGIVING NC II – ELDERLY';

    // get child courses (if any) that have parent_course set to the mainCourse
    $subCourses = Course::where('parent_course', $mainCourse)->pluck('name');

    // Only include uploaded-file course names that specifically reference ELDERLY (avoid pulling in unrelated caregiving/healthcare strings)
    $fileCourses = AccUploadedFile::where('is_archived', false)
        ->whereNotNull('course')
        ->where(function($q) {
            $q->where('course', 'like', '%ELDERLY%')
              ->orWhere('course', 'like', '%CAREGIVING NC II - ELDERLY%')
              ->orWhere('course', 'like', '%CAREGIVING NC II – ELDERLY%');
        })
        ->pluck('course')
        ->filter()
        ->map(function($c){
            return strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $c))));
        })
        ->unique()
        ->values();

    $subCoursesNormalized = collect($subCourses)->map(function($c){
        return strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $c))));
    })->unique()->values();

    $mainCourseNormalized = strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $mainCourse))));

    $courses = $subCoursesNormalized->merge($fileCourses)->push($mainCourseNormalized)->unique()->sort()->values();

    // Correction mapping for common typos/variants (e.g., CARE GIVNG -> CAREGIVING)
    $corrections = [
        'CARE GIVNG' => 'CAREGIVING',
        'CAREGIVNG' => 'CAREGIVING',
    ];

    $courses = $courses->map(function($c) use ($corrections) {
        foreach ($corrections as $bad => $good) {
            $c = str_replace($bad, $good, $c);
        }
        return $c;
    })->unique()->sort()->values();

    $query = AccStudent::where('is_archived', false)
    ->whereHas('uploadedFile', function ($q) use ($mainCourse, $subCourses) {
        $q->where(function ($sub) use ($mainCourse, $subCourses) {
            // match common textual variants
            $sub->where('course', 'like', '%CAREGIVING NC II - ELDERLY%')
                ->orWhere('course', 'like', '%CAREGIVING NC II – ELDERLY%')
                ->orWhere('course', 'like', '%CAREGIVING NC II ELDERLY%')
                ;

            if ($subCourses->isNotEmpty()) {
                $sub->orWhereIn('course', $subCourses->toArray());
            }
        });
    })
    ->with([
        'payments' => function ($query) {
            $query->where('is_archived', false)
                ->orderBy('payment_date', 'asc');
        },
        'uploadedFile'
    ]);
    
    // Get all batches for this course
    $batches = $query->clone()
        ->select('batch')
        ->distinct()
        ->orderBy('batch')
        ->pluck('batch');
    
    // Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('student_code', 'like', "%{$search}%")
              ->orWhere('vc_info', 'like', "%{$search}%")
              ->orWhereHas('payments', function($q2) use ($search) {
                  $q2->where('or_number', 'like', "%{$search}%")
                     ->where('is_archived', false);
              });
        });
    }
    
    // Batch filter
    if ($request->filled('batch') && $request->batch !== 'all') {
        $query->where('batch', $request->batch);
    }
    // NEW: Payment Date filter
    if ($request->filled('payment_date')) {
        $query->whereHas('payments', function($q) use ($request) {
            $q->whereDate('payment_date', $request->payment_date)
              ->where('is_archived', false);
        });
    }

    // Course filter (normalize dashes to avoid hyphen/en-dash mismatches)
    if ($request->filled('course') && $request->course !== 'all') {
        $selectedCourse = $request->course;
        // Replace en-dash/em-dash with normal hyphen in the selected value for matching
        $normalizedSelected = strtoupper(str_replace(["–", "—"], "-", $selectedCourse));

        $query->whereHas('uploadedFile', function($q) use ($normalizedSelected) {
            // Normalize stored course text by replacing en-dash/em-dash with hyphen, then do case-insensitive match
            $q->whereRaw("REPLACE(REPLACE(UPPER(course), '–', '-'), '—', '-') LIKE ?", ['%'.$normalizedSelected.'%']);
        });
    }
    
    $students = $query->orderBy('batch')
        ->orderBy('name')
        ->paginate(10);
    
    // Create custom payment types structure for caregiving
    $caregivingPaymentTypes = collect([
        (object)[
            'payment_key' => 'downpayment',
            'label' => 'Downpayment',
            'is_misc_fee' => false,
            'is_custom' => false,
            'due_date' => null,
            'max_payments' => 1
        ],
        (object)[
            'payment_key' => 'misc_fee',
            'label' => 'Miscellaneous Fee',
            'is_misc_fee' => true,
            'is_custom' => false,
            'due_date' => 'AS APPLICABLE',
            'max_payments' => 1
        ],
        (object)[
            'payment_key' => '1st_month',
            'label' => '1st Month',
            'is_misc_fee' => false,
            'is_custom' => true,
            'due_date' => null,
            'max_payments' => 4
        ],
        (object)[
            'payment_key' => '2nd_month',
            'label' => '2nd Month',
            'is_misc_fee' => false,
            'is_custom' => true,
            'due_date' => null,
            'max_payments' => 4
        ],
        (object)[
            'payment_key' => '3rd_month',
            'label' => '3rd Month',
            'is_misc_fee' => false,
            'is_custom' => true,
            'due_date' => null,
            'max_payments' => 4
        ]
    ]);
    
    return view('accounting.caregiving-elderly', compact(
        'students',
        'batches',
        'caregivingPaymentTypes',
        'courses'
    ));
}

public function caregivingStudentDetails($id)
{
    try {
        $student = AccStudent::where('is_archived', false)
            ->with(['payments' => function($query) {
                $query->where('is_archived', false)
                      ->orderBy('payment_date', 'asc');
            }, 'uploadedFile'])
            ->findOrFail($id);
        
        // Check if student is from caregiving course (allow child-course names)
        $mainCourse = 'CAREGIVING NC II – ELDERLY';
        $uploadedCourse = $student->uploadedFile->course ?? '';
        $isCaregiving = str_contains(strtoupper($uploadedCourse), 'CAREGIVING NC II - ELDERLY')
            || str_contains(strtoupper($uploadedCourse), 'CAREGIVING NC II – ELDERLY')
            || Course::where('parent_course', $mainCourse)->where('name', $uploadedCourse)->exists();

        if (!$isCaregiving) {
            return response()->json([
                'success' => false,
                'message' => 'Student is not from CAREGIVING NC II - ELDERLY course'
            ]);
        }
        
        // Create custom payment types structure for caregiving
        $caregivingPaymentTypes = collect([
            (object)[
                'payment_key' => 'downpayment',
                'label' => 'Downpayment',
                'is_misc_fee' => false,
                'is_custom' => false,
                'due_date' => null,
                'max_payments' => 1
            ],
            (object)[
                'payment_key' => 'misc_fee',
                'label' => 'Miscellaneous Fee',
                'is_misc_fee' => true,
                'is_custom' => false,
                'due_date' => 'AS APPLICABLE',
                'max_payments' => 1
            ],
            (object)[
                'payment_key' => '1st_month',
                'label' => '1st Month',
                'is_misc_fee' => false,
                'is_custom' => true,
                'due_date' => null,
                'max_payments' => 4
            ],
            (object)[
                'payment_key' => '2nd_month',
                'label' => '2nd Month',
                'is_misc_fee' => false,
                'is_custom' => true,
                'due_date' => null,
                'max_payments' => 4
            ],
            (object)[
                'payment_key' => '3rd_month',
                'label' => '3rd Month',
                'is_misc_fee' => false,
                'is_custom' => true,
                'due_date' => null,
                'max_payments' => 4
            ]
        ]);
        
        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');
        
        // Calculate totals
        $regularTotal = $student->payments->where('is_misc_fee', false)->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $regularTotal + $miscTotal;
        
        $html = view('accounting.caregiving-student-details', compact(
            'student',
            'caregivingPaymentTypes',
            'paymentsByType',
            'regularTotal',
            'miscTotal',
            'totalPaid'
        ))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'batch' => $student->batch,
                'vc_info' => $student->vc_info
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
private function processHealthCarePayments($student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues = [])
{
    $createPayment = function($key, $amountCol, $orCol, $dateCol, $label, $isMisc = false) use (
        $student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues
    ) {
        if (!isset($row[$amountCol]) || !$this->isValidAmount($row[$amountCol])) {
            return;
        }

        $amount = $this->parseAmount($row[$amountCol]);
        $orNumber = $this->parseOrNumber($row[$orCol] ?? null);
        $paymentDate = $this->parseDate($row[$dateCol] ?? null);

        // Prevent duplicates
        $exists = AccPayment::where('student_id', $student->id)
            ->where('payment_key', $key)
            ->where('amount', $amount)
            ->where('or_number', $orNumber)
            ->where('uploaded_file_id', $uploadedFile->id)
            ->when($paymentDate, fn($q) => $q->whereDate('payment_date', $paymentDate))
            ->exists();

        if (!$exists) {
            AccPayment::create([
                'student_id' => $student->id,
                'payment_type' => $label,
                'payment_key' => $key,
                'amount' => $amount,
                'or_number' => $orNumber,
                'payment_date' => $paymentDate,
                'due_date' => $isMisc ? 'AS APPLICABLE' : ($filePaymentDues[$key] ?? null),
                'is_misc_fee' => $isMisc,
                'uploaded_file_id' => $uploadedFile->id
            ]);
            $paymentCount++;
            $totalAmount += $amount;
        }
    };

    // Check if this is a misc fee row (has "VC" or other indicators in column B)
    $isMiscRow = !empty($row[1]) && (str_contains(strtoupper($row[1] ?? ''), 'VC') || 
                                     str_contains(strtoupper($row[1] ?? ''), 'MISC') ||
                                     empty($row[0])); // If column A is empty but column B has text
    
    if ($isMiscRow) {
        // Process misc fee from columns C, D, E (same as downpayment columns)
        if (isset($row[2]) && $this->isValidAmount($row[2])) {
            $amount = $this->parseAmount($row[2]);
            // Accept any amount for HEALTH CARE SERVICES misc fees
            $createPayment('misc_fee', 2, 3, 4, 'Miscellaneous Fee', true);
        }
        return; // Don't process regular payments for misc row
    }

    // Regular student row - process downpayment and monthly payments
    // Downpayment
    if (isset($row[2]) && $this->isValidAmount($row[2])) {
        $createPayment('downpayment', 2, 3, 4, 'Downpayment', false);
    }

    // Monthly payments 1st to 9th
    $createPayment('1st', 5, 6, 7, '1st Payment');
    $createPayment('2nd', 8, 9, 10, '2nd Payment');
    $createPayment('3rd', 11, 12, 13, '3rd Payment');
    $createPayment('4th', 14, 15, 16, '4th Payment');
    $createPayment('5th', 17, 18, 19, '5th Payment');
    $createPayment('6th', 20, 21, 22, '6th Payment');
    $createPayment('7th', 23, 24, 25, '7th Payment');
    $createPayment('8th', 26, 27, 28, '8th Payment');
    $createPayment('9th', 29, 30, 31, '9th Payment');
}

public function caregivingNC2(Request $request)
{
    $hr = auth()->guard('hr')->user();
    if (!$hr || !$hr->isAccounting()) {
        return redirect()->route('home')->with('error', 'Accounting access is restricted.');
    }
    
    // Filter specifically for CARE GIVING NC II (all variations) and include child courses
    $mainCourse = 'CARE GIVING NC II';
    $subCourses = \App\Models\Course::where('parent_course', $mainCourse)->pluck('name')->all();

    // Also include any uploaded-file course names that mention caregiving (exclude ELDERLY/HEALTH CARE variants)
    $fileCourses = AccUploadedFile::where('is_archived', false)
        ->whereNotNull('course')
        ->where(function($q) {
            $q->where('course', 'like', '%CAREGIVING%')
              ->orWhere('course', 'like', '%CARE GIVING%');
        })
        ->where('course', 'not like', '%ELDERLY%')
        ->where('course', 'not like', '%HEALTH CARE%')
        ->pluck('course')
        ->filter()
        ->map(function($c){
            // Normalize: trim, collapse spaces, replace en/em-dashes with hyphen, upper-case
            return strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $c))));
        })
        ->unique()
        ->values();

    // Normalize sub-courses and main course similarly so we dedupe correctly
    $subCoursesNormalized = collect($subCourses)->map(function($c){
        return strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $c))));
    })->unique()->values();

    $mainCourseNormalized = strtoupper(str_replace(["–","—"], "-", trim(preg_replace('/\s+/', ' ', $mainCourse))));

    $courses = $subCoursesNormalized->merge($fileCourses)->push($mainCourseNormalized)->unique()->sort()->values();

    // Correction mapping for common typos/variants (e.g., CARE GIVNG -> CAREGIVING)
    $corrections = [
        'CARE GIVNG' => 'CAREGIVING',
        'CAREGIVNG' => 'CAREGIVING',
    ];

    $courses = $courses->map(function($c) use ($corrections) {
        foreach ($corrections as $bad => $good) {
            $c = str_replace($bad, $good, $c);
        }
        return $c;
    })->unique()->sort()->values();

    $query = AccStudent::where('is_archived', false)
        ->whereHas('uploadedFile', function($q) use ($subCourses, $mainCourse) {
            $q->where(function($subQuery) use ($subCourses, $mainCourse) {
                $subQuery->where('course', 'like', '%CARE GIVING NC II%')  // With space
                        ->orWhere('course', 'like', '%CAREGIVING NC II%')   // Without space
                        ->orWhere('course', 'like', '%CARE GIVING%');       // Partial match

                // Include any sub-courses that are connected to CARE GIVING NC II
                if (!empty($subCourses)) {
                    foreach ($subCourses as $sc) {
                        $subQuery->orWhere('course', 'like', "%{$sc}%");
                    }
                }
            })
            ->where('course', 'not like', '%ELDERLY%')      // Exclude ELDERLY
            ->where('course', 'not like', '%HEALTH CARE%'); // Exclude HEALTH CARE
        })
        ->with(['payments' => function($query) {
            $query->where('is_archived', false)
                  ->orderBy('payment_date', 'asc');
        }, 'uploadedFile']);
    
    // Get all batches for this course
    $batches = $query->clone()
        ->select('batch')
        ->distinct()
        ->orderBy('batch')
        ->pluck('batch');
    
    // Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('student_code', 'like', "%{$search}%")
              ->orWhere('vc_info', 'like', "%{$search}%")
              ->orWhereHas('payments', function($q2) use ($search) {
                  $q2->where('or_number', 'like', "%{$search}%")
                     ->where('is_archived', false);
              });
        });
    }
    
    // Batch filter
    if ($request->filled('batch') && $request->batch !== 'all') {
        $query->where('batch', $request->batch);
    }
    
    // Payment Date filter
    if ($request->filled('payment_date')) {
        $query->whereHas('payments', function($q) use ($request) {
            $q->whereDate('payment_date', $request->payment_date)
              ->where('is_archived', false);
        });
    }

    // Course filter (normalize dashes and do case-insensitive match, handle CARE GIVING vs CAREGIVING)
    if ($request->filled('course') && $request->course !== 'all') {
        $selectedCourse = $request->course;
        // normalize spaces and dashes then uppercase
        $normalizedSelected = strtoupper(str_replace(["–", "—"], "-", trim(preg_replace('/\s+/', ' ', $selectedCourse))));
        // alternate normalization to collapse 'CARE GIVING' -> 'CAREGIVING'
        $normalizedSelectedAlt = str_replace('CARE GIVING', 'CAREGIVING', $normalizedSelected);

        $query->whereHas('uploadedFile', function($q) use ($normalizedSelected, $normalizedSelectedAlt) {
            $q->whereRaw("(REPLACE(REPLACE(UPPER(course), '–', '-'), '—', '-') LIKE ? OR REPLACE(REPLACE(UPPER(course), '–', '-'), '—', '-') LIKE ?)", ['%'.$normalizedSelected.'%','%'.$normalizedSelectedAlt.'%'])
              ->where('course', 'not like', '%ELDERLY%')
              ->where('course', 'not like', '%HEALTH CARE%');
        });
    }
    
    $students = $query->orderBy('batch')
        ->orderBy('name')
        ->paginate(10);
    
    // Create payment types structure for CARE GIVING NC II
    $caregivingNC2PaymentTypes = collect([
        (object)[
            'payment_key' => 'downpayment',
            'label' => 'Downpayment',
            'is_misc_fee' => false,
            'is_custom' => false,
            'due_date' => null,
            'max_payments' => 1
        ],
        (object)[
            'payment_key' => 'misc_fee',
            'label' => 'Miscellaneous Fee',
            'is_misc_fee' => true,
            'is_custom' => false,
            'due_date' => 'AS APPLICABLE',
            'max_payments' => 1
        ]
    ]);
    
    // Add 1st to 6th payments
    for ($i = 1; $i <= 6; $i++) {
        $suffix = $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'));
        $caregivingNC2PaymentTypes->push((object)[
            'payment_key' => $i . $suffix,
            'label' => $i . $suffix . ' Payment',
            'is_misc_fee' => false,
            'is_custom' => false,
            'due_date' => null,
            'max_payments' => 1
        ]);
    }
    
    return view('accounting.caregiving-nc2', compact(
        'students',
        'batches',
        'caregivingNC2PaymentTypes',
        'courses'
    ));
}

public function caregivingNC2StudentDetails($id)
{
    try {
        $student = AccStudent::where('is_archived', false)
            ->with(['payments' => function($query) {
                $query->where('is_archived', false)
                      ->orderBy('payment_date', 'asc');
            }, 'uploadedFile'])
            ->findOrFail($id);
        
        // Check if student is from CARE GIVING NC II course (any variation, not ELDERLY)
        $mainCourse = 'CARE GIVING NC II';
        $course = strtoupper($student->uploadedFile->course ?? '');

        // Include any sub-courses that are connected to CARE GIVING NC II
        $subCourses = \App\Models\Course::where('parent_course', $mainCourse)->pluck('name')->map(fn($n) => strtoupper($n))->all();
        $matchesSubCourse = false;
        foreach ($subCourses as $sc) {
            if ($sc && str_contains($course, strtoupper($sc))) { $matchesSubCourse = true; break; }
        }

        $isCaregivingNC2 = (str_contains($course, 'CARE GIVING NC II') || 
                          str_contains($course, 'CAREGIVING NC II') ||
                          str_contains($course, 'CARE GIVING') ||
                          $matchesSubCourse) &&
                          !str_contains($course, 'ELDERLY') && 
                          !str_contains($course, 'HEALTH CARE');
        
        if (!$isCaregivingNC2) {
            return response()->json([
                'success' => false,
                'message' => 'Student is not from CARE GIVING NC II course. Course found: ' . ($student->uploadedFile->course ?? 'None')
            ]);
        }
        
        // Create payment types structure for CARE GIVING NC II
        $caregivingNC2PaymentTypes = collect([
            (object)[
                'payment_key' => 'downpayment',
                'label' => 'Downpayment',
                'is_misc_fee' => false,
                'is_custom' => false,
                'due_date' => null,
                'max_payments' => 1
            ],
            (object)[
                'payment_key' => 'misc_fee',
                'label' => 'Miscellaneous Fee',
                'is_misc_fee' => true,
                'is_custom' => false,
                'due_date' => 'AS APPLICABLE',
                'max_payments' => 1
            ]
        ]);
        
        // Add 1st to 6th payments
        for ($i = 1; $i <= 6; $i++) {
            $suffix = $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'));
            $caregivingNC2PaymentTypes->push((object)[
                'payment_key' => $i . $suffix,
                'label' => $i . $suffix . ' Payment',
                'is_misc_fee' => false,
                'is_custom' => false,
                'due_date' => null,
                'max_payments' => 1
            ]);
        }
        
        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');
        
        // Calculate totals
        $regularTotal = $student->payments->where('is_misc_fee', false)->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $regularTotal + $miscTotal;
        
        $html = view('accounting.caregiving-nc2-student-details', compact(
            'student',
            'caregivingNC2PaymentTypes',
            'paymentsByType',
            'regularTotal',
            'miscTotal',
            'totalPaid'
        ))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'batch' => $student->batch,
                'vc_info' => $student->vc_info
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

public function generateCaregivingNC2PDF($id)
{
    try {
        $student = AccStudent::with(['payments', 'uploadedFile'])->findOrFail($id);

        // Create CARE GIVING NC II payment types list
        $paymentTypes = collect([
            (object)['payment_key' => 'downpayment', 'label' => 'Downpayment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => '1st', 'label' => '1st Payment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => '2nd', 'label' => '2nd Payment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => '3rd', 'label' => '3rd Payment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => '4th', 'label' => '4th Payment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => '5th', 'label' => '5th Payment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => '6th', 'label' => '6th Payment', 'is_misc_fee' => false, 'is_custom' => false, 'due_date' => null],
            (object)['payment_key' => 'misc_fee', 'label' => 'Miscellaneous Fee', 'is_misc_fee' => true, 'is_custom' => false, 'due_date' => 'AS APPLICABLE'],
        ]);

        // Group payments by type
        $paymentsByType = $student->payments->groupBy('payment_key');

        // Totals
        $regularTotal = $student->payments->where('is_misc_fee', false)->sum('amount');
        $miscTotal = $student->payments->where('is_misc_fee', true)->sum('amount');
        $totalPaid = $regularTotal + $miscTotal;

        $data = [
            'student' => $student,
            'paymentTypes' => $paymentTypes,
            'paymentsByType' => $paymentsByType,
            'regularTotal' => $regularTotal,
            'miscTotal' => $miscTotal,
            'totalPaid' => $totalPaid,
            'generatedDate' => now()->format('F d, Y h:i A'),
        ];

        $pdf = Pdf::loadView('accounting.pdf.student-report', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download("caregiving-nc2-student-{$student->student_number}.pdf");

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate CARE GIVING NC II PDF: ' . $e->getMessage()
        ], 500);
    }
}
private function processCaregivingNC2Payments($student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues = [])
{
    $createPayment = function($key, $amountCol, $orCol, $dateCol, $label, $isMisc = false) use (
        $student, $row, $uploadedFile, &$paymentCount, &$totalAmount, $filePaymentDues
    ) {
        if (!isset($row[$amountCol]) || !$this->isValidAmount($row[$amountCol])) {
            return;
        }

        $amount = $this->parseAmount($row[$amountCol]);
        $orNumber = $this->parseOrNumber($row[$orCol] ?? null);
        $paymentDate = $this->parseDate($row[$dateCol] ?? null);

        // Prevent duplicates
        $exists = AccPayment::where('student_id', $student->id)
            ->where('payment_key', $key)
            ->where('amount', $amount)
            ->where('or_number', $orNumber)
            ->where('uploaded_file_id', $uploadedFile->id)
            ->when($paymentDate, fn($q) => $q->whereDate('payment_date', $paymentDate))
            ->exists();

        if (!$exists) {
            AccPayment::create([
                'student_id' => $student->id,
                'payment_type' => $label,
                'payment_key' => $key,
                'amount' => $amount,
                'or_number' => $orNumber,
                'payment_date' => $paymentDate,
                'due_date' => $isMisc ? 'AS APPLICABLE' : ($filePaymentDues[$key] ?? null),
                'is_misc_fee' => $isMisc,
                'uploaded_file_id' => $uploadedFile->id
            ]);
            $paymentCount++;
            $totalAmount += $amount;
        }
    };

    // Check if this is a misc fee row (has "VC" or other indicators in column B)
    $isMiscRow = !empty($row[1]) && (str_contains(strtoupper($row[1] ?? ''), 'VC') || 
                                     str_contains(strtoupper($row[1] ?? ''), 'MISC') ||
                                     empty($row[0])); // If column A is empty but column B has text
    
    if ($isMiscRow) {
        // Process misc fee from columns C, D, E (same as downpayment columns)
        if (isset($row[2]) && $this->isValidAmount($row[2])) {
            $amount = $this->parseAmount($row[2]);
            // Accept any amount for CARE GIVING NC II misc fees
            $createPayment('misc_fee', 2, 3, 4, 'Miscellaneous Fee', true);
        }
        return; // Don't process regular payments for misc row
    }

    // Regular student row - process downpayment and monthly payments
    // Downpayment
    if (isset($row[2]) && $this->isValidAmount($row[2])) {
        $createPayment('downpayment', 2, 3, 4, 'Downpayment', false);
    }

    // Monthly payments 1st to 6th
    $createPayment('1st', 5, 6, 7, '1st Payment');
    $createPayment('2nd', 8, 9, 10, '2nd Payment');
    $createPayment('3rd', 11, 12, 13, '3rd Payment');
    $createPayment('4th', 14, 15, 16, '4th Payment');
    $createPayment('5th', 17, 18, 19, '5th Payment');
    $createPayment('6th', 20, 21, 22, '6th Payment');
}
//new
// Add custom payment for student
public function addCustomPayment(Request $request, $id)
{
    try {
        $student = AccStudent::where('is_archived', false)->findOrFail($id);
        
        $request->validate([
            'payment_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'or_number' => 'nullable|string',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        
        // Check if this is a custom payment
        $isCustom = $request->has('is_custom') && $request->is_custom === 'true';
        
        $payment = AccPayment::create([
            'student_id' => $student->id,
            'payment_type' => $request->payment_type,
            'payment_key' => 'custom_' . strtolower(str_replace(' ', '_', $request->payment_type)),
            'amount' => $request->amount,
            'or_number' => $request->or_number,
            'payment_date' => $request->payment_date,
            'due_date' => 'CUSTOM',
            'is_misc_fee' => false,
            'is_custom' => $isCustom,
            'notes' => $request->notes,
            'uploaded_file_id' => $student->uploaded_file_id,
        ]);
        
        // Update uploaded file statistics
        $this->updateFileStatistics($student->uploaded_file_id);
        
        return response()->json([
            'success' => true,
            'message' => 'Custom payment added successfully!',
            'payment' => $payment
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error adding custom payment: ' . $e->getMessage()
        ]);
    }
}
}