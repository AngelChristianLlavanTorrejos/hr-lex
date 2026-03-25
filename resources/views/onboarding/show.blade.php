@extends('layouts.app')

@section('title', 'Onboarding — ' . $employee->full_name)
@section('page-title', 'Onboarding Information')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.82rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('onboarding.index') }}" class="text-decoration-none">Onboarding</a>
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
                    $total     = $tasks->count();
                    $completed = $tasks->where('is_completed', true)->count();
                    $pct       = $total > 0 ? round(($completed / $total) * 100) : 0;
                    $barClass  = $pct === 100 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger');
                @endphp
                <div class="mb-1" style="font-size:.82rem;">
                    <strong>{{ $completed }}</strong> of <strong>{{ $total }}</strong> tasks completed
                    <span class="ms-2 badge {{ $barClass }}">{{ $pct }}%</span>
                </div>
                <div class="progress" style="height:8px;border-radius:4px;max-width:240px;margin-left:auto;">
                    <div class="progress-bar {{ $barClass }}" style="width:{{ $pct }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tasks Read-Only Card --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-list-check me-2" style="color:var(--sage-dark);"></i>
            <strong>Onboarding Tasks</strong>
        </span>
        <div class="d-flex gap-2">
            <a href="{{ route('onboarding.export-employee', $employee->id) }}"
               class="btn btn-sm btn-outline-success" title="Export Excel">
                <i class="bi bi-file-earmark-excel me-1"></i>Excel
            </a>
            <a href="{{ route('onboarding.export-employee-pdf', $employee->id) }}"
               class="btn btn-sm btn-outline-danger" target="_blank" title="Export PDF">
                <i class="bi bi-file-earmark-pdf me-1"></i>PDF
            </a>
            <a href="{{ route('onboarding.edit', $employee->id) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Onboarding Task</th>
                    <th style="width:110px;" class="text-center">Completed</th>
                    <th style="width:140px;">Start Date</th>
                    <th style="width:140px;">Completion Date</th>
                    <th style="width:160px;">Assigned To</th>
                    <th style="width:130px;">Status</th>
                    <th>Remarks</th>
                    <th style="width:100px;" class="text-center">Attachment</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $i => $task)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $task->onboardingTask?->name ?? '—' }}</td>
                        <td class="text-center">
                            @if($task->is_completed)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-lg me-1"></i>Yes
                                </span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td>{{ $task->start_date?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $task->completion_date?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $task->assigned_to ?? '—' }}</td>
                        <td>
                            @if($task->onboardingStatus)
                                @php
                                    $sc = match($task->onboardingStatus->name) {
                                        'Completed'   => 'success',
                                        'In Progress' => 'primary',
                                        'Pending'     => 'warning',
                                        'On Hold'     => 'secondary',
                                        default       => 'secondary',
                                    };
                                @endphp
                                <span class="badge badge-status bg-{{ $sc }}">{{ $task->onboardingStatus->name }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $task->remarks ?? '—' }}</td>
                        <td class="text-center">
                            @if($task->attachment_file_path)
                                <a href="{{ asset('storage/' . $task->attachment_file_path) }}"
                                   target="_blank"
                                   class="btn btn-xs btn-outline-info" title="{{ $task->attachment_file_name }}">
                                    <i class="bi bi-paperclip"></i>
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>No tasks found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex justify-content-between align-items-center py-2">
        <a href="{{ route('onboarding.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to List
        </a>
        <a href="{{ route('onboarding.edit', $employee->id) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit Tasks
        </a>
    </div>
</div>

@endsection
