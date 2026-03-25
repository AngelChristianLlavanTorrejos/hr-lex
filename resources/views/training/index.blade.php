@extends('layouts.app')

@section('title', 'Training Information')
@section('page-title', 'Training Information')

@section('content')

<div class="filter-bar">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label mb-1 small fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Trainee name...">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Training Status</label>
                <select name="training_status_id" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s->id }}" {{ request('training_status_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Start Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Start Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-1 align-items-end">
                <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
                <a href="{{ route('training.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-journal-bookmark me-2"></i>Training Records ({{ $trainings->total() }})</span>
        <div class="d-flex gap-2">
            <a href="{{ route('training.export', request()->all()) }}" class="btn btn-sm btn-success"><i class="bi bi-file-excel me-1"></i>Excel</a>
            <a href="{{ route('training.export-pdf', request()->all()) }}" class="btn btn-sm btn-danger" target="_blank"><i class="bi bi-file-pdf me-1"></i>PDF</a>
            <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#trainingModal" id="addTrainingBtn">
                <i class="bi bi-plus-lg me-1"></i>Add Record
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Trainee</th><th>Position</th>
                    <th>Start Date</th><th>End Date</th><th>Status</th>
                    <th>Remarks</th><th>Evaluation Remarks</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainings as $i => $t)
                    <tr>
                        <td>{{ $trainings->firstItem() + $i }}</td>
                        <td><strong>{{ $t->employee?->full_name }}</strong></td>
                        <td>{{ $t->employee?->position?->name ?? '—' }}</td>
                        <td>{{ $t->start_date?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $t->end_date?->format('m/d/Y') ?? '—' }}</td>
                        <td>
                            @if($t->trainingStatus)
                                @php $c = match($t->trainingStatus->name){ 'Passed'=>'success','Failed'=>'danger','Pending'=>'warning', default=>'secondary' }; @endphp
                                <span class="badge badge-status bg-{{ $c }}">{{ $t->trainingStatus->name }}</span>
                            @else —@endif
                        </td>
                        <td>{{ $t->remarks ?? '—' }}</td>
                        <td>{{ $t->evaluation_remarks ?? '—' }}</td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center flex-nowrap">
                                <button class="btn btn-xs btn-outline-primary btn-edit-training" data-id="{{ $t->id }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-xs btn-outline-danger btn-delete-training" data-id="{{ $t->id }}" data-name="{{ $t->employee?->full_name }}" title="Delete"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">No training records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($trainings->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">Showing {{ $trainings->firstItem() }} to {{ $trainings->lastItem() }} of {{ $trainings->total() }}</small>
            {{ $trainings->links() }}
        </div>
    @endif
</div>

{{-- Training Modal --}}
<div class="modal fade" id="trainingModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="trainingModalTitle"><i class="bi bi-plus me-2"></i>Add Training Record</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="trainingForm">
                @csrf
                <input type="hidden" id="trainingId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-select select2" required>
                                <option value="">— Select Employee —</option>
                                @foreach($employees as $e)
                                    <option value="{{ $e->id }}">{{ $e->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Start Date</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">End Date</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Training Status</label>
                            <select name="training_status_id" class="form-select">
                                <option value="">— Select —</option>
                                @foreach($statuses as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2" placeholder="General remarks..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Evaluation Remarks</label>
                            <textarea name="evaluation_remarks" class="form-control" rows="2" placeholder="Evaluation remarks..."></textarea>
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

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title">Confirm Delete</h6>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"><p>Delete training record for <strong id="deleteName"></strong>?</p></div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const baseUrl = '{{ url("training") }}/';
    let deleteId = null;

    $('#addTrainingBtn').on('click', function() {
        $('#trainingModalTitle').html('<i class="bi bi-plus me-2"></i>Add Training Record');
        $('#trainingForm')[0].reset();
        $('#trainingId').val('');
        $('.select2').val(null).trigger('change');
    });

    $(document).on('click', '.btn-edit-training', function() {
        const id = $(this).data('id');
        $.get(baseUrl + id, function(data) {
            $('#trainingModalTitle').html('<i class="bi bi-pencil me-2"></i>Edit Training Record');
            $('#trainingId').val(data.id);
            $('[name=employee_id]').val(data.employee_id).trigger('change');
            $('[name=start_date]').val(data.start_date?.substring(0,10));
            $('[name=end_date]').val(data.end_date?.substring(0,10));
            $('[name=training_status_id]').val(data.training_status_id);
            $('[name=remarks]').val(data.remarks);
            $('[name=evaluation_remarks]').val(data.evaluation_remarks);
            $('#trainingModal').modal('show');
        });
    });

    $('#trainingForm').on('submit', function(e) {
        e.preventDefault();
        const id  = $('#trainingId').val();
        const url = id ? baseUrl + id : '{{ route("training.store") }}';
        $.ajax({
            url, method: id ? 'PUT' : 'POST',
            data: $(this).serialize(),
            success: function(res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('trainingModal')).hide();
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

    $(document).on('click', '.btn-delete-training', function() {
        deleteId = $(this).data('id');
        $('#deleteName').text($(this).data('name'));
        $('#deleteModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function() {
        $.ajax({
            url: baseUrl + deleteId, method: 'DELETE',
            success: function(res) {
                bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
                showToast(res.message, res.success ? 'success' : 'danger');
                if (res.success) setTimeout(() => location.reload(), 800);
            }
        });
    });
</script>
@endpush
