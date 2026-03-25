@extends('layouts.app')

@section('title', 'Employee Masterlist')
@section('page-title', 'Employee Masterlist')

@section('content')

<div class="filter-bar">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label mb-1 small fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name, ID, email...">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Employment Status</label>
                <select name="employment_status_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach($employmentStatuses as $s)
                        <option value="{{ $s->id }}" {{ request('employment_status_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Department</label>
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Position</label>
                <select name="position_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach($positions as $p)
                        <option value="{{ $p->id }}" {{ request('position_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1 align-items-end">
                <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people-fill me-2"></i>Employee Masterlist ({{ $employees->total() }})</span>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.export', request()->all()) }}" class="btn btn-sm btn-success"><i class="bi bi-file-excel me-1"></i>Excel</a>
            <a href="{{ route('employees.export-pdf', request()->all()) }}" class="btn btn-sm btn-danger" target="_blank"><i class="bi bi-file-pdf me-1"></i>PDF</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Emp. ID</th><th>Full Name</th><th>Position</th><th>Department</th>
                    <th>Status</th><th>Date Hired</th><th>Supervisor</th>
                    <th>Contact</th><th>Email</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $i => $e)
                    @php $pi = $e->probationaryInformation; @endphp
                    <tr>
                        <td>{{ $employees->firstItem() + $i }}</td>
                        <td>{{ $e->employee_id ?? '—' }}</td>
                        <td><strong>{{ $e->full_name }}</strong></td>
                        <td>{{ $e->position?->name ?? '—' }}</td>
                        <td>{{ $e->position?->department?->name ?? '—' }}</td>
                        <td>
                            @if($e->employmentStatus)
                                <span class="badge badge-status bg-primary">{{ $e->employmentStatus->name }}</span>
                            @else —@endif
                        </td>
                        <td>{{ $pi?->hired_date?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $pi?->immediate_supervisor ?? '—' }}</td>
                        <td>{{ $e->contact_no ?? '—' }}</td>
                        <td>{{ $e->email ?? '—' }}</td>
                        <td>
                            <button class="btn btn-xs btn-outline-primary btn-edit-emp" data-id="{{ $e->id }}"><i class="bi bi-pencil"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="text-center py-4 text-muted">No employees found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($employees->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }}</small>
            {{ $employees->links() }}
        </div>
    @endif
</div>

{{-- Edit Employee Modal --}}
<div class="modal fade" id="empModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Employee Record</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="empForm">
                @csrf
                <input type="hidden" id="empId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><h6 class="text-muted border-bottom pb-2">Employment Information</h6></div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Employee Name</label>
                            <input type="text" id="empName" class="form-control" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Employment Status</label>
                            <select name="employment_status_id" class="form-select">
                                <option value="">— Select —</option>
                                @foreach($employmentStatuses as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Contact No.</label>
                            <input type="text" name="contact_no" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <div class="col-12"><h6 class="text-muted border-bottom pb-2 mt-2">Probationary Details</h6></div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Date Hired</label>
                            <input type="date" name="hired_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Immediate Supervisor</label>
                            <input type="text" name="immediate_supervisor" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Payroll Bank No.</label>
                            <input type="text" name="payroll_bank_no" class="form-control">
                        </div>

                        <div class="col-12"><h6 class="text-muted border-bottom pb-2 mt-2">Government Numbers</h6></div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">SSS No.</label>
                            <input type="text" name="sss_no" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">PhilHealth No.</label>
                            <input type="text" name="philhealth_no" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Pag-IBIG No.</label>
                            <input type="text" name="pagibig_no" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">TIN</label>
                            <input type="text" name="tin" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary-custom"><i class="bi bi-save me-1"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const baseUrl = '{{ url("employees") }}/';

    $(document).on('click', '.btn-edit-emp', function() {
        const id = $(this).data('id');
        $.get(baseUrl + id, function(data) {
            $('#empId').val(data.id);
            $('#empName').val(data.first_name + ' ' + (data.middle_name ?? '') + ' ' + data.last_name);
            $('[name=employment_status_id]').val(data.employment_status_id);
            $('[name=contact_no]').val(data.contact_no);
            $('[name=email]').val(data.email);
            const pi = data.probationary_information;
            if (pi) {
                $('[name=hired_date]').val(pi.hired_date?.substring(0,10));
                $('[name=immediate_supervisor]').val(pi.immediate_supervisor);
                $('[name=payroll_bank_no]').val(pi.payroll_bank_no);
                $('[name=sss_no]').val(pi.sss_no);
                $('[name=philhealth_no]').val(pi.philhealth_no);
                $('[name=pagibig_no]').val(pi.pagibig_no);
                $('[name=tin]').val(pi.tin);
            }
            $('#empModal').modal('show');
        });
    });

    $('#empForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#empId').val();
        $.ajax({
            url: baseUrl + id, method: 'PUT',
            data: $(this).serialize(),
            success: function(res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('empModal')).hide();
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
