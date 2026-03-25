@extends('layouts.app')
@section('title', 'Onboarding Statuses')
@section('page-title', 'Masterfile — Onboarding Statuses')
@section('content')
<div class="filter-bar"><form method="GET"><div class="row g-2 align-items-end">
    <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search..."></div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
        <a href="{{ route('masterfile.onboarding-statuses') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
    </div>
</div></form></div>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clipboard-check me-2"></i>Onboarding Statuses ({{ $onboardingStatuses->total() }})</span>
        <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#mfModal" id="addBtn"><i class="bi bi-plus-lg me-1"></i>Add Status</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($onboardingStatuses as $i => $s)
                    <tr>
                        <td>{{ $onboardingStatuses->firstItem() + $i }}</td>
                        <td>{{ $s->name }}</td>
                        <td>
                            <button class="btn btn-xs btn-outline-primary btn-edit" data-id="{{ $s->id }}" data-name="{{ $s->name }}"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-xs btn-outline-danger btn-delete" data-id="{{ $s->id }}" data-name="{{ $s->name }}"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center py-4 text-muted">No onboarding statuses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($onboardingStatuses->hasPages())<div class="card-footer">{{ $onboardingStatuses->links() }}</div>@endif
</div>
@include('masterfile._modal', ['title' => 'Onboarding Status', 'fields' => [['name', 'Status Name', 'text']]])
@include('masterfile._delete-modal')
@endsection
@push('scripts')
<script>window.mfRoutes = { store: '{{ route("masterfile.onboarding-statuses.store") }}', baseUrl: '{{ url("masterfile/onboarding-statuses") }}/' };</script>
@include('masterfile._scripts')
@endpush
