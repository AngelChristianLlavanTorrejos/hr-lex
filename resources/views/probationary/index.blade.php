@extends('layouts.app')

@section('title', 'Probationary Monitoring')
@section('page-title', 'Probationary Monitoring')

@section('content')

<div class="filter-bar">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label mb-1 small fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Employee name...">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Current Status</label>
                <input type="text" name="current_status" value="{{ request('current_status') }}" class="form-control form-control-sm" placeholder="e.g. Regular">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Hired From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Hired To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-1 align-items-end">
                <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
                <a href="{{ route('probationary.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clipboard-data me-2"></i>Probationary Records ({{ $records->total() }})</span>
        <div class="d-flex gap-2">
            <a href="{{ route('probationary.export', request()->all()) }}" class="btn btn-sm btn-success"><i class="bi bi-file-excel me-1"></i>Excel</a>
            <a href="{{ route('probationary.export-pdf', request()->all()) }}" class="btn btn-sm btn-danger" target="_blank"><i class="bi bi-file-pdf me-1"></i>PDF</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Employee Name</th><th>Position</th><th>Department</th>
                    <th>Date Hired</th><th>3rd Month Eval</th><th>5th Month Eval</th>
                    <th>Regularization Date</th><th>Eval Result</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $i => $r)
                    <tr>
                        <td>{{ $records->firstItem() + $i }}</td>
                        <td><strong>{{ $r->employee?->full_name }}</strong></td>
                        <td>{{ $r->employee?->position?->name ?? '—' }}</td>
                        <td>{{ $r->employee?->position?->department?->name ?? '—' }}</td>
                        <td>{{ $r->hired_date?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $r->third_month_evaluation ?? '—' }}</td>
                        <td>{{ $r->fifth_month_evaluation ?? '—' }}</td>
                        <td>{{ $r->regularization_date?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $r->evaluation_result ?? '—' }}</td>
                        <td>
                            @if($r->current_status)
                                <span class="badge badge-status bg-info text-dark">{{ $r->current_status }}</span>
                            @else —@endif
                        </td>
                        <td>
                            <button class="btn btn-xs btn-outline-primary btn-edit-prob" data-id="{{ $r->id }}"><i class="bi bi-pencil"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="text-center py-4 text-muted">No probationary records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($records->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">Showing {{ $records->firstItem() }} to {{ $records->lastItem() }} of {{ $records->total() }}</small>
            {{ $records->links() }}
        </div>
    @endif
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="probModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Probationary Record</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="probForm">
                @csrf
                <input type="hidden" id="probId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Employee</label>
                        <input type="text" id="probEmpName" class="form-control" readonly>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">3rd Month Evaluation</label>
                            <input type="text" name="third_month_evaluation" class="form-control" placeholder="e.g. Satisfactory">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">5th Month Evaluation</label>
                            <input type="text" name="fifth_month_evaluation" class="form-control" placeholder="e.g. Satisfactory">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Regularization Date <small class="text-muted">(Auto-computed)</small></label>
                            <input type="date" name="regularization_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Evaluation Result</label>
                            <input type="text" name="evaluation_result" class="form-control" placeholder="e.g. For Regularization">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Current Status</label>
                            <input type="text" name="current_status" class="form-control" placeholder="e.g. Regular">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary-custom"><i class="bi bi-save me-1"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const baseUrl = '{{ url("probationary") }}/';

    $(document).on('click', '.btn-edit-prob', function() {
        const id = $(this).data('id');
        $.get(baseUrl + id, function(data) {
            $('#probId').val(data.id);
            $('#probEmpName').val(data.employee?.first_name + ' ' + (data.employee?.middle_name ?? '') + ' ' + data.employee?.last_name);
            $('[name=third_month_evaluation]').val(data.third_month_evaluation);
            $('[name=fifth_month_evaluation]').val(data.fifth_month_evaluation);
            $('[name=regularization_date]').val(data.regularization_date?.substring(0,10));
            $('[name=evaluation_result]').val(data.evaluation_result);
            $('[name=current_status]').val(data.current_status);
            $('[name=remarks]').val(data.remarks);
            $('#probModal').modal('show');
        });
    });

    $('#probForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#probId').val();
        $.ajax({
            url: baseUrl + id, method: 'PUT',
            data: $(this).serialize(),
            success: function(res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('probModal')).hide();
                    showToast(res.message);
                    setTimeout(() => location.reload(), 800);
                } else showToast(res.message, 'danger');
            },
            error: function(xhr) {
                const e = xhr.responseJSON?.errors;
                showToast(e ? Object.values(e).flat().join(' ') : 'Error.', 'danger');
            }
        });
    });
</script>
@endpush
