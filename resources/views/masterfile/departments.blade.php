@extends('layouts.app')

@section('title', 'Departments')
@section('page-title', 'Masterfile — Departments')

@section('content')
<div class="filter-bar">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search department...">
            </div>
            <div class="col-auto d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
                <a href="{{ route('masterfile.departments') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-building me-2"></i>Departments ({{ $departments->total() }})</span>
        <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#mfModal" id="addBtn">
            <i class="bi bi-plus-lg me-1"></i>Add Department
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Positions</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($departments as $i => $d)
                    <tr>
                        <td>{{ $departments->firstItem() + $i }}</td>
                        <td>{{ $d->name }}</td>
                        <td><span class="badge bg-secondary">{{ $d->positions_count }}</span></td>
                        <td>
                            <button class="btn btn-xs btn-outline-primary btn-edit" data-id="{{ $d->id }}" data-name="{{ $d->name }}"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-xs btn-outline-danger btn-delete" data-id="{{ $d->id }}" data-name="{{ $d->name }}"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($departments->hasPages())
        <div class="card-footer">{{ $departments->links() }}</div>
    @endif
</div>

@include('masterfile._modal', ['title' => 'Department', 'fields' => [['name', 'Department Name', 'text']]])
@include('masterfile._delete-modal')
@endsection

@push('scripts')
<script>
    window.mfRoutes = {
        store:   '{{ route("masterfile.departments.store") }}',
        baseUrl: '{{ url("masterfile/departments") }}/',
    };
</script>
@include('masterfile._scripts')
@endpush
