<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Probationary Monitoring — HR Lex</title>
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
        .badge-regularized { background: #28a745; }
        .badge-extended    { background: #fd7e14; }
        .badge-terminated  { background: #dc3545; }
        .badge-ongoing     { background: #17a2b8; }
        .badge-default     { background: #6c757d; }

        .eval-cell { font-size: 8px; max-width: 80px; }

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
                <div class="report-title">Probationary Monitoring Report</div>
                <div class="report-subtitle">Employee Probationary Evaluation &amp; Regularization Tracking</div>
            </div>
            <div class="report-logo">HR Lex</div>
        </div>
    </div>
    <div class="accent-bar"></div>

    <div class="meta-row">
        <span>Generated: {{ now()->format('F d, Y h:i A') }}</span>
        <span>Total Records: {{ $records->count() }}</span>
    </div>

    @php
        $byResult = $records->groupBy(fn($r) => $r->evaluation_result ?? 'Pending');
    @endphp
    <div class="summary-box">
        <div class="summary-box-title">Evaluation Result Summary</div>
        <div class="summary-grid">
            @foreach($byResult as $result => $group)
            <div class="summary-item">
                <strong>{{ $group->count() }}</strong>
                {{ $result }}
            </div>
            @endforeach
            <div class="summary-item">
                <strong>{{ $records->count() }}</strong>
                Total
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:22px;">#</th>
                <th style="min-width:90px;">Employee Name</th>
                <th style="width:80px;">Position</th>
                <th style="width:75px;">Department</th>
                <th style="width:60px;">Date Hired</th>
                <th style="width:70px;">3rd Mo. Eval.</th>
                <th style="width:70px;">5th Mo. Eval.</th>
                <th style="width:65px;">Reg. Date</th>
                <th style="width:70px;">Eval. Result</th>
                <th style="width:70px;">Current Status</th>
                <th style="min-width:80px;">Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $i => $r)
            @php
                $statusLower = strtolower($r->current_status ?? '');
                $badgeClass  = match(true) {
                    str_contains($statusLower, 'regular')    => 'badge-regularized',
                    str_contains($statusLower, 'extend')     => 'badge-extended',
                    str_contains($statusLower, 'terminat')   => 'badge-terminated',
                    str_contains($statusLower, 'ongoing')    => 'badge-ongoing',
                    default => 'badge-default',
                };
            @endphp
            <tr>
                <td style="text-align:center; color:#999;">{{ $i + 1 }}</td>
                <td><strong>{{ $r->employee?->full_name }}</strong></td>
                <td>{{ $r->employee?->position?->name }}</td>
                <td>{{ $r->employee?->position?->department?->name }}</td>
                <td>{{ $r->hired_date?->format('m/d/Y') ?? '—' }}</td>
                <td class="eval-cell">{{ $r->third_month_evaluation ?? '—' }}</td>
                <td class="eval-cell">{{ $r->fifth_month_evaluation ?? '—' }}</td>
                <td>{{ $r->regularization_date?->format('m/d/Y') ?? '—' }}</td>
                <td>{{ $r->evaluation_result ?? '—' }}</td>
                <td>
                    @if($r->current_status)
                        <span class="badge {{ $badgeClass }}">{{ $r->current_status }}</span>
                    @else —@endif
                </td>
                <td>{{ $r->remarks ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="11" style="text-align:center; padding:12px; color:#999;">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="report-footer">
        HR Lex &copy; {{ date('Y') }} &nbsp;&bull;&nbsp; Confidential Document &nbsp;&bull;&nbsp; Do not distribute without authorization.
    </div>

</body>
</html>
