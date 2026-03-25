@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')

<div class="filter-bar">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name, username...">
            </div>
            <div class="col-md-2">
                <select name="role_id" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ request('role_id') == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-gear me-2"></i>Users ({{ $users->total() }})</span>
        <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#userModal" id="addUserBtn">
            <i class="bi bi-plus-lg me-1"></i>Add User
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Full Name</th><th>Username</th><th>Role</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                    <tr>
                        <td>{{ $users->firstItem() + $i }}</td>
                        <td><strong>{{ $u->full_name }}</strong></td>
                        <td>{{ $u->username }}</td>
                        <td>{{ $u->role?->name ?? '—' }}</td>
                        <td>
                            <button class="btn btn-xs btn-outline-primary btn-edit-user" data-id="{{ $u->id }}"><i class="bi bi-pencil"></i></button>
                            @if($u->id !== auth()->id())
                                <button class="btn btn-xs btn-outline-danger btn-delete-user" data-id="{{ $u->id }}" data-name="{{ $u->full_name }}"><i class="bi bi-trash"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }}</small>
            {{ $users->links() }}
        </div>
    @endif
</div>

{{-- User Modal --}}
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="userModalTitle"><i class="bi bi-person-plus me-2"></i>Add User</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="userForm">
                @csrf
                <input type="hidden" id="userId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role_id" class="form-select">
                                <option value="">— Select Role —</option>
                                @foreach($roles as $r)
                                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-12 border-top pt-3 mt-1">
                            <p class="text-muted small mb-2" id="passwordHint">Leave blank to keep current password.</p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Password <span id="pwRequired" class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" id="passwordField">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Confirm Password <span id="pwConfRequired" class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary-custom" id="userSubmitBtn">
                        <i class="bi bi-save me-1"></i>Save User
                    </button>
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
            <div class="modal-body"><p>Delete user <strong id="deleteName"></strong>?</p></div>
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
    const baseUrl = '{{ url("users") }}/';
    let deleteId = null;
    let isEdit = false;

    function setAddMode() {
        isEdit = false;
        $('#userModalTitle').html('<i class="bi bi-person-plus me-2"></i>Add User');
        $('#passwordHint').hide();
        $('#pwRequired,#pwConfRequired').show();
        $('#passwordField').attr('required', true);
    }

    function setEditMode() {
        isEdit = true;
        $('#userModalTitle').html('<i class="bi bi-pencil me-2"></i>Edit User');
        $('#passwordHint').show();
        $('#pwRequired,#pwConfRequired').hide();
        $('#passwordField').removeAttr('required');
    }

    $('#addUserBtn').on('click', function() {
        $('#userForm')[0].reset();
        $('#userId').val('');
        setAddMode();
    });

    $(document).on('click', '.btn-edit-user', function() {
        const id = $(this).data('id');
        $.get(baseUrl + id, function(data) {
            setEditMode();
            $('#userId').val(data.id);
            $('[name=first_name]').val(data.first_name);
            $('[name=middle_name]').val(data.middle_name);
            $('[name=last_name]').val(data.last_name);
            $('[name=role_id]').val(data.role_id);
            $('[name=username]').val(data.username);
            $('[name=password]').val('');
            $('[name=password_confirmation]').val('');
            $('#userModal').modal('show');
        });
    });

    $('#userForm').on('submit', function(e) {
        e.preventDefault();
        const id  = $('#userId').val();
        const url = id ? baseUrl + id : '{{ route("users.store") }}';
        $.ajax({
            url, method: id ? 'PUT' : 'POST',
            data: $(this).serialize(),
            success: function(res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
                    showToast(res.message);
                    setTimeout(() => location.reload(), 800);
                } else showToast(res.message, 'danger');
            },
            error: function(xhr) {
                const err = xhr.responseJSON?.errors;
                showToast(err ? Object.values(err).flat().join(' ') : 'Error.', 'danger');
            }
        });
    });

    $(document).on('click', '.btn-delete-user', function() {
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
