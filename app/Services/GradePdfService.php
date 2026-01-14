<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class GradePdfService
{
    /**
     * Generate and return a PDF download response for a student's grades.
     *
     * @param Student $student
     * @param string|null $subjectFilter
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function download(Student $student, ?string $subjectFilter = null)
    {
        \Log::info('GradePdfService: start', ['student_id' => $student->id, 'student_no' => $student->student_no ?? null]);

        // Prepare data for the view
        $data = $this->prepareGradeData($student);

        // Allow a subject filter (optional)
        if ($subjectFilter) {
            $data['subjectFilter'] = $subjectFilter;
        }

        // Make sure session is saved to avoid locking issues while rendering PDF
        session()->save();
        \Log::info('GradePdfService: session saved');

        // Render view to HTML first to separate blade rendering from DomPDF
        try {
            $html = view('registrar.student_grades_pdf', $data)->render();
            \Log::info('GradePdfService: view rendered', ['length' => strlen($html)]);
        } catch (\Throwable $e) {
            \Log::error('GradePdfService: view render failed: ' . $e->getMessage());
            throw $e;
        }

        $filename = $this->makeFileName($student);

        try {
            // Prevent long-running timeouts and ensure memory is available for PDF generation
            @set_time_limit(60);
            @ini_set('memory_limit', '256M');

            $pdf = Pdf::loadHTML($html);
            \Log::info('GradePdfService: PDF loaded');

            return $pdf->download($filename);
        } catch (\Throwable $e) {
            \Log::error('GradePdfService: PDF generation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Prepare the structured data used by the PDF view
     *
     * @param Student $student
     * @return array
     */
    protected function prepareGradeData(Student $student): array
    {
        // Define competency groups (use seeded full codes; include legacy codes for compatibility)
        $basicCodes = ['500311105','500311106','500311107','500311108','50031105','50031106','50031107','50031108'];
        $commonCodes = ['HCS323201','HCS323202','HCS323203','HCS323204'];
        $coreCodes = ['HCS323314','HCS323315','HCS323316','HCS323317','HCS323318','HCS323319','HCS32314','HCS32315','HCS32316','HCS32317','HCS32318'];

        $batchSubjects = $student->batch ? $student->batch->subjects()->where('archived', false)->get() : collect();

        if ($batchSubjects->isNotEmpty()) {
            $basic = $batchSubjects->whereIn('unit_code', $basicCodes)->values();
            $common = $batchSubjects->whereIn('unit_code', $commonCodes)->values();
            $core = $batchSubjects->whereIn('unit_code', $coreCodes)->values();
            $other = $batchSubjects->whereNotIn('unit_code', array_merge($basicCodes, $commonCodes, $coreCodes))->values();
        } else {
            $basic = Subject::whereIn('unit_code', $basicCodes)->where('archived', false)->orderBy('unit_code')->get();
            $common = Subject::whereIn('unit_code', $commonCodes)->where('archived', false)->orderBy('unit_code')->get();
            $core = Subject::whereIn('unit_code', $coreCodes)->where('archived', false)->orderBy('unit_code')->get();
            $other = Subject::whereNotIn('unit_code', array_merge($basicCodes, $commonCodes, $coreCodes))->where('archived', false)->orderBy('name')->get();
        }

        // Key existing grades by unit_code for compatibility with template
        $existingGrades = [];
        foreach ($student->grades as $grade) {
            if ($grade->subject && $grade->subject->unit_code) {
                $existingGrades[$grade->subject->unit_code] = $grade;
            } elseif ($grade->subject_id) {
                // fallback by id if unit_code missing
                $existingGrades[$grade->subject_id] = $grade;
            }
        }

        return [
            'student' => $student,
            'basic' => $basic,
            'common' => $common,
            'core' => $core,
            'other' => $other,
            'existingGrades' => $existingGrades,
        ];
    }

    /**
     * Make a consistent, safe filename for downloads
     *
     * @param Student $student
     * @return string
     */
    protected function makeFileName(Student $student): string
    {
        $name = $student->name ?? 'student';
        $slug = Str::slug(substr($name, 0, 40));
        $date = now()->format('Ymd');
        $idPart = $student->student_no ? $student->student_no : $student->id;
        return "grades_{$idPart}_{$slug}_{$date}.pdf";
    }
}
