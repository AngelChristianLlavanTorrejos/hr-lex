@extends('layouts.app')

@section('title', 'Applicant Tracker')
@section('page-title', 'Applicant Tracker')

@section('content')

{{-- Filter Bar --}}
<div class="filter-bar">
    <form method="GET" id="filterForm">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label mb-1 small fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control form-control-sm" placeholder="Name, email, contact...">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Status</label>
                <select name="application_status_id" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach($applicationStatuses as $s)
                    <option value="{{ $s->id }}" {{ request('application_status_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Position</label>
                <select name="position_id" class="form-select form-select-sm">
                    <option value="">All Positions</option>
                    @foreach($positions as $p)
                    <option value="{{ $p->id }}" {{ request('position_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small fw-semibold">Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i></button>
                <a href="{{ route('applicants.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-person-lines-fill me-2"></i>
            <strong>Applicant List</strong>
            <span class="badge bg-secondary ms-2">{{ $applicants->total() }}</span>
        </span>
        <div class="d-flex gap-2">
            <a href="{{ route('applicants.export', request()->all()) }}" class="btn btn-sm btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Excel
            </a>
            <a href="{{ route('applicants.export-pdf', request()->all()) }}" class="btn btn-sm btn-danger" target="_blank">
                <i class="bi bi-file-earmark-pdf me-1"></i>PDF
            </a>
            <button class="btn btn-sm btn-primary" id="addApplicantBtn"
                data-bs-toggle="modal" data-bs-target="#applicantModal">
                <i class="bi bi-plus-lg me-1"></i>Add Applicant
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:45px;">#</th>
                    <th style="width:95px;">Date Applied</th>
                    <th style="min-width:160px;">Name</th>
                    <th style="min-width:110px;">Position</th>
                    <th style="width:80px;">Source</th>
                    <th style="width:85px;" class="text-center">Screening</th>
                    <th style="width:85px;" class="text-center">Initial Exam</th>
                    <th style="width:50px;" class="text-center">Score</th>
                    <th style="width:55px;" class="text-center">TA</th>
                    <th style="width:85px;" class="text-center">Final Int.</th>
                    <th style="width:115px;" class="text-center">Status</th>
                    <th style="width:70px;" class="text-center">Resume</th>
                    <th style="width:90px;" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applicants as $i => $a)
                <tr>
                    <td class="text-muted">{{ $applicants->firstItem() + $i }}</td>
                    <td>{{ $a->application_date?->format('m/d/Y') }}</td>
                    <td>
                        <div class="fw-semibold">{{ $a->full_name }}</div>
                        @if($a->email)
                        <small class="text-muted d-block">{{ $a->email }}</small>
                        @endif
                        {{-- Contact accounts --}}
                        <div class="d-flex gap-2 mt-1 flex-wrap">
                            @if($a->viber_account)
                            <small class="text-muted" title="Viber: {{ $a->viber_account }}">
                                <i class="bi bi-phone me-1" style="color:#7360f2;"></i><span style="font-size:.78rem;">{{ $a->viber_account }}</span>
                            </small>
                            @endif
                            @if($a->ms_teams_account)
                            <small class="text-muted" title="MS Teams: {{ $a->ms_teams_account }}">
                                <i class="bi bi-microsoft-teams me-1" style="color:#4b53bc;"></i><span style="font-size:.78rem;">{{ $a->ms_teams_account }}</span>
                            </small>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div>{{ $a->position?->name ?? '—' }}</div>
                        @if($a->position?->department)
                        <small class="text-muted">{{ $a->position->department->name }}</small>
                        @endif
                    </td>
                    <td>{{ $a->source ?? '—' }}</td>
                    {{-- Initial Screening --}}
                    <td class="text-center">
                        @if($a->initialScreeningStatus)
                        @php $n=$a->initialScreeningStatus->name; $c=match($n){'Passed'=>'success','Failed'=>'danger','Pending'=>'warning',default=>'secondary'}; @endphp
                        <span class="badge bg-{{ $c }}">{{ $n }}</span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    {{-- Initial Exam --}}
                    <td class="text-center">
                        @if($a->initialExamStatus)
                        @php $n=$a->initialExamStatus->name; $c=match($n){'Passed'=>'success','Failed'=>'danger','Pending'=>'warning',default=>'secondary'}; @endphp
                        <span class="badge bg-{{ $c }}">{{ $n }}</span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    {{-- Exam Score --}}
                    <td class="text-center">
                        @if($a->initial_exam_score !== null)
                        <span class="fw-semibold" style="font-size:.85rem;">{{ $a->initial_exam_score }}</span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                    {{-- Technical Assessment --}}
                    <td class="text-center">
                        @if($a->technicalAssessmentStatus)
                        @php $n=$a->technicalAssessmentStatus->name; $c=match($n){'Passed'=>'success','Failed'=>'danger','Pending'=>'warning',default=>'secondary'}; @endphp
                        <span class="badge bg-{{ $c }}">{{ $n }}</span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    {{-- Final Interview --}}
                    <td class="text-center">
                        @if($a->finalInterviewStatus)
                        @php $n=$a->finalInterviewStatus->name; $c=match($n){'Passed'=>'success','Failed'=>'danger','Pending'=>'warning',default=>'secondary'}; @endphp
                        <span class="badge bg-{{ $c }}">{{ $n }}</span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    {{-- Application Status --}}
                    <td class="text-center">
                        @if($a->applicationStatus)
                        @php $n=$a->applicationStatus->name; $c=match($n){'Hired'=>'success','Rejected'=>'danger','For Screening'=>'info','For Interview'=>'primary','For Final Interview'=>'primary','For Offer'=>'warning',default=>'secondary'}; @endphp
                        <span class="badge bg-{{ $c }}">{{ $n }}</span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    {{-- Resume --}}
                    <td class="text-center">
                        @if($a->resume_file_path)
                        <a href="{{ asset('storage/' . $a->resume_file_path) }}"
                            target="_blank"
                            class="btn btn-xs btn-outline-secondary"
                            title="{{ $a->resume_file_name }}">
                            <i class="bi bi-file-earmark-text"></i>
                        </a>
                        @else
                        <span class="text-muted small">—</span>
                        @endif
                    </td>
                    {{-- Actions --}}
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center flex-nowrap">
                            <button class="btn btn-xs btn-outline-primary btn-edit-applicant"
                                data-id="{{ $a->id }}" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-xs btn-outline-danger btn-delete-applicant"
                                data-id="{{ $a->id }}" data-name="{{ $a->full_name }}" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="13" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>No applicants found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($applicants->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center py-2">
        <small class="text-muted">
            Showing {{ $applicants->firstItem() }} to {{ $applicants->lastItem() }}
            of {{ $applicants->total() }} entries
        </small>
        {{ $applicants->links() }}
    </div>
    @endif
</div>

{{-- ══ Add/Edit Applicant Modal ══ --}}
<div class="modal fade" id="applicantModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h6 class="modal-title" id="applicantModalTitle">
                    <i class="bi bi-person-plus me-2"></i>Add Applicant
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="applicantForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="applicantId">
                <div class="modal-body">
                    <div class="row g-3">

                        {{-- ── Row 1: Date, Position, Source ── --}}
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Date Applied <span class="text-danger">*</span></label>
                            <input type="date" name="application_date" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Position</label>
                            <select name="position_id" class="form-select form-select-sm select2">
                                <option value="">— Select Position —</option>
                                @foreach($positions as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->department?->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Source</label>
                            <input type="text" name="source" class="form-control form-control-sm" placeholder="e.g. LinkedIn">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Contact No.</label>
                            <input type="text" name="contact_no" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm">
                        </div>

                        {{-- ── Row 2: Full Name ── --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control form-control-sm" required>
                        </div>

                        {{-- ── Row 3: Communication accounts ── --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-phone me-1" style="color:#7360f2;"></i>Viber Account
                            </label>
                            <input type="text" name="viber_account" class="form-control form-control-sm"
                                placeholder="Viber number or username">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-microsoft-teams me-1" style="color:#4b53bc;"></i>MS Teams Account
                            </label>
                            <input type="text" name="ms_teams_account" class="form-control form-control-sm"
                                placeholder="e.g. user@company.com">
                        </div>

                        {{-- ── Divider: Assessment Results ── --}}
                        <div class="col-12">
                            <div class="border-top pt-2 mt-1">
                                <span class="small fw-semibold text-muted text-uppercase" style="letter-spacing:.05em;">Assessment Results</span>
                            </div>
                        </div>

                        {{-- ── Row 4: Statuses ── --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Initial Screening</label>
                            <select name="initial_screening_status_id" class="form-select form-select-sm">
                                <option value="">— Select —</option>
                                @foreach($statuses as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Initial Exam</label>
                            <select name="initial_exam_status_id" class="form-select form-select-sm">
                                <option value="">— Select —</option>
                                @foreach($statuses as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Exam Score</label>
                            <input type="number" name="initial_exam_score" class="form-control form-control-sm"
                                min="0" max="100" step="0.01" placeholder="0 – 100">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Technical Assessment</label>
                            <select name="technical_assessment_status_id" class="form-select form-select-sm">
                                <option value="">— Select —</option>
                                @foreach($statuses as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Final Interview</label>
                            <select name="final_interview_status_id" class="form-select form-select-sm">
                                <option value="">— Select —</option>
                                @foreach($statuses as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ── Row 5: Application Status ── --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Application Status</label>
                            <select name="application_status_id" class="form-select form-select-sm">
                                <option value="">— Select —</option>
                                @foreach($applicationStatuses as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ── Row 6: Resume + Remarks ── --}}
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">
                                Resume / CV
                                <small class="text-muted fw-normal ms-1">(PDF, Word, or Image — max 5MB)</small>
                            </label>
                            <input type="file" name="resume_file" id="resumeFile"
                                class="form-control form-control-sm"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <div id="currentResumeWrap" class="mt-1 d-none">
                                <small class="text-muted">
                                    Current:
                                    <a id="currentResumeLink" href="#" target="_blank" class="text-decoration-none">
                                        <i class="bi bi-file-earmark-text me-1"></i>
                                        <span id="currentResumeName"></span>
                                    </a>
                                    <span class="text-muted ms-1">(upload new to replace)</span>
                                </small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary" id="applicantSubmitBtn">
                        <i class="bi bi-save me-1"></i>Save Applicant
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Confirm Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white" style="border-radius:8px 8px 0 0;">
                <h6 class="modal-title"><i class="bi bi-trash me-2"></i>Confirm Delete</h6>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Delete <strong id="deleteName"></strong>?</p>
                <p class="text-muted small mb-0">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm btn-danger" id="confirmDeleteBtn">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const routes = {
        store: '{{ route("applicants.store") }}',
        showBase: '{{ url("applicants") }}/',
    };

    let deleteId = null;

    // ── Reset & open Add ──────────────────────────────────────────────
    $('#addApplicantBtn').on('click', function() {
        $('#applicantModalTitle').html('<i class="bi bi-person-plus me-2"></i>Add Applicant');
        $('#applicantForm')[0].reset();
        $('#applicantId').val('');
        $('#resumeFile').val('');
        $('#currentResumeWrap').addClass('d-none');
        $('.select2').val(null).trigger('change');
        $('#applicantSubmitBtn').html('<i class="bi bi-save me-1"></i>Save Applicant');
    });

    // ── Open Edit ─────────────────────────────────────────────────────
    $(document).on('click', '.btn-edit-applicant', function() {
        const id = $(this).data('id');
        $.get(routes.showBase + id, function(data) {
            $('#applicantModalTitle').html('<i class="bi bi-pencil me-2"></i>Edit Applicant');
            $('#applicantId').val(data.id);
            const f = $('#applicantForm');
            f.find('[name=application_date]').val(data.application_date?.substring(0, 10));
            f.find('[name=position_id]').val(data.position_id).trigger('change');
            f.find('[name=source]').val(data.source ?? '');
            f.find('[name=contact_no]').val(data.contact_no ?? '');
            f.find('[name=email]').val(data.email ?? '');
            f.find('[name=first_name]').val(data.first_name);
            f.find('[name=middle_name]').val(data.middle_name ?? '');
            f.find('[name=last_name]').val(data.last_name);
            f.find('[name=viber_account]').val(data.viber_account ?? '');
            f.find('[name=ms_teams_account]').val(data.ms_teams_account ?? '');
            f.find('[name=initial_screening_status_id]').val(data.initial_screening_status_id ?? '');
            f.find('[name=initial_exam_status_id]').val(data.initial_exam_status_id ?? '');
            f.find('[name=initial_exam_score]').val(data.initial_exam_score ?? '');
            f.find('[name=technical_assessment_status_id]').val(data.technical_assessment_status_id ?? '');
            f.find('[name=final_interview_status_id]').val(data.final_interview_status_id ?? '');
            f.find('[name=application_status_id]').val(data.application_status_id ?? '');
            f.find('[name=remarks]').val(data.remarks ?? '');

            // Show current resume if exists
            $('#resumeFile').val('');
            if (data.resume_file_name && data.resume_url) {
                $('#currentResumeName').text(data.resume_file_name);
                $('#currentResumeLink').attr('href', data.resume_url);
                $('#currentResumeWrap').removeClass('d-none');
            } else {
                $('#currentResumeWrap').addClass('d-none');
            }

            $('#applicantSubmitBtn').html('<i class="bi bi-save me-1"></i>Update Applicant');
            $('#applicantModal').modal('show');
        });
    });

    // ── Form Submit (uses FormData for file upload support) ───────────
    $('#applicantForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#applicantId').val();
        const url = id ? routes.showBase + id : routes.store;
        const $btn = $('#applicantSubmitBtn');

        const formData = new FormData(this);
        if (id) {
            formData.append('_method', 'PUT');
        }

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        $.ajax({
            url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('applicantModal')).hide();
                    showToast(res.message);
                    setTimeout(() => location.reload(), 800);
                } else {
                    showToast(res.message, 'danger');
                    $btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>' + (id ? 'Update' : 'Save') + ' Applicant');
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                showToast(errors ? Object.values(errors).flat().join(' ') : 'An error occurred.', 'danger');
                $btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>' + (id ? 'Update' : 'Save') + ' Applicant');
            }
        });
    });

    // ── Delete ────────────────────────────────────────────────────────
    $(document).on('click', '.btn-delete-applicant', function() {
        deleteId = $(this).data('id');
        $('#deleteName').text($(this).data('name'));
        $('#deleteModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function() {
        $.ajax({
            url: routes.showBase + deleteId,
            method: 'DELETE',
            success: function(res) {
                bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
                showToast(res.message, res.success ? 'success' : 'danger');
                if (res.success) setTimeout(() => location.reload(), 800);
            }
        });
    });
</script>
@endpush