<!DOCTYPE html><html><head><meta charset="UTF-8">
<style>body{font-family:Arial,sans-serif;font-size:10px;}h2{color:#434343;font-size:14px;}table{width:100%;border-collapse:collapse;}th{background:#434343;color:#fff;padding:5px 4px;font-size:8.5px;}td{padding:4px;border-bottom:1px solid #eee;}tr:nth-child(even) td{background:#f9f9f9;}</style>
</head><body>
<h2>HR Lex — Pre-Employment Requirements</h2>
<div style="color:#888;font-size:9px;margin-bottom:12px;">Generated: {{ now()->format('F d, Y h:i A') }}</div>
<table><thead><tr><th>#</th><th>Employee</th><th>Position</th><th>Requirement</th><th>Submitted</th><th>Date</th><th>Verified By</th></tr></thead>
<tbody>
@foreach($requirements as $i => $r)
<tr><td>{{ $i+1 }}</td><td>{{ $r->employee?->full_name }}</td><td>{{ $r->employee?->position?->name }}</td><td>{{ $r->requirement?->name }}</td><td>{{ $r->is_submitted ? 'Yes' : 'No' }}</td><td>{{ $r->date_submitted?->format('m/d/Y') }}</td><td>{{ $r->verified_by }}</td></tr>
@endforeach
</tbody></table></body></html>
