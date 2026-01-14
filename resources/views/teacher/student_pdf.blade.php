<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $student->name }} Grades</title>
    <style>
        @page {
            margin: 0.5cm; /* Minimal printable margin - safe for most printers */
            size: A4 portrait;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 11px;
            line-height: 1.3;
            color: #333;
        }
        .container {
            width: 100%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1a5fb4;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #1a5fb4;
            font-weight: bold;
        }
        .header h2 {
            margin: 4px 0;
            font-size: 14px;
            color: #444;
        }
        .header p {
            margin: 3px 0;
            font-size: 11px;
            color: #666;
        }
        .meta-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 5px;
            font-size: 10px;
        }
        .meta-item {
            flex: 1;
            min-width: 160px;
            margin: 2px 0;
        }
        .meta-item strong {
            color: #1a5fb4;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 10.5px;
        }
        th {
            background-color: #1a5fb4;
            color: white;
            padding: 6px 4px;
            text-align: left;
            font-weight: 600;
            font-size: 10.5px;
        }
        td {
            padding: 5px 4px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        .grade {
            font-weight: bold;
            font-size: 12px;
        }
        .graded-by {
            font-size: 8.5px;
            color: #666;
            line-height: 1.1;
        }
        .no-grade {
            color: #999;
            font-style: italic;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #888;
            border-top: 1px solid #eee;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Everbright International Academy Inc.</h1>
            <h2>Student Grade Report</h2>
            @if($program)
                <p><strong>Program:</strong> {{ $program->name }}</p>
            @endif
        </div>

        <div class="meta-info">
            <div class="meta-item"><strong>Student:</strong> {{ $student->name }}</div>
            <div class="meta-item"><strong>Email:</strong> {{ $student->email }}</div>
            <div class="meta-item"><strong>Batch/Class:</strong> {{ $batch->name }}</div>
            <div class="meta-item"><strong>Handled by:</strong> {{ $teacher->name }}</div>
            <div class="meta-item"><strong>Generated:</strong> {{ \Carbon\Carbon::now()->format('F d, Y') }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">#</th>
                    <th style="width: 40%;">Subject</th>
                    <th style="width: 54%;">Final Grade</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $index => $subject)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $subject->name }}</td>
                        <td>
                            @if($grades->has($subject->id))
                                @php $g = $grades->get($subject->id); @endphp
                                <div class="grade" style="color: {{ $g->grade >= 75 ? '#28a745' : '#dc3545' }}">
                                    {{ number_format($g->grade, 2) }}
                                </div>
                                <div class="graded-by">
                                    by {{ $g->teacher->name ?? 'Unknown Teacher' }} • {{ \Carbon\Carbon::parse($g->updated_at)->format('M d, Y') }}
                                </div>
                            @else
                                <span class="no-grade">No grade recorded</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 15px; color: #999;">
                            No subjects found for this student.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <p>Official grade report generated by Everbright International Academy Inc. • Printed on {{ \Carbon\Carbon::now()->format('F d, Y \a\t h:i A') }}</p>
        </div>
    </div>
</body>
</html>