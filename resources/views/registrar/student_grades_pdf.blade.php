<!DOCTYPE html>
<html>
<head>
    <title>{{ $student->program?->name ?? 'Student' }} Competency Checklist for {{ $student->name }}</title>
    <style>
        @page { size: A4 portrait; margin: 20px; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; font-size: 10px; }
        .pdf-header { display:flex; align-items:center; justify-content:center; padding-bottom:8px; margin-bottom:12px; }
        .pdf-header .center h2 img { height:30px; object-fit:contain; vertical-align:middle; margin:0 6px; }
        .pdf-header .left, .pdf-header .right { width: 140px; text-align:center; }
        .pdf-header img { max-height:60px; max-width:100%; }
        .pdf-header .center h2 { margin:0; font-size:18px; font-weight:bold; }
        .pdf-header .center .sub { margin-top:2px; font-size:10px; }
        .pdf-header .center .title-line { margin-top:6px; font-size:14px; font-weight:bold; }
        .sub-address { display: grid; grid-template-columns: 140px 1fr 140px; align-items: center; gap: 10px; margin-top: 8px; }
        .sub-address .left, .sub-address .right { display:flex; align-items:center; justify-content:center; }
        .sub-address img { max-height:36px; max-width:100%; display:block; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; vertical-align: top; font-size: 9px; }
        th { background-color: #e0e0e0; font-weight: bold; }
        .section-header { font-weight: bold; text-align: left; padding: 2px; background-color: #f0f0f0; }
        .footer-note { font-size: 8px; text-align: center; margin-top: 10px; padding: 5px; border: 1px solid #ddd; }
        .signatures { display:flex; justify-content:space-between; margin-top:20px; }
        .signature, .signature-block { text-align:center; }

        .signature-table {
            width: 100%;
            margin-top: 12px;
            border-collapse: collapse;
            border: none;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding-top: 12px;
            border: none !important;
        }
        .sig-name {
            display: inline-block;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
            font-weight: bold;
            font-size: 10px;
            min-width: 220px;
        }
        .sig-title { margin-top: 6px; font-size: 10px; }

        /* Student Info Table - No borders */
        .student-info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }
        .student-info-table td {
            padding: 8px 12px;
            vertical-align: middle;
            border: none;
        }
        .student-info-table .left-col {
            width: 75%;
            text-align: left;
        }
        .student-info-table .right-col {
            width: 25%;
            text-align: right;
        }
        .student-info-table tr td {
            border-bottom: none;
        }

        /* Overall Average row */
        .average-row td {
            font-weight: bold;
            background-color: #f5f5f5;
            text-align: right;
        }
        .average-row td:first-child {
            text-align: left;
        }
    </style>
</head>
<body>
    @php
        $program = $student->program;
        $subjects = $program ? $program->subjects : collect();

        $basic  = $subjects->where('category', 'basic');
        $common = $subjects->where('category', 'common');
        $core   = $subjects->where('category', 'core');
        $other  = $subjects->where('category', 'other');

        $existingGrades = $student->grades->keyBy('subject_id');

        $allNumericGrades = $subjects->pluck('id')->map(fn($id) => $existingGrades[$id]->grade ?? null)
            ->filter()->map(fn($g) => floatval($g));
        $overallAvg = $allNumericGrades->count() > 0 ? round($allNumericGrades->avg(), 2) : null;
    @endphp

    <!-- Logo & Header -->
    @php
        $leftImagePath = null;
        $rightImagePath = null;
        $logoDir = base_path('storage/logo');

        if (is_dir($logoDir)) {
            $leftFile = null;
            $rightFile = null;
            $files = scandir($logoDir);
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') continue;
                $lower = strtolower($file);
                if (str_contains($lower, 'left')) $leftFile = $logoDir . DIRECTORY_SEPARATOR . $file;
                if (str_contains($lower, 'right')) $rightFile = $logoDir . DIRECTORY_SEPARATOR . $file;
            }
            if (!$leftFile && file_exists($logoDir . DIRECTORY_SEPARATOR . 'Left-logo.jpg')) {
                $leftFile = $logoDir . DIRECTORY_SEPARATOR . 'Left-logo.jpg';
            }
            if (!$rightFile && file_exists($logoDir . DIRECTORY_SEPARATOR . 'Right-logo.jpg')) {
                $rightFile = $logoDir . DIRECTORY_SEPARATOR . 'Right-logo.jpg';
            }
            if ($leftFile && file_exists($leftFile)) $leftImagePath = str_replace('\\', '/', $leftFile);
            if ($rightFile && file_exists($rightFile)) $rightImagePath = str_replace('\\', '/', $rightFile);
        }
        if (!$leftImagePath) {
            $fallbackLeft = public_path('images/school_logo_left.png');
            if (file_exists($fallbackLeft)) $leftImagePath = str_replace('\\', '/', $fallbackLeft);
        }
        if (!$rightImagePath) {
            $fallbackRight = public_path('images/school_crest.png');
            if (file_exists($fallbackRight)) $rightImagePath = str_replace('\\', '/', $fallbackRight);
        }
    @endphp

    <div class="pdf-header">
        <div class="center" style="text-align:center; width:100%;">
            <h2 style="margin:0; font-size:18px; font-weight:bold; color:#e31b23; font-style:italic; display:inline-flex; align-items:center; justify-content:center; gap:6px;">
                @if($leftImagePath)
                    <img src="{{ $leftImagePath }}" alt="Left Logo" style="height:36px; align-self:flex-start; margin-top:4px;">
                @endif
                <span>Everbright</span>
                <span>International Academy</span>
                <span>Inc.</span>
                @if($rightImagePath)
                    <img src="{{ $rightImagePath }}" alt="Right Logo" style="height:36px; align-self:flex-start; margin-top:4px;">
                @endif
            </h2>

            <div class="sub-address">
                <div class="left"></div>
                <div style="text-align:center; font-size:10px;">
                    RECZ Bldg. Gen. Tirona Hwy Bgy. Habay II — Bacoor, Cavite
                </div>
                <div class="right"></div>
            </div>

            <div class="title-line" style="text-align:center; margin-top:8px;">
                {{ $program?->name ?? 'N/A' }}
            </div>
        </div>
    </div>

    <!-- Student Info -->
    <table class="student-info-table">
        <tbody>
            <tr>
                <td class="left-col"><strong>Name:</strong> {{ $student->name }}</td>
                <td class="right-col"><strong>Batch:</strong> {{ $student->batch?->name ?? '' }}</td>
            </tr>
            <tr>
                <td class="left-col"><strong>Student No.:</strong> {{ $student->student_no ?? $student->id ?? '' }}</td>
                <td class="right-col"><strong>Class Time:</strong> {{ $student->class_time ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Competencies Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Unit Code</th>
                <th style="width: 50%;">COMPETENCIES</th>
                <th style="width: 10%;">Grades</th>
                <th style="width: 15%;">Remarks</th>
                <th style="width: 15%;">Teachers Initial</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sections = [
                    ['title' => 'BASIC COMPETENCIES',  'items' => $basic],
                    ['title' => 'COMMON COMPETENCIES', 'items' => $common],
                    ['title' => 'CORE COMPETENCIES',   'items' => $core],
                    ['title' => 'OTHER COMPETENCIES',  'items' => $other],
                ];
            @endphp

            @foreach($sections as $section)
                @if($section['items']->isNotEmpty())
                    <tr class="section-header">
                        <td colspan="5">{{ $section['title'] }}</td>
                    </tr>
                    @foreach($section['items'] as $subject)
                        @php $grade = $existingGrades[$subject->id] ?? null; @endphp
                        <tr>
                            <td>{{ $subject->unit_code ?? '-' }}</td>
                            <td>{{ $subject->name }}</td>
                            <td>{{ $grade?->grade ?? '-' }}</td>
                            <td>{{ $grade?->remarks ?? '-' }}</td>
                            <td>
                                @if($grade?->teacher)
                                    {{ strtoupper(substr($grade->teacher->name, 0, 3)) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            @endforeach

            @if($overallAvg !== null)
                <tr class="average-row">
                    <td colspan="2"><strong>Overall Average</strong></td>
                    <td><strong>{{ $overallAvg }}</strong></td>
                    <td colspan="2"></td>
                </tr>
            @endif
        </tbody>
    </table>

    @if($subjects->isEmpty())
        <p style="text-align:center; margin-top:20px; color:#999; font-style:italic;">
            No program assigned to this student.
        </p>
    @endif

    <div class="footer-note">
        <small>This card is personal and non-transferable. Teacher's initials must be affixed on this card. If card is destroyed, lost or misplaced, a duplicate may be issued upon request.</small>
    </div>

    <table class="signature-table">
        <tr>
            <td class="sig-col">
                <div class="sig-name">SHELLIEZ GLAEZER L. SANTOS</div>
                <div class="sig-title">Registrar</div>
            </td>
            <td class="sig-col">
                <div class="sig-name">FRANCAISE G. LACEDA</div>
                <div class="sig-title">School Administrator</div>
            </td>
        </tr>
    </table>
</body>
</html>