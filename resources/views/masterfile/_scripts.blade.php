<script>
    let deleteId = null;

    $('#addBtn').on('click', function() {
        $('#mfModalTitle').html('<i class="bi bi-plus me-2"></i>' + document.title.split('|')[0].trim());
        $('#mfForm')[0].reset();
        $('#mfId').val('');
        $('.select2').val(null).trigger('change');
    });

    $(document).on('click', '.btn-edit', function() {
        const id   = $(this).data('id');
        const name = $(this).data('name');
        const dept = $(this).data('dept');
        $('#mfModalTitle').html('<i class="bi bi-pencil me-2"></i>Edit');
        $('#mfId').val(id);
        $('[name=name]').val(name);
        if (dept !== undefined) {
            $('[name=department_id]').val(dept).trigger('change');
        }
        $('#mfModal').modal('show');
    });

    $('#mfForm').on('submit', function(e) {
        e.preventDefault();
        const id  = $('#mfId').val();
        const url = id ? window.mfRoutes.baseUrl + id : window.mfRoutes.store;
        $.ajax({
            url, method: id ? 'PUT' : 'POST',
            data: $(this).serialize(),
            success: function(res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('mfModal')).hide();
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

    $(document).on('click', '.btn-delete', function() {
        deleteId = $(this).data('id');
        $('#deleteName').text($(this).data('name'));
        $('#deleteModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function() {
        $.ajax({
            url: window.mfRoutes.baseUrl + deleteId, method: 'DELETE',
            success: function(res) {
                bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
                showToast(res.message, res.success ? 'success' : 'danger');
                if (res.success) setTimeout(() => location.reload(), 800);
            },
            error: function(xhr) {
                showToast(xhr.responseJSON?.message ?? 'Cannot delete.', 'danger');
                bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            }
        });
    });
</script>
