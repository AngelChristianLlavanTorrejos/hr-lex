<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Training Information — HR Lex</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #333;
            background: #fff;
        }

        .report-header { background-color: #434343; color: #fff; padding: 16px 20px 12px; }
        .report-header-inner { display: flex; justify-content: space-between; align-items: flex-start; }
        .report-title { font-size: 17px; font-weight: bold; letter-spacing: .3px; }
        .report-subtitle { font-size: 9px; color: #9CAB84; margin-top: 3px; }
        .report-logo { font-size: 22px; font-weight: 900; color: #C5D89D; letter-spacing: 1px; }

        .accent-bar { height: 5px; background-color: #C5D89D; margin-bottom: 14px; }

        .meta-row {
            display: flex;
            justify-content: space-between;
            margin: 0 0 12px;
            font-size: 8.5px;
            color: #666;
            border-bottom: 1px solid #e8ede0;
            padding-bottom: 8px;
        }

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

        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
            color: #fff;
        }
        .badge-passed   { background: #28a745; }
        .badge-failed   { background: #dc3545; }
        .badge-pending  { background: #ffc107; color: #333; }
        .badge-default  { background: #6c757d; }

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

    <div class="report-header">
        <div class="report-header-inner">
            <div>
                <div class="report-title">Training Information Report</div>
                <div class="report-subtitle">Employee Training &amp; Development Records</div>
            </div>
            <div class="report-logo">HR Lex</div>
        </div>
    </div>
    <div class="accent-bar"></div>

    <div class="meta-row">
        <span>Generated: {{ now()->format('F d, Y h:i A') }}</span>
        <span>Total Records: {{ $trainings->count() }}</span>
    </div>

    @php
        $byStatus = $trainings->groupBy(fn($t) => $t->trainingStatus?->name ?? 'Unknown');
    @endphp
    <div class="summary-box">
        <div class="summary-box-title">Training Status Summary</div>
        <div class="summary-grid">
            @foreach($byStatus as $status => $group)
            <div class="summary-item">
                <strong>{{ $group->count() }}</strong>
                {{ $status }}
            </div>
            @endforeach
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:22px;">#</th>
                <th style="min-width:100px;">Trainee</th>
                <th style="width:90px;">Position</th>
                <th style="width:80px;">Department</th>
                <th style="width:65px;">Start Date</th>
                <th style="width:65px;">End Date</th>
                <th style="width:60px;">Status</th>
                <th style="min-width:100px;">Remarks</th>
                <th style="min-width:100px;">Evaluation Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trainings as $i => $t)
            @php
                $statusName = $t->trainingStatus?->name ?? '';
                $badgeClass = match(strtolower($statusName)) {
                    'passed'  => 'badge-passed',
                    'failed'  => 'badge-failed',
                    'pending' => 'badge-pending',
                    default   => 'badge-default',
                };
            @endphp
            <tr>
                <td style="text-align:center; color:#999;">{{ $i + 1 }}</td>
                <td><strong>{{ $t->employee?->full_name }}</strong></td>
                <td>{{ $t->employee?->position?->name }}</td>
                <td>{{ $t->employee?->position?->department?->name }}</td>
                <td>{{ $t->start_date?->format('m/d/Y') }}</td>
                <td>{{ $t->end_date?->format('m/d/Y') }}</td>
                <td><span class="badge {{ $badgeClass }}">{{ $statusName ?: '—' }}</span></td>
                <td>{{ $t->remarks ?? '—' }}</td>
                <td>{{ $t->evaluation_remarks ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center; padding:12px; color:#999;">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="report-footer">
        HR Lex &copy; {{ date('Y') }} &nbsp;&bull;&nbsp; Confidential Document &nbsp;&bull;&nbsp; Do not distribute without authorization.
    </div>

</body>
</html>
