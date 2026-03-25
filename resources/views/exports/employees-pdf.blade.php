<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Masterlist — HR Lex</title>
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
            font-size: 8px;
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
        .badge-active   { background: #28a745; }
        .badge-resigned { background: #6c757d; }
        .badge-default  { background: #17a2b8; }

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
                <div class="report-title">Employee Masterlist Report</div>
                <div class="report-subtitle">Active Employee Records &amp; Personal Information</div>
            </div>
            <div class="report-logo">HR Lex</div>
        </div>
    </div>
    <div class="accent-bar"></div>

    <div class="meta-row">
        <span>Generated: {{ now()->format('F d, Y h:i A') }}</span>
        <span>Total Employees: {{ $employees->count() }}</span>
    </div>

    @php
        $byStatus = $employees->groupBy(fn($e) => $e->employmentStatus?->name ?? 'Unknown');
    @endphp
    <div class="summary-box">
        <div class="summary-box-title">Employment Status Summary</div>
        <div class="summary-grid">
            @foreach($byStatus as $status => $group)
            <div class="summary-item">
                <strong>{{ $group->count() }}</strong>
                {{ $status }}
            </div>
            @endforeach
            <div class="summary-item">
                <strong>{{ $employees->count() }}</strong>
                Total
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:22px;">#</th>
                <th style="width:55px;">Emp. ID</th>
                <th style="min-width:90px;">Full Name</th>
                <th style="width:80px;">Position</th>
                <th style="width:80px;">Department</th>
                <th style="width:50px;">Status</th>
                <th style="width:60px;">Date Hired</th>
                <th style="width:80px;">Supervisor</th>
                <th style="width:70px;">Contact</th>
                <th style="min-width:90px;">Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $i => $e)
            @php
                $pi = $e->probationaryInformation;
                $statusName = $e->employmentStatus?->name ?? '';
                $badgeClass = match(strtolower($statusName)) {
                    'active'   => 'badge-active',
                    'resigned' => 'badge-resigned',
                    default    => 'badge-default',
                };
            @endphp
            <tr>
                <td style="text-align:center; color:#999;">{{ $i + 1 }}</td>
                <td style="color:#666;">{{ $e->employee_id ?? '—' }}</td>
                <td><strong>{{ $e->full_name }}</strong></td>
                <td>{{ $e->position?->name }}</td>
                <td>{{ $e->position?->department?->name }}</td>
                <td><span class="badge {{ $badgeClass }}">{{ $statusName ?: '—' }}</span></td>
                <td>{{ $pi?->hired_date?->format('m/d/Y') ?? '—' }}</td>
                <td>{{ $pi?->immediate_supervisor ?? '—' }}</td>
                <td>{{ $e->contact_no ?? '—' }}</td>
                <td>{{ $e->email ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="10" style="text-align:center; padding:12px; color:#999;">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="report-footer">
        HR Lex &copy; {{ date('Y') }} &nbsp;&bull;&nbsp; Confidential Document &nbsp;&bull;&nbsp; Do not distribute without authorization.
    </div>

</body>
</html>
