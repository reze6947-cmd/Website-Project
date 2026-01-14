<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccStudent;
use App\Models\AccInstallment;
use App\Models\AccPayment;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PaymentTrackerController extends Controller {
    public function index() {
        $students = AccStudent::with('payments.installment')->paginate(15);
        $installments = AccInstallment::orderBy('order')->get();
        
        // Get batches with student counts
        $batches = AccStudent::select('batch')
            ->selectRaw('COUNT(*) as student_count')
            ->groupBy('batch')
            ->orderBy('batch')
            ->get();
        
        // Calculate summary
        $allStudents = AccStudent::with('payments.installment')->get();
        $summary = [
            'total_files' => \App\Models\AccUploadedFile::count(),
            'total_students' => $allStudents->count(),
            'total_payments' => $allStudents->sum(function($s) {
                return $s->payments->where('installment.is_misc_fee', false)->sum('amount');
            }),
            'total_records' => $allStudents->sum(function($s) {
                return $s->payments->count();
            }),
            'total_misc_fees' => $allStudents->sum(function($s) {
                return $s->payments->where('installment.is_misc_fee', true)->sum('amount');
            }),
        ];

        return view('payment-tracker', compact('students', 'installments', 'batches', 'summary'));
    }

    public function upload(Request $request) {
        $request->validate(['files' => 'required|array', 'files.*' => 'file|mimes:xlsx,xls']);

        foreach ($request->file('files') as $file) {
            $filename = $file->getClientOriginalName();
            $batch = trim(str_replace(['batch ', '.xlsx'], '', strtolower($filename))); // e.g., "518"

            $spreadsheet = IOFactory::load($file->path());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            $currentStudent = null;
            $installmentKeys = ['downpayment', 'first_payment', 'second_payment', 'third_payment', 'fourth_payment', 'fifth_payment', 'sixth_payment']; // Add more if needed

            foreach ($rows as $rowIndex => $row) {
                if ($rowIndex < 5) continue; // Skip headers

                if (!empty($row['A'])) { // New student row
                    $number = (int) $row['B'] ?? null; // NOS.
                    $name = trim($row['B'] ?? '');

                    if (empty($name)) continue;

                    $student = AccStudent::firstOrCreate([
                        'batch' => $batch,
                        'number' => $number,
                        'name' => $name,
                    ]);

                    $currentStudent = $student;

                    // Parse payments from student row
                    $this->parsePayments($sheet, $rowIndex, $student, $installmentKeys);
                } elseif ($currentStudent && !empty($row['B'])) { // VC row
                    $vc = trim($row['B']);
                    $currentStudent->vc_info = $vc;
                    $currentStudent->save();

                    // Parse payments from VC row
                    $this->parsePayments($sheet, $rowIndex, $currentStudent, $installmentKeys);
                }
            }
        }

        return redirect()->back()->with('success', 'Files uploaded and data appended successfully!');
    }

    private function parsePayments($sheet, $rowIndex, $student, $installmentKeys) {
        $col = 'C';
        foreach ($installmentKeys as $index => $key) {
            $amountCell = $col . $rowIndex;
            $orCell = chr(ord($col) + 1) . $rowIndex;
            $dateCell = chr(ord($col) + 2) . $rowIndex;

            $amount = (float) $sheet->getCell($amountCell)->getValue();
            if ($amount <= 0) {
                $col = chr(ord($col) + 3);
                continue;
            }

            $orNumber = trim($sheet->getCell($orCell)->getValue());
            $dateValue = trim($sheet->getCell($dateCell)->getValue());
            $paymentDate = $dateValue ? date('Y-m-d', strtotime($dateValue)) : null;

            $installment = AccInstallment::where('key', $key)->first();
            if ($installment) {
                AccPayment::updateOrCreate([
                    'student_id' => $student->id,
                    'installment_id' => $installment->id,
                    'or_number' => $orNumber,
                    'payment_date' => $paymentDate,
                ], [
                    'amount' => $amount,
                ]);
            }

            $col = chr(ord($col) + 3);
        }
    }

    public function show($id) {
        $student = AccStudent::with('payments.installment')->findOrFail($id);
        return response()->json($student);
    }

    public function storePayment(Request $request) {
        $request->validate([
            'student_id' => 'required|exists:acc_students,id',
            'installment_key' => 'required|exists:acc_installments,key',
            'amount' => 'required|numeric|min:0',
            'or_number' => 'nullable|string',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $installment = AccInstallment::where('key', $request->installment_key)->first();

        AccPayment::updateOrCreate([
            'student_id' => $request->student_id,
            'installment_id' => $installment->id,
            'or_number' => $request->or_number,
            'payment_date' => $request->payment_date,
        ], [
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        return response()->json(['success' => true]);
    }

    public function addInstallment(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'due_date' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $nextOrder = AccInstallment::max('order') + 1;
        $nextKey = 'extra_' . (AccInstallment::where('is_custom', true)->count() + 1);

        $installment = AccInstallment::create([
            'key' => $nextKey,
            'name' => $request->name,
            'due_date' => $request->due_date,
            'description' => $request->description,
            'is_custom' => true,
            'order' => $nextOrder,
        ]);

        return response()->json($installment);
    }

    public function clearData() {
        AccPayment::truncate();
        AccStudent::truncate();
        // Keep installments, or reset if needed
        return response()->json(['success' => true]);
    }
}