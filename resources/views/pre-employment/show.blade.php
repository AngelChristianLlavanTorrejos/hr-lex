@extends('layouts.app')

@section('title', 'Pre-Employment — ' . $employee->full_name)
@section('page-title', 'Pre-Employment Requirements')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.82rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('pre-employment.index') }}" class="text-decoration-none">Pre-Employment</a>
        </li>
        <li class="breadcrumb-item active">{{ $employee->full_name }}</li>
    </ol>
</nav>

{{-- Employee Info Card --}}
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px;height:48px;background:var(--sage-dark);border-radius:50%;
                                display:flex;align-items:center;justify-content:center;
                                color:#fff;font-size:1.2rem;font-weight:700;flex-shrink:0;">
                        {{ strtoupper(substr($employee->first_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold fs-6">{{ $employee->full_name }}</div>
                        <div class="text-muted" style="font-size:.82rem;">
                            {{ $employee->position?->name ?? '—' }}
                            @if($employee->position?->department)
                                &bull; {{ $employee->position->department->name }}
                            @endif
                        </div>
                        @if($employee->employee_id)
                            <small class="text-muted">ID: {{ $employee->employee_id }}</small>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                @php
                    $total     = $requirements->count();
                    $submitted = $requirements->where('is_submitted', true)->count();
                    $pct       = $total > 0 ? round(($submitted / $total) * 100) : 0;
                @endphp
                <div class="mb-1" style="font-size:.82rem;">
                    <strong>{{ $submitted }}</strong> of <strong>{{ $total }}</strong> requirements submitted
                    <span class="ms-2 badge {{ $pct == 100 ? 'bg-success' : ($pct >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                        {{ $pct }}%
                    </span>
                </div>
                <div class="progress" style="height:8px;border-radius:4px;max-width:240px;margin-left:auto;">
                    <div class="progress-bar {{ $pct == 100 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger') }}"
                         style="width:{{ $pct }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Requirements Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-list-check me-2 text-success"></i>
            <strong>Requirements Checklist</strong>
        </span>
        <a href="{{ route('pre-employment.edit', $employee->id) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit Requirements
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Requirement</th>
                    <th style="width:110px;" class="text-center">Submitted</th>
                    <th style="width:130px;">Date Submitted</th>
                    <th style="width:160px;">Verified By</th>
                    <th style="width:140px;" class="text-center">Attachment</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requirements as $i => $req)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $req->requirement?->name }}</td>
                        <td class="text-center">
                            @if($req->is_submitted)
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Yes</span>
                            @else
                                <span class="badge bg-light text-secondary border"><i class="bi bi-x-circle me-1"></i>No</span>
                            @endif
                        </td>
                        <td>{{ $req->date_submitted?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $req->verified_by ?? '—' }}</td>
                        <td class="text-center">
                            @if($req->attachment_file_path)
                                <a href="{{ asset('storage/' . $req->attachment_file_path) }}"
                                   target="_blank"
                                   class="btn btn-xs btn-outline-secondary"
                                   title="{{ $req->attachment_file_name }}">
                                    <i class="bi bi-paperclip me-1"></i>
                                    <span class="d-none d-md-inline" style="font-size:.75rem;max-width:80px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:inline-block;vertical-align:middle;">
                                        {{ $req->attachment_file_name }}
                                    </span>
                                </a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $req->remarks ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>No requirements found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Back Button --}}
<div class="mt-3">
    <a href="{{ route('pre-employment.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to List
    </a>
</div>

@endsection
