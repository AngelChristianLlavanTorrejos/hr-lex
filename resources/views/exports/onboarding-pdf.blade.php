<!DOCTYPE html><html><head><meta charset="UTF-8">
<style>body{font-family:Arial,sans-serif;font-size:9px;}h2{color:#434343;font-size:14px;}table{width:100%;border-collapse:collapse;}th{background:#434343;color:#fff;padding:5px 4px;font-size:8px;}td{padding:4px;border-bottom:1px solid #eee;}tr:nth-child(even) td{background:#f9f9f9;}</style>
</head><body>
<h2>HR Lex — Onboarding Information</h2>
<div style="color:#888;font-size:9px;margin-bottom:12px;">Generated: {{ now()->format('F d, Y h:i A') }}</div>
<table><thead><tr><th>#</th><th>Employee</th><th>Position</th><th>Dept</th><th>Start</th><th>Task</th><th>Assigned To</th><th>Status</th><th>Completion</th></tr></thead>
<tbody>
@foreach($onboardings as $i => $o)
<tr><td>{{ $i+1 }}</td><td>{{ $o->employee?->full_name }}</td><td>{{ $o->employee?->position?->name }}</td><td>{{ $o->employee?->position?->department?->name }}</td><td>{{ $o->start_date?->format('m/d/Y') }}</td><td>{{ $o->onboardingTask?->name }}</td><td>{{ $o->assigned_to }}</td><td>{{ $o->onboardingStatus?->name }}</td><td>{{ $o->completion_date?->format('m/d/Y') }}</td></tr>
@endforeach
</tbody></table></body></html>
