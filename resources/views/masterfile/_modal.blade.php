<div class="modal fade" id="mfModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="mfModalTitle"><i class="bi bi-plus me-2"></i>Add {{ $title }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="mfForm">
                @csrf
                <input type="hidden" id="mfId">
                <div class="modal-body">
                    @foreach($fields as $field)
                        @if($field[2] === 'select')
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ $field[1] }} <span class="text-danger">*</span></label>
                                <select name="{{ $field[0] }}" class="form-select select2" required>
                                    <option value="">— Select —</option>
                                    @foreach($field[3] as $opt)
                                        <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ $field[1] }} <span class="text-danger">*</span></label>
                                <input type="{{ $field[2] }}" name="{{ $field[0] }}" class="form-control" required>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary-custom"><i class="bi bi-save me-1"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
