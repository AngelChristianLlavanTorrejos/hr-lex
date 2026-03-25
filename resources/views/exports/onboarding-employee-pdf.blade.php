<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #2c2c2c;
            background: #fff;
        }

        /* ── Header ── */
        .doc-header {
            background: linear-gradient(135deg, #6d7c56 0%, #89986d 100%);
            color: #fff;
            padding: 18px 22px;
            margin-bottom: 0;
        }
        .doc-header .system-name {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: .5px;
        }
        .doc-header .doc-title {
            font-size: 12px;
            opacity: .85;
            margin-top: 2px;
        }
        .doc-header .meta {
            font-size: 8.5px;
            opacity: .75;
            margin-top: 6px;
        }

        /* ── Employee Info Bar ── */
        .employee-bar {
            background: #f5f7f3;
            border-left: 5px solid #6d7c56;
            padding: 12px 18px;
            margin-bottom: 14px;
        }
        .employee-bar table { width: 100%; }
        .employee-bar td { padding: 2px 0; font-size: 9.5px; }
        .employee-bar .label { font-weight: 700; color: #555; width: 110px; }

        /* ── Progress Summary ── */
        .progress-wrap {
            background: #fff;
            border: 1px solid #e5e8e3;
            border-radius: 4px;
            padding: 10px 14px;
            margin-bottom: 14px;
            display: table;
            width: 100%;
        }
        .progress-wrap .prog-label {
            font-size: 9px;
            color: #666;
            display: table-cell;
            vertical-align: middle;
            width: 140px;
        }
        .progress-track {
            background: #e9ecef;
            border-radius: 10px;
            height: 9px;
            display: table-cell;
            vertical-align: middle;
        }
        .progress-fill {
            height: 9px;
            border-radius: 10px;
        }
        .prog-pct {
            font-size: 11px;
            font-weight: 700;
            display: table-cell;
            vertical-align: middle;
            padding-left: 10px;
            width: 45px;
        }

        /* ── Table ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            margin-bottom: 16px;
        }
        .data-table thead th {
            background: #434343;
            color: #fff;
            font-weight: 700;
            padding: 7px 8px;
            text-align: left;
            letter-spacing: .3px;
            border: none;
        }
        .data-table tbody td {
            padding: 6px 8px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) td {
            background: #f9fbf7;
        }
        .data-table tbody tr:nth-child(odd) td {
            background: #ffffff;
        }
        .badge-yes {
            background: #198754;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
        }
        .badge-no {
            background: #6c757d;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
        }

        /* ── Footer ── */
        .doc-footer {
            margin-top: 16px;
            padding-top: 10px;
            border-top: 2px solid #c5d89d;
        }
        .doc-footer table { width: 100%; }
        .doc-footer td { font-size: 8px; color: #777; }
        .doc-footer .confidential {
            font-style: italic;
            color: #999;
        }
        .summary-box {
            background: #f5f7f3;
            border: 1px solid #d0d8c5;
            border-radius: 3px;
            padding: 8px 12px;
            margin-bottom: 14px;
        }
        .summary-box table { width: 100%; }
        .summary-box td { font-size: 9px; padding: 2px 6px; }
        .summary-box .num {
            font-size: 14px;
            font-weight: 700;
            color: #6d7c56;
        }
    </style>
</head>
<body>

    {{-- Document Header --}}
    <div class="doc-header">
        <div class="system-name">HR Lex</div>
        <div class="doc-title">Onboarding Information Checklist</div>
        <div class="meta">Generated: {{ now()->format('F d, Y h:i A') }}</div>
    </div>

    {{-- Employee Info Bar --}}
    <div class="employee-bar">
        <table>
            <tr>
                <td class="label">Employee Name</td>
                <td>: <strong>{{ $employee->full_name }}</strong></td>
                <td class="label">Position</td>
                <td>: {{ $employee->position?->name ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Department</td>
                <td>: {{ $employee->position?->department?->name ?? '—' }}</td>
                <td class="label">Employee ID</td>
                <td>: {{ $employee->employee_id ?? '—' }}</td>
            </tr>
        </table>
    </div>

    {{-- Summary Stats --}}
    @php
        $total     = $tasks->count();
        $completed = $tasks->where('is_completed', true)->count();
        $pending   = $total - $completed;
        $pct       = $total > 0 ? round(($completed / $total) * 100) : 0;
        $fillColor = $pct === 100 ? '#198754' : ($pct >= 50 ? '#ffc107' : '#dc3545');
    @endphp
    <div class="summary-box">
        <table>
            <tr>
                <td style="text-align:center;">
                    <div class="num">{{ $total }}</div>
                    <div style="font-size:8px;color:#888;">Total Tasks</div>
                </td>
                <td style="text-align:center;">
                    <div class="num" style="color:#198754;">{{ $completed }}</div>
                    <div style="font-size:8px;color:#888;">Completed</div>
                </td>
                <td style="text-align:center;">
                    <div class="num" style="color:#dc3545;">{{ $pending }}</div>
                    <div style="font-size:8px;color:#888;">Pending</div>
                </td>
                <td style="width:200px;padding:0 16px;">
                    <div style="font-size:8px;color:#666;margin-bottom:3px;">Overall Progress: <strong>{{ $pct }}%</strong></div>
                    <div class="progress-track" style="display:block;width:100%;">
                        <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $fillColor }};height:9px;"></div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Tasks Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:25px;">#</th>
                <th style="min-width:130px;">Onboarding Task</th>
                <th style="width:65px;" align="center">Completed</th>
                <th style="width:72px;">Start Date</th>
                <th style="width:80px;">Completion</th>
                <th style="width:90px;">Assigned To</th>
                <th style="width:72px;">Status</th>
                <th>Remarks</th>
                <th style="width:75px;">Attachment</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $i => $task)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $task->onboardingTask?->name ?? '—' }}</strong></td>
                    <td align="center">
                        @if($task->is_completed)
                            <span class="badge-yes">✓ Yes</span>
                        @else
                            <span class="badge-no">No</span>
                        @endif
                    </td>
                    <td>{{ $task->start_date?->format('m/d/Y') ?? '—' }}</td>
                    <td>{{ $task->completion_date?->format('m/d/Y') ?? '—' }}</td>
                    <td>{{ $task->assigned_to ?? '—' }}</td>
                    <td>{{ $task->onboardingStatus?->name ?? '—' }}</td>
                    <td>{{ $task->remarks ?? '—' }}</td>
                    <td>{{ $task->attachment_file_name ? '📎 ' . $task->attachment_file_name : '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:20px;color:#999;">No tasks found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="doc-footer">
        <table>
            <tr>
                <td>HR Lex &mdash; Human Resources Management System</td>
                <td style="text-align:right;" class="confidential">
                    This document is confidential and for HR use only.
                </td>
            </tr>
            <tr>
                <td style="padding-top:3px;">Printed by: {{ auth()->user()?->first_name }} {{ auth()->user()?->last_name }}</td>
                <td style="text-align:right;padding-top:3px;">{{ now()->format('F d, Y') }}</td>
            </tr>
        </table>
    </div>

</body>
</html>
