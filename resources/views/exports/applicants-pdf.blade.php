<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Applicant Tracker — HR Lex</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #333;
            background: #fff;
        }

        /* ── Header ─────────────────────────────────────────── */
        .report-header {
            background-color: #434343;
            color: #fff;
            padding: 16px 20px 12px;
            margin-bottom: 0;
        }
        .report-header-inner {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .report-title { font-size: 17px; font-weight: bold; letter-spacing: .3px; }
        .report-subtitle { font-size: 9px; color: #9CAB84; margin-top: 3px; }
        .report-logo {
            font-size: 22px;
            font-weight: 900;
            color: #C5D89D;
            letter-spacing: 1px;
        }

        /* ── Green accent bar ────────────────────────────────── */
        .accent-bar { height: 5px; background-color: #C5D89D; margin-bottom: 14px; }

        /* ── Meta info row ───────────────────────────────────── */
        .meta-row {
            display: flex;
            justify-content: space-between;
            margin: 0 0 12px;
            font-size: 8.5px;
            color: #666;
            border-bottom: 1px solid #e8ede0;
            padding-bottom: 8px;
        }

        /* ── Table ───────────────────────────────────────────── */
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        thead tr { background-color: #9CAB84; }
        thead th {
            color: #fff;
            font-size: 8px;
            font-weight: bold;
            padding: 6px 5px;
            text-align: left;
            border: 1px solid #7A8E65;
        }
        tbody tr:nth-child(even) { background-color: #F4F8EF; }
        tbody tr:nth-child(odd)  { background-color: #FFFFFF; }
        tbody td {
            padding: 5px;
            border: 1px solid #E0E8D8;
            font-size: 8.5px;
            vertical-align: top;
        }

        /* ── Status badge ────────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
            color: #fff;
        }
        .badge-hired      { background: #28a745; }
        .badge-rejected   { background: #dc3545; }
        .badge-screening  { background: #17a2b8; }
        .badge-interview  { background: #6f42c1; }
        .badge-offer      { background: #fd7e14; }
        .badge-default    { background: #6c757d; }

        /* ── Summary box ─────────────────────────────────────── */
        .summary-box {
            border: 1px solid #C5D89D;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 14px;
            background: #f8fbf5;
        }
        .summary-box-title { font-weight: bold; font-size: 9px; color: #434343; margin-bottom: 5px; }
        .summary-grid { display: flex; gap: 20px; flex-wrap: wrap; }
        .summary-item { font-size: 8.5px; }
        .summary-item strong { font-size: 13px; color: #9CAB84; display: block; line-height: 1; }

        /* ── Footer ──────────────────────────────────────────── */
        .report-footer {
            border-top: 1px solid #e8ede0;
            padding-top: 8px;
            text-align: center;
            font-size: 7.5px;
            color: #aaa;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="report-header">
        <div class="report-header-inner">
            <div>
                <div class="report-title">Applicant Tracker Report</div>
                <div class="report-subtitle">Recruitment &amp; Applicant Tracking</div>
            </div>
            <div class="report-logo">HR Lex</div>
        </div>
    </div>
    <div class="accent-bar"></div>

    {{-- Meta --}}
    <div class="meta-row">
        <span>Generated: {{ now()->format('F d, Y h:i A') }}</span>
        <span>Total Records: {{ $applicants->count() }}</span>
    </div>

    {{-- Summary --}}
    @php
        $byStatus = $applicants->groupBy(fn($a) => $a->applicationStatus?->name ?? 'Unknown');
    @endphp
    <div class="summary-box">
        <div class="summary-box-title">Application Status Summary</div>
        <div class="summary-grid">
            @foreach($byStatus as $status => $group)
            <div class="summary-item">
                <strong>{{ $group->count() }}</strong>
                {{ $status }}
            </div>
            @endforeach
        </div>
    </div>

    {{-- Table --}}
    <table>
        <thead>
            <tr>
                <th style="width:18px;">#</th>
                <th style="width:52px;">App. Date</th>
                <th style="min-width:85px;">Full Name</th>
                <th style="width:70px;">Position</th>
                <th style="width:60px;">Dept.</th>
                <th style="width:45px;">Source</th>
                <th style="width:65px;">Contact</th>
                <th style="width:90px;">Email</th>
                <th style="width:60px;">Viber</th>
                <th style="width:80px;">MS Teams</th>
                <th style="width:42px;">Screening</th>
                <th style="width:42px;">Exam</th>
                <th style="width:30px;">Score</th>
                <th style="width:32px;">TA</th>
                <th style="width:38px;">Final</th>
                <th style="width:55px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($applicants as $i => $a)
            @php
                $statusName = $a->applicationStatus?->name ?? '';
                $badgeClass = match(true) {
                    str_contains(strtolower($statusName), 'hired')     => 'badge-hired',
                    str_contains(strtolower($statusName), 'rejected')  => 'badge-rejected',
                    str_contains(strtolower($statusName), 'screening') => 'badge-screening',
                    str_contains(strtolower($statusName), 'interview') => 'badge-interview',
                    str_contains(strtolower($statusName), 'offer')     => 'badge-offer',
                    default => 'badge-default',
                };
                $examName = $a->initialExamStatus?->name ?? '';
                $examBadge = match(strtolower($examName)) {
                    'passed' => 'badge-hired', 'failed' => 'badge-rejected',
                    'pending' => 'badge-offer', default => 'badge-default',
                };
            @endphp
            <tr>
                <td style="text-align:center; color:#999;">{{ $i + 1 }}</td>
                <td>{{ $a->application_date?->format('m/d/Y') }}</td>
                <td><strong>{{ $a->full_name }}</strong></td>
                <td>{{ $a->position?->name }}</td>
                <td>{{ $a->position?->department?->name }}</td>
                <td>{{ $a->source }}</td>
                <td>{{ $a->contact_no }}</td>
                <td>{{ $a->email }}</td>
                <td>{{ $a->viber_account ?? '—' }}</td>
                <td>{{ $a->ms_teams_account ?? '—' }}</td>
                <td style="text-align:center;">
                    @if($a->initialScreeningStatus?->name)
                        @php $sc = match(strtolower($a->initialScreeningStatus->name)){'passed'=>'badge-hired','failed'=>'badge-rejected',default=>'badge-default'}; @endphp
                        <span class="badge {{ $sc }}">{{ $a->initialScreeningStatus->name }}</span>
                    @else —@endif
                </td>
                <td style="text-align:center;">
                    @if($examName)
                        <span class="badge {{ $examBadge }}">{{ $examName }}</span>
                    @else —@endif
                </td>
                <td style="text-align:center; font-weight:bold;">{{ $a->initial_exam_score ?? '—' }}</td>
                <td style="text-align:center;">
                    @if($a->technicalAssessmentStatus?->name)
                        @php $tc = match(strtolower($a->technicalAssessmentStatus->name)){'passed'=>'badge-hired','failed'=>'badge-rejected',default=>'badge-default'}; @endphp
                        <span class="badge {{ $tc }}">{{ $a->technicalAssessmentStatus->name }}</span>
                    @else —@endif
                </td>
                <td style="text-align:center;">
                    @if($a->finalInterviewStatus?->name)
                        @php $fc = match(strtolower($a->finalInterviewStatus->name)){'passed'=>'badge-hired','failed'=>'badge-rejected',default=>'badge-default'}; @endphp
                        <span class="badge {{ $fc }}">{{ $a->finalInterviewStatus->name }}</span>
                    @else —@endif
                </td>
                <td><span class="badge {{ $badgeClass }}">{{ $statusName ?: '—' }}</span></td>
            </tr>
            @empty
            <tr><td colspan="16" style="text-align:center; padding:12px; color:#999;">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="report-footer">
        HR Lex &copy; {{ date('Y') }} &nbsp;&bull;&nbsp; Confidential Document &nbsp;&bull;&nbsp; Do not distribute without authorization.
    </div>

</body>
</html>
