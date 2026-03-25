<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    /* ── Reset ── */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        color: #2c2c2c;
        background: #fff;
    }

    /* ── Page header ── */
    .page-header {
        border-bottom: 3px solid #4a7a2e;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }
    .brand-row {
        display: table;
        width: 100%;
    }
    .brand-left  { display: table-cell; vertical-align: middle; }
    .brand-right { display: table-cell; vertical-align: middle; text-align: right; }

    .brand-name {
        font-size: 20px;
        font-weight: 700;
        color: #2E4A1A;
        letter-spacing: 1px;
    }
    .brand-sub {
        font-size: 9px;
        color: #6c8c4a;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-top: 2px;
    }
    .doc-title {
        font-size: 13px;
        font-weight: 700;
        color: #2E4A1A;
    }
    .doc-meta {
        font-size: 8.5px;
        color: #888;
        margin-top: 3px;
    }

    /* ── Employee info card ── */
    .emp-card {
        background: #f3f8ee;
        border: 1px solid #c8dbb0;
        border-radius: 5px;
        padding: 12px 16px;
        margin-bottom: 16px;
    }
    .emp-table { width: 100%; }
    .emp-table td { padding: 3px 8px; vertical-align: top; }
    .emp-label { font-size: 8px; color: #7a9a58; text-transform: uppercase; letter-spacing: .5px; }
    .emp-value { font-size: 11px; font-weight: 700; color: #2E4A1A; }

    /* ── Progress summary bar ── */
    .progress-wrap {
        margin-bottom: 16px;
    }
    .progress-label {
        font-size: 9px;
        color: #555;
        margin-bottom: 4px;
    }
    .progress-track {
        width: 100%;
        height: 10px;
        background: #e0e8d8;
        border-radius: 5px;
        overflow: hidden;
    }
    .progress-fill {
        height: 10px;
        border-radius: 5px;
    }
    .fill-success { background: #3d8b37; }
    .fill-warning { background: #e6a817; }
    .fill-danger  { background: #c0392b; }

    /* ── Requirements table ── */
    .section-title {
        font-size: 11px;
        font-weight: 700;
        color: #2E4A1A;
        padding: 6px 0 6px 8px;
        border-left: 4px solid #4a7a2e;
        margin-bottom: 8px;
    }

    table.req-table {
        width: 100%;
        border-collapse: collapse;
    }
    table.req-table thead tr {
        background: #2E4A1A;
    }
    table.req-table thead th {
        color: #fff;
        font-size: 8.5px;
        font-weight: 700;
        padding: 7px 8px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }
    table.req-table tbody tr:nth-child(even) td {
        background: #f5f9f1;
    }
    table.req-table tbody tr:nth-child(odd) td {
        background: #ffffff;
    }
    table.req-table tbody td {
        padding: 6px 8px;
        font-size: 9px;
        border-bottom: 1px solid #e5eede;
        vertical-align: top;
    }

    .badge-yes {
        background: #d4edda;
        color: #1a6629;
        border: 1px solid #a8d5b0;
        border-radius: 3px;
        padding: 2px 6px;
        font-size: 8px;
        font-weight: 700;
    }
    .badge-no {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f1aeb5;
        border-radius: 3px;
        padding: 2px 6px;
        font-size: 8px;
        font-weight: 700;
    }

    /* ── Summary footer ── */
    .summary-box {
        margin-top: 16px;
        border: 1px solid #c8dbb0;
        border-radius: 4px;
        padding: 10px 14px;
        background: #f3f8ee;
        display: table;
        width: 100%;
    }
    .summary-stat {
        display: table-cell;
        text-align: center;
        width: 33%;
    }
    .stat-num   { font-size: 20px; font-weight: 700; color: #2E4A1A; line-height: 1; }
    .stat-label { font-size: 8px; color: #6c8c4a; text-transform: uppercase; margin-top: 3px; }

    /* ── Page footer ── */
    .page-footer {
        margin-top: 24px;
        border-top: 1px solid #d0d8ca;
        padding-top: 8px;
        display: table;
        width: 100%;
    }
    .footer-left  { display: table-cell; font-size: 8px; color: #aaa; }
    .footer-right { display: table-cell; text-align: right; font-size: 8px; color: #aaa; }
</style>
</head>
<body>

@php
    $total     = $requirements->count();
    $submitted = $requirements->where('is_submitted', true)->count();
    $pct       = $total > 0 ? round(($submitted / $total) * 100) : 0;
    $fillClass = $pct == 100 ? 'fill-success' : ($pct >= 50 ? 'fill-warning' : 'fill-danger');
@endphp

{{-- ── Page Header ──────────────────────────────────────────────── --}}
<div class="page-header">
    <div class="brand-row">
        <div class="brand-left">
            <div class="brand-name">HR LEX</div>
            <div class="brand-sub">Human Resource Management System</div>
        </div>
        <div class="brand-right">
            <div class="doc-title">Pre-Employment Requirements</div>
            <div class="doc-meta">Generated: {{ now()->format('F d, Y  h:i A') }}</div>
        </div>
    </div>
</div>

{{-- ── Employee Info ─────────────────────────────────────────────── --}}
<div class="emp-card">
    <table class="emp-table">
        <tr>
            <td style="width:40%;">
                <div class="emp-label">Employee Name</div>
                <div class="emp-value">{{ $employee->full_name }}</div>
            </td>
            <td style="width:30%;">
                <div class="emp-label">Position</div>
                <div class="emp-value">{{ $employee->position?->name ?? '—' }}</div>
            </td>
            <td style="width:30%;">
                <div class="emp-label">Department</div>
                <div class="emp-value">{{ $employee->position?->department?->name ?? '—' }}</div>
            </td>
        </tr>
        @if($employee->employee_id || $employee->email)
        <tr>
            <td>
                @if($employee->employee_id)
                    <div class="emp-label" style="margin-top:6px;">Employee ID</div>
                    <div style="font-size:10px; color:#444;">{{ $employee->employee_id }}</div>
                @endif
            </td>
            <td>
                @if($employee->email)
                    <div class="emp-label" style="margin-top:6px;">Email</div>
                    <div style="font-size:10px; color:#444;">{{ $employee->email }}</div>
                @endif
            </td>
            <td>
                @if($employee->contact_no)
                    <div class="emp-label" style="margin-top:6px;">Contact No.</div>
                    <div style="font-size:10px; color:#444;">{{ $employee->contact_no }}</div>
                @endif
            </td>
        </tr>
        @endif
    </table>
</div>

{{-- ── Progress ──────────────────────────────────────────────────── --}}
<div class="progress-wrap">
    <div class="progress-label">
        Submission Progress &nbsp;·&nbsp; <strong>{{ $submitted }}</strong> of <strong>{{ $total }}</strong> requirements submitted &nbsp;·&nbsp; <strong>{{ $pct }}%</strong>
    </div>
    <div class="progress-track">
        <div class="progress-fill {{ $fillClass }}" style="width:{{ $pct }}%;"></div>
    </div>
</div>

{{-- ── Requirements Table ────────────────────────────────────────── --}}
<div class="section-title">Requirements Checklist</div>

<table class="req-table">
    <thead>
        <tr>
            <th style="width:28px;">#</th>
            <th>Requirement</th>
            <th style="width:58px; text-align:center;">Submitted</th>
            <th style="width:80px;">Date Submitted</th>
            <th style="width:110px;">Verified By</th>
            <th style="width:110px;">Attachment</th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody>
        @forelse($requirements as $i => $req)
        <tr>
            <td style="text-align:center; color:#999;">{{ $i + 1 }}</td>
            <td><strong>{{ $req->requirement?->name }}</strong></td>
            <td style="text-align:center;">
                @if($req->is_submitted)
                    <span class="badge-yes">&#10003; Yes</span>
                @else
                    <span class="badge-no">&#10007; No</span>
                @endif
            </td>
            <td style="color:#555;">{{ $req->date_submitted?->format('m/d/Y') ?? '—' }}</td>
            <td style="color:#555;">{{ $req->verified_by ?? '—' }}</td>
            <td style="color:#555; font-size:8px;">
                @if($req->attachment_file_name)
                    &#128206; {{ $req->attachment_file_name }}
                @else
                    —
                @endif
            </td>
            <td style="color:#777; font-size:8.5px;">{{ $req->remarks ?? '—' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align:center; color:#aaa; padding:16px;">No requirements found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- ── Summary Stats ─────────────────────────────────────────────── --}}
<div class="summary-box">
    <div class="summary-stat">
        <div class="stat-num">{{ $total }}</div>
        <div class="stat-label">Total Requirements</div>
    </div>
    <div class="summary-stat">
        <div class="stat-num" style="color:#3d8b37;">{{ $submitted }}</div>
        <div class="stat-label">Submitted</div>
    </div>
    <div class="summary-stat">
        <div class="stat-num" style="color:#c0392b;">{{ $total - $submitted }}</div>
        <div class="stat-label">Pending</div>
    </div>
</div>

{{-- ── Page Footer ───────────────────────────────────────────────── --}}
<div class="page-footer">
    <div class="footer-left">HR Lex &mdash; Human Resource Management System &mdash; Confidential</div>
    <div class="footer-right">{{ now()->format('Y') }} &copy; HR Lex</div>
</div>

</body>
</html>
