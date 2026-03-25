@extends('layouts.app')

@section('title', 'Edit Onboarding — ' . $employee->full_name)
@section('page-title', 'Onboarding Information')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.82rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('onboarding.index') }}" class="text-decoration-none">Onboarding</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('onboarding.show', $employee->id) }}" class="text-decoration-none">{{ $employee->full_name }}</a>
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
                    $total     = $tasks->count();
                    $completed = $tasks->where('is_completed', true)->count();
                    $pct       = $total > 0 ? round(($completed / $total) * 100) : 0;
                    $barClass  = $pct === 100 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger');
                @endphp
                <div class="mb-1" style="font-size:.82rem;">
                    <span id="progressText">
                        <strong id="completedCount">{{ $completed }}</strong> of
                        <strong>{{ $total }}</strong> tasks completed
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

{{-- Tasks Edit Card --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-pencil-square me-2" style="color:var(--sage-dark);"></i>
            <strong>Edit Onboarding Tasks</strong>
            <small class="text-muted ms-2">— update fields then click <strong>Save All</strong></small>
        </span>
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('onboarding.show', $employee->id) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-eye me-1"></i>View Mode
            </a>
            <button id="btnSaveAll" class="btn btn-sm btn-primary">
                <i class="bi bi-save me-1"></i>Save All
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0" id="taskTable" style="min-width:1100px;">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th style="min-width:170px;">Onboarding Task</th>
                    <th style="width:100px;" class="text-center">Completed</th>
                    <th style="width:145px;">Start Date</th>
                    <th style="width:145px;">Completion Date</th>
                    <th style="width:165px;">Assigned To</th>
                    <th style="width:165px;">Status</th>
                    <th style="width:200px;">
                        Attachment
                        <small class="text-muted fw-normal d-block" style="font-size:.72rem;">PDF, Word, Image — max 5MB</small>
                    </th>
                    <th style="min-width:165px;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @php $onboardingStatuses = \App\Models\OnboardingStatus::orderBy('name')->get(); @endphp
                @forelse($tasks as $i => $task)
                    <tr data-task-id="{{ $task->id }}">
                        <td class="text-muted align-middle">{{ $i + 1 }}</td>
                        <td class="align-middle fw-semibold">{{ $task->onboardingTask?->name }}</td>

                        {{-- Completed toggle --}}
                        <td class="text-center align-middle">
                            <div class="form-check form-switch d-flex justify-content-center mb-0">
                                <input class="form-check-input task-completed" type="checkbox"
                                       {{ $task->is_completed ? 'checked' : '' }}
                                       style="cursor:pointer;width:2.2em;height:1.1em;">
                            </div>
                        </td>

                        {{-- Start Date --}}
                        <td class="align-middle">
                            <input type="date" class="form-control form-control-sm task-start-date"
                                   value="{{ $task->start_date?->format('Y-m-d') ?? '' }}">
                        </td>

                        {{-- Completion Date --}}
                        <td class="align-middle">
                            <input type="date" class="form-control form-control-sm task-completion-date"
                                   value="{{ $task->completion_date?->format('Y-m-d') ?? '' }}">
                        </td>

                        {{-- Assigned To --}}
                        <td class="align-middle">
                            <input type="text" class="form-control form-control-sm task-assigned-to"
                                   value="{{ $task->assigned_to ?? '' }}"
                                   placeholder="Assignee name">
                        </td>

                        {{-- Onboarding Status --}}
                        <td class="align-middle">
                            <select class="form-select form-select-sm task-status">
                                <option value="">— Select —</option>
                                @foreach($onboardingStatuses as $os)
                                    <option value="{{ $os->id }}"
                                        {{ $task->onboarding_status_id == $os->id ? 'selected' : '' }}>
                                        {{ $os->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        {{-- Attachment --}}
                        <td class="align-middle">
                            <input type="file" class="form-control form-control-sm task-file"
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            @if($task->attachment_file_path)
                                <div class="mt-1" id="attachInfo-{{ $task->id }}">
                                    <small class="text-muted">
                                        <a href="{{ asset('storage/' . $task->attachment_file_path) }}"
                                           target="_blank" class="text-decoration-none">
                                            <i class="bi bi-paperclip me-1"></i>{{ $task->attachment_file_name }}
                                        </a>
                                        <span class="ms-1">(upload to replace)</span>
                                    </small>
                                </div>
                            @else
                                <div class="mt-1 d-none" id="attachInfo-{{ $task->id }}">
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
                            <input type="text" class="form-control form-control-sm task-remarks"
                                   value="{{ $task->remarks ?? '' }}"
                                   placeholder="Remarks...">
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

    {{-- Bottom Actions --}}
    <div class="card-footer d-flex justify-content-between gap-2">
        <a href="{{ route('onboarding.index') }}" class="btn btn-sm btn-outline-secondary">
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
    const updateUrl = '{{ url("onboarding/task") }}/';
    const total     = {{ $tasks->count() }};

    // Auto-fill today when Completed is toggled on
    $(document).on('change', '.task-completed', function () {
        const $row = $(this).closest('tr');
        if ($(this).is(':checked') && !$row.find('.task-completion-date').val()) {
            $row.find('.task-completion-date').val(new Date().toISOString().substring(0, 10));
        }
    });

    // Update progress bar
    function updateProgress(completedCount) {
        const pct        = total > 0 ? Math.round((completedCount / total) * 100) : 0;
        const barClass   = pct === 100 ? 'bg-success' : (pct >= 50 ? 'bg-warning' : 'bg-danger');
        const badgeClass = pct === 100 ? 'bg-success' : (pct >= 50 ? 'bg-warning text-dark' : 'bg-danger');

        $('#completedCount').text(completedCount);
        $('#progressBar')
            .css('width', pct + '%')
            .removeClass('bg-success bg-warning bg-danger')
            .addClass(barClass);
        $('#progressBadge')
            .text(pct + '%')
            .removeClass('bg-success bg-warning bg-danger text-dark')
            .addClass(badgeClass);
    }

    // Update attachment preview after successful upload
    function updateAttachInfo(taskId, url, name) {
        const $wrap = $('#attachInfo-' + taskId);
        if (!url) return;
        $wrap.find('.attach-link').attr('href', url);
        $wrap.find('.attach-name').text(name);
        $wrap.removeClass('d-none');
    }

    // Build FormData for a single row
    function buildFormData($row) {
        const fd = new FormData();
        fd.append('_method',              'PUT');
        fd.append('is_completed',         $row.find('.task-completed').is(':checked') ? '1' : '0');
        fd.append('start_date',           $row.find('.task-start-date').val()       || '');
        fd.append('completion_date',      $row.find('.task-completion-date').val()  || '');
        fd.append('assigned_to',          $row.find('.task-assigned-to').val()      || '');
        fd.append('onboarding_status_id', $row.find('.task-status').val()           || '');
        fd.append('remarks',              $row.find('.task-remarks').val()           || '');

        const fileInput = $row.find('.task-file')[0];
        if (fileInput && fileInput.files.length > 0) {
            fd.append('attachment_file', fileInput.files[0]);
        }
        return fd;
    }

    // Save All
    function doSaveAll($btn) {
        const $rows = $('#taskTable tbody tr[data-task-id]');
        if (!$rows.length) return;

        $btn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-1"></span>Saving...'
        );
        $('#btnSaveAll, #btnSaveAllBottom').prop('disabled', true);

        const requests = [];

        $rows.each(function () {
            const $row = $(this);
            const id   = $row.data('task-id');

            requests.push(
                $.ajax({
                    url:         updateUrl + id,
                    method:      'POST',
                    data:        buildFormData($row),
                    processData: false,
                    contentType: false,
                }).done(function (res) {
                    if (res.success) {
                        if (res.attachment_url) {
                            updateAttachInfo(id, res.attachment_url, res.attachment_name);
                            $row.find('.task-file').val('');
                        }
                    }
                })
            );
        });

        $.when.apply($, requests)
            .done(function () {
                const completedNow = $('#taskTable .task-completed:checked').length;
                updateProgress(completedNow);
                showToast('All tasks saved successfully.');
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
