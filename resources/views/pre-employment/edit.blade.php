@extends('layouts.app')

@section('title', 'Edit Pre-Employment — ' . $employee->full_name)
@section('page-title', 'Pre-Employment Requirements')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.82rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('pre-employment.index') }}" class="text-decoration-none">Pre-Employment</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('pre-employment.show', $employee->id) }}" class="text-decoration-none">{{ $employee->full_name }}</a>
        </li>
        <li class="breadcrumb-item active">Edit</li>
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
                    $barClass  = $pct == 100 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger');
                @endphp
                <div class="mb-1" style="font-size:.82rem;">
                    <span id="progressText">
                        <strong id="submittedCount">{{ $submitted }}</strong> of
                        <strong>{{ $total }}</strong> requirements submitted
                    </span>
                    <span id="progressBadge" class="ms-2 badge {{ $barClass }}">{{ $pct }}%</span>
                </div>
                <div class="progress" style="height:8px;border-radius:4px;max-width:240px;margin-left:auto;">
                    <div id="progressBar" class="progress-bar {{ $barClass }}" style="width:{{ $pct }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Requirements Edit Card --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-pencil-square me-2" style="color:var(--sage-dark);"></i>
            <strong>Edit Requirements</strong>
            <small class="text-muted ms-2">— update fields then click <strong>Save All</strong></small>
        </span>
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('pre-employment.show', $employee->id) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-eye me-1"></i>View Mode
            </a>
            <button id="btnSaveAll" class="btn btn-sm btn-primary">
                <i class="bi bi-save me-1"></i>Save All
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0" id="reqTable">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th style="min-width:160px;">Requirement</th>
                    <th style="width:100px;" class="text-center">Submitted</th>
                    <th style="width:150px;">Date Submitted</th>
                    <th style="width:170px;">Verified By</th>
                    <th style="width:200px;">
                        Attachment
                        <small class="text-muted fw-normal d-block" style="font-size:.72rem;">PDF, Word, Image — max 5MB</small>
                    </th>
                    <th style="min-width:160px;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requirements as $i => $req)
                    <tr data-req-id="{{ $req->id }}">
                        <td class="text-muted align-middle">{{ $i + 1 }}</td>
                        <td class="align-middle fw-semibold">{{ $req->requirement?->name }}</td>

                        {{-- Submitted toggle --}}
                        <td class="text-center align-middle">
                            <div class="form-check form-switch d-flex justify-content-center mb-0">
                                <input class="form-check-input req-submitted" type="checkbox"
                                       {{ $req->is_submitted ? 'checked' : '' }}
                                       style="cursor:pointer;width:2.2em;height:1.1em;">
                            </div>
                        </td>

                        {{-- Date Submitted --}}
                        <td class="align-middle">
                            <input type="date" class="form-control form-control-sm req-date"
                                   value="{{ $req->date_submitted?->format('Y-m-d') ?? '' }}">
                        </td>

                        {{-- Verified By --}}
                        <td class="align-middle">
                            <input type="text" class="form-control form-control-sm req-verified"
                                   value="{{ $req->verified_by ?? '' }}"
                                   placeholder="Verifier name">
                        </td>

                        {{-- Attachment --}}
                        <td class="align-middle">
                            <input type="file" class="form-control form-control-sm req-file"
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            @if($req->attachment_file_path)
                                <div class="mt-1" id="attachInfo-{{ $req->id }}">
                                    <small class="text-muted">
                                        <a href="{{ asset('storage/' . $req->attachment_file_path) }}"
                                           target="_blank" class="text-decoration-none">
                                            <i class="bi bi-paperclip me-1"></i>{{ $req->attachment_file_name }}
                                        </a>
                                        <span class="ms-1">(upload to replace)</span>
                                    </small>
                                </div>
                            @else
                                <div class="mt-1 d-none" id="attachInfo-{{ $req->id }}">
                                    <small class="text-muted">
                                        <a href="#" target="_blank" class="text-decoration-none attach-link">
                                            <i class="bi bi-paperclip me-1"></i><span class="attach-name"></span>
                                        </a>
                                    </small>
                                </div>
                            @endif
                        </td>

                        {{-- Remarks --}}
                        <td class="align-middle">
                            <input type="text" class="form-control form-control-sm req-remarks"
                                   value="{{ $req->remarks ?? '' }}"
                                   placeholder="Remarks...">
                        </td>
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

    {{-- Bottom Save All --}}
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('pre-employment.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to List
        </a>
        <button id="btnSaveAllBottom" class="btn btn-sm btn-primary">
            <i class="bi bi-save me-1"></i>Save All
        </button>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const updateUrl = '{{ url("pre-employment/requirement") }}/';
    const total     = {{ $requirements->count() }};

    // Auto-fill today when Submitted is toggled on
    $(document).on('change', '.req-submitted', function () {
        const $row = $(this).closest('tr');
        if ($(this).is(':checked') && !$row.find('.req-date').val()) {
            $row.find('.req-date').val(new Date().toISOString().substring(0, 10));
        }
    });

    // Update progress bar from current checkbox state
    function updateProgress(submittedCount) {
        const pct        = total > 0 ? Math.round((submittedCount / total) * 100) : 0;
        const barClass   = pct === 100 ? 'bg-success' : (pct >= 50 ? 'bg-warning' : 'bg-danger');
        const badgeClass = pct === 100 ? 'bg-success' : (pct >= 50 ? 'bg-warning text-dark' : 'bg-danger');

        $('#submittedCount').text(submittedCount);
        $('#progressBar')
            .css('width', pct + '%')
            .removeClass('bg-success bg-warning bg-danger')
            .addClass(barClass);
        $('#progressBadge')
            .text(pct + '%')
            .removeClass('bg-success bg-warning bg-danger text-dark')
            .addClass(badgeClass);
    }

    // Update attachment preview cell after a successful save
    function updateAttachInfo(reqId, url, name) {
        const $wrap = $('#attachInfo-' + reqId);
        if (!url) return;
        $wrap.find('.attach-link').attr('href', url);
        $wrap.find('.attach-name').text(name);
        $wrap.removeClass('d-none');
    }

    // Build FormData for a single row (supports file upload)
    function buildFormData($row) {
        const fd = new FormData();
        fd.append('_method',        'PUT');
        fd.append('is_submitted',   $row.find('.req-submitted').is(':checked') ? '1' : '0');
        fd.append('date_submitted', $row.find('.req-date').val()     || '');
        fd.append('verified_by',    $row.find('.req-verified').val() || '');
        fd.append('remarks',        $row.find('.req-remarks').val()  || '');

        const fileInput = $row.find('.req-file')[0];
        if (fileInput && fileInput.files.length > 0) {
            fd.append('attachment_file', fileInput.files[0]);
        }
        return fd;
    }

    // Save All
    function doSaveAll($btn) {
        const $rows = $('#reqTable tbody tr[data-req-id]');
        if (!$rows.length) return;

        $btn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-1"></span>Saving...'
        );
        $('#btnSaveAll, #btnSaveAllBottom').prop('disabled', true);

        const requests = [];

        $rows.each(function () {
            const $row = $(this);
            const id   = $row.data('req-id');

            requests.push(
                $.ajax({
                    url:         updateUrl + id,
                    method:      'POST',
                    data:        buildFormData($row),
                    processData: false,
                    contentType: false,
                }).done(function (res) {
                    if (res.success && res.attachment_url) {
                        updateAttachInfo(id, res.attachment_url, res.attachment_name);
                        // Clear the file input after upload
                        $row.find('.req-file').val('');
                    }
                })
            );
        });

        $.when.apply($, requests)
            .done(function () {
                const submittedNow = $('#reqTable .req-submitted:checked').length;
                updateProgress(submittedNow);
                showToast('All requirements saved successfully.');
            })
            .fail(function (xhr) {
                const errors = xhr.responseJSON?.errors;
                showToast(errors ? Object.values(errors).flat().join(' ') : 'Some rows failed to save.', 'danger');
            })
            .always(function () {
                $('#btnSaveAll, #btnSaveAllBottom')
                    .prop('disabled', false)
                    .html('<i class="bi bi-save me-1"></i>Save All');
            });
    }

    $('#btnSaveAll').on('click',       function () { doSaveAll($(this)); });
    $('#btnSaveAllBottom').on('click', function () { doSaveAll($(this)); });
</script>
@endpush
