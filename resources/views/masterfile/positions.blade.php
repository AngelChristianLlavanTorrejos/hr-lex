@extends('layouts.app')

@section('title', 'Positions')
@section('page-title', 'Masterfile — Positions')

@section('content')
<div class="filter-bar">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search position...">
            </div>
            <div class="col-md-3">
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
                <a href="{{ route('masterfile.positions') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-briefcase me-2"></i>Positions ({{ $positions->total() }})</span>
        <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#mfModal" id="addBtn">
            <i class="bi bi-plus-lg me-1"></i>Add Position
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Department</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($positions as $i => $p)
                    <tr>
                        <td>{{ $positions->firstItem() + $i }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->department?->name ?? '—' }}</td>
                        <td>
                            <button class="btn btn-xs btn-outline-primary btn-edit"
                                    data-id="{{ $p->id }}" data-name="{{ $p->name }}" data-dept="{{ $p->department_id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-xs btn-outline-danger btn-delete" data-id="{{ $p->id }}" data-name="{{ $p->name }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">No positions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($positions->hasPages())
        <div class="card-footer">{{ $positions->links() }}</div>
    @endif
</div>

@include('masterfile._modal', [
    'title' => 'Position',
    'fields' => [
        ['name', 'Position Name', 'text'],
        ['department_id', 'Department', 'select', $departments],
    ]
])
@include('masterfile._delete-modal')
@endsection

@push('scripts')
<script>
    window.mfRoutes = {
        store:   '{{ route("masterfile.positions.store") }}',
        baseUrl: '{{ url("masterfile/positions") }}/',
    };
</script>
@include('masterfile._scripts')
@endpush
