@extends('layouts.app')

@section('title', 'Onboarding Information')
@section('page-title', 'Onboarding Information')

@section('content')

{{-- Filter Bar --}}
<div class="filter-bar">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1 small fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="Employee name or ID...">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small fw-semibold">Department</label>
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small fw-semibold">Position</label>
                <select name="position_id" class="form-select form-select-sm">
                    <option value="">All Positions</option>
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}" {{ request('position_id') == $pos->id ? 'selected' : '' }}>
                            {{ $pos->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Search
                </button>
                <a href="{{ route('onboarding.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </div>
    </form>
</div>

{{-- Table Card --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-person-check me-2" style="color:var(--sage-dark);"></i>
            <strong>Onboarding Information</strong>
            <span class="badge bg-secondary ms-2">{{ $employees->total() }} employees</span>
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Employee Name</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th style="width:140px;">Task Progress</th>
                    <th style="width:180px;" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $i => $emp)
                    @php
                        $total     = $emp->onboardingRequirements->count();
                        $completed = $emp->onboardingRequirements->where('is_completed', true)->count();
                        $pct       = $total > 0 ? round(($completed / $total) * 100) : 0;
                        $barColor  = $pct === 100 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger');
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $employees->firstItem() + $i }}</td>
                        <td>
                            <div class="fw-semibold">{{ $emp->full_name }}</div>
                            @if($emp->employee_id)
                                <small class="text-muted">{{ $emp->employee_id }}</small>
                            @endif
                        </td>
                        <td>{{ $emp->position?->department?->name ?? '—' }}</td>
                        <td>{{ $emp->position?->name ?? '—' }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px; border-radius:3px;">
                                    <div class="progress-bar {{ $barColor }}" style="width:{{ $pct }}%"></div>
                                </div>
                                <small class="text-muted fw-semibold" style="min-width:40px;">{{ $completed }}/{{ $total }}</small>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center flex-nowrap">
                                <a href="{{ route('onboarding.show', $emp->id) }}"
                                   class="btn btn-xs btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('onboarding.edit', $emp->id) }}"
                                   class="btn btn-xs btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('onboarding.export-employee', $emp->id) }}"
                                   class="btn btn-xs btn-outline-success" title="Export Excel">
                                    <i class="bi bi-file-earmark-excel"></i>
                                </a>
                                <a href="{{ route('onboarding.export-employee-pdf', $emp->id) }}"
                                   class="btn btn-xs btn-outline-danger" target="_blank" title="Export PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No employees with onboarding tasks found.
                            <div class="mt-1 small">Onboarding tasks are auto-generated when a training record is marked <strong>Passed</strong>.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($employees->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center py-2">
            <small class="text-muted">
                Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }}
                of {{ $employees->total() }} employees
            </small>
            {{ $employees->links() }}
        </div>
    @endif
</div>

@endsection
